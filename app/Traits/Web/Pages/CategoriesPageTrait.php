<?php

namespace App\Traits\Web\Pages;

use App\Models\Dashboard\Categories\Category;

/**
 * Provides data preparation logic for the categories page.
 *
 * Responsibilities:
 * - Retrieving top categories based on post count
 * - Resolving the current category (from route parameter or fallback)
 * - Fetching paginated posts for the selected category
 *
 * This trait is intended to be used by the Categories page controller.
 */
trait CategoriesPageTrait {
    /**
     * Prepare the data required to render the categories listing page.
     *
     * Workflow:
     * - Fetch top categories ranked by posts count (limited to 5).
     * - Resolve the active category slug (URL parameter or fallback to the first top category).
     * - Retrieve the corresponding category model by slug.
     * - Load paginated posts for the active category with admin relation.
     *
     * Notes:
     * - Returns null for currentCategory/posts when no valid category is resolved.
     * - Pagination preserves existing query string parameters.
     *
     * @param  string|null  $slug
     * @return array{
     *     topCategories: \Illuminate\Database\Eloquent\Collection,
     *     currentCategory: \App\Models\Web\Categories\Category|null,
     *     posts: \Illuminate\Contracts\Pagination\LengthAwarePaginator|null
     * }
     */
    public function indexRecords($slug): array {

        // Get top 5 categories ordered by number of posts
        $topCategories = Category::select('id', 'name', 'slug', 'image')
            ->withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(5)
            ->get();

        // Determine active slug (route param or fallback to first top category)
        $currentSlug = $slug ?: $topCategories->first()?->slug;

        // Resolve current category by slug
        $currentCategory = $currentSlug
            ? Category::where('slug', $currentSlug)->first()
            : null;

        $posts = null;

        // Load posts only if a valid category is found
        if ($currentCategory) {
            $posts = $currentCategory->posts()
                ->select( 'id', 'title', 'description', 'post_slug', 'image', 'admin_id', 'category_id', 'created_at')
                ->with(['admin:id,f_name,l_name','admin.profile:id,avatar,gender,admin_id'])
                ->latest()
                ->paginate(21)
                ->withQueryString();
        }

        // Return structured dataset for the view layer
        return [
            'topCategories'   => $topCategories,
            'currentCategory' => $currentCategory,
            'posts'           => $posts,
        ];
    }
}