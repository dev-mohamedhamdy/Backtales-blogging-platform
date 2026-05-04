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
    public function searchResults(){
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
            ->select('id','title','post_slug','image','category_id','admin_id','created_at')
            ->with([
                'category:id,name',
                'admin:id,f_name',
                'admin.profile:id,avatar,gender,admin_id'
            ])
            ->orderByDesc('score')
            ->paginate(20)
            ->withQueryString();
        return $posts;
    }

    /**
     * Retrieve a lightweight set of posts for live search suggestions.
     *
     * Behavior:
     * - Accepts a raw search query from the request.
     * - Normalizes input using multibyte lowercase handling.
     * - Ignores queries shorter than 2 characters to reduce unnecessary load.
     * - Performs case-insensitive search on localized JSON fields (title, description).
     * - Ranks results by popularity using aggregated views count.
     * - Limits results to 5 records for optimal frontend performance.
     *
     * Response:
     * - posts : collection of matched posts (id, title, slug, views_count)
     * - q     : original search query (unmodified)
     *
     * @param  mixed  $request
     * @return array<string, mixed>
     */
    public function liveSearch($request) {

        // Normalize input: trim spaces + convert to lowercase (multibyte-safe)
        $q = trim(mb_strtolower((string) $request->q));

        // Prevent execution for very short queries (performance optimization)
        if (mb_strlen($q) < 2) {
            return ['posts' => [], 'q' => $request->q];
        }

        // Prepare LIKE pattern for partial matching
        $like = "%{$q}%";

        // Build query for matching posts
        $posts = Post::query()
            ->select('id', 'title', 'post_slug')
            ->withSum('views as views_count', 'count') 
            ->where(function ($query) use ($like) {
                $query->whereRaw("LOWER(title->> '$.en') LIKE ?", [$like])
                    ->orWhereRaw("LOWER(title->> '$.ar') LIKE ?", [$like])
                    ->orWhereRaw("LOWER(description->> '$.en') LIKE ?", [$like])
                    ->orWhereRaw("LOWER(description->> '$.ar') LIKE ?", [$like]);
            })
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        // Return structured response
        return [
            'posts' => $posts,
            'q' => $request->q,
        ];
    }
}