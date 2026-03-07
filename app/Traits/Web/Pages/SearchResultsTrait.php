<?php

namespace App\Traits\Web\Pages;

use App\Models\Dashboard\Posts\Post;

/**
 * Encapsulates post search logic for the public-facing web layer.
 *
 * This trait provides:
 * - Full search result retrieval with weighted relevance scoring
 * - Paginated search results for the dedicated search page
 * - Lightweight live-search suggestions for autocomplete interfaces
 *
 * Relevance priority:
 * - Title match    : highest relevance
 * - Tag match      : high relevance
 * - Category match : medium relevance
 * - Content match  : lower relevance
 */
trait SearchResultsTrait {
    /**
     * Execute the main search query and return paginated results.
     *
     * Search workflow:
     * - Reads the "q" query parameter from the current request
     * - Normalizes the keyword by trimming whitespace and converting to lowercase
     * - Returns an empty paginated result when the query is blank
     * - Computes a weighted relevance score using:
     *   - English and Arabic post titles
     *   - Related tags
     *   - Category name
     *   - English and Arabic post content
     * - Excludes records with zero relevance score
     * - Eager-loads lightweight category and admin relations
     * - Orders the result set by descending relevance
     * - Preserves the current query string during pagination
     *
     * Score weights:
     * - Title match    = 4
     * - Tag match      = 3
     * - Category match = 2
     * - Content match  = 1
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function search(){
        // Normalize the incoming search query.
        $q = strtolower(trim((string) request('q')));
        $baseQuery = Post::query();

        // Return an empty paginator when no search keyword is provided.
        if ($q === '') {
            return $baseQuery->whereRaw('1 = 0')->paginate(20);
        }

        // Build the wildcard pattern used in SQL LIKE expressions.
        $like = "%{$q}%";

        // Assign a weighted relevance score based on where the keyword matches.
        $baseQuery->select('posts.*')
            ->selectRaw("
                (
                    (CASE
                        WHEN LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.title, '$.en'))) LIKE ?
                        OR LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.title, '$.ar'))) LIKE ?
                        THEN 4 ELSE 0
                    END)
                    +
                    (CASE
                        WHEN EXISTS (
                            SELECT 1
                            FROM post_tag
                            JOIN tags ON tags.id = post_tag.tag_id
                            WHERE post_tag.post_id = posts.id
                            AND LOWER(tags.name) LIKE ?
                        )
                        THEN 3 ELSE 0
                    END)
                    +
                    (CASE
                        WHEN EXISTS (
                            SELECT 1
                            FROM categories
                            WHERE categories.id = posts.category_id
                            AND LOWER(categories.name) LIKE ?
                        )
                        THEN 2 ELSE 0
                    END)
                    +
                    (CASE
                        WHEN LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.content, '$.en'))) LIKE ?
                        OR LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.content, '$.ar'))) LIKE ?
                        THEN 1 ELSE 0
                    END)
                ) AS score
            ", [$like, $like, $like, $like, $like, $like]);

        // Execute the scored query through a subquery, filter out non-matching rows,
        // load minimal related data, and paginate the final result set.
        $posts = Post::fromSub($baseQuery, 'searched_posts')
            ->where('score', '>', 0)
            ->with([
                'category:id,name',
                'admin:id,f_name',
            ])
            ->orderByDesc('score')
            ->paginate(20)
            ->withQueryString();

        return $posts;
    }

    /**
     * Retrieve a compact list of matching posts for live-search suggestions.
     *
     * Live search behavior:
     * - Uses the request-provided search term
     * - Normalizes the term using multibyte lowercase conversion
     * - Returns no results when the keyword is empty or shorter than 2 characters
     * - Searches only within post titles (English and Arabic)
     * - Joins the post views table to rank suggestions by popularity
     * - Limits the result set to 5 items for fast UI rendering
     *
     * Returned payload:
     * - posts : matching post collection
     * - q     : original raw search term
     *
     * @param  mixed  $request
     * @return array<string, mixed>
     */
    public function liveSearch($request){
        // Normalize the search term in a multibyte-safe way.
        $q = trim(mb_strtolower((string) $request->q));

        // Skip live search for empty or too-short input values.
        if ($q === '' || mb_strlen($q) < 2) {
            return [];
        }

        // Build the wildcard pattern used in title matching.
        $like = "%{$q}%";

        // Fetch the most relevant title matches and rank them by recorded views.
        $posts = Post::query()
            ->select('posts.id', 'posts.title', 'posts.post_slug')
            ->selectRaw('MAX(COALESCE(post_views.count, 0)) as views_count')
            ->leftJoin('post_views', 'post_views.post_id', '=', 'posts.id')
            ->where(function ($query) use ($like) {
                $query
                    ->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.title, '$.en'))) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(posts.title, '$.ar'))) LIKE ?", [$like]);
            })
            ->groupBy('posts.id', 'posts.title', 'posts.post_slug')
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return [
            'posts' => $posts,
            'q' => $request->q,
        ];
    }
}