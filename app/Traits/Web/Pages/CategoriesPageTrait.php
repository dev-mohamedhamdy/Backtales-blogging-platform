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
     * Build the dataset required to render the categories page.
     *
     * Workflow:
     * 1) Retrieve top 5 categories ordered by total posts count.
     * 2) Determine the active category:
     *    - If a category name is provided → use it.
     *    - Otherwise → fallback to the first top category (if available).
     * 3) Retrieve paginated posts (21 per page) for the resolved category,
     *    eager-loading the related admin to prevent N+1 queries.
     *
     * @param  string|null  $category  Category name (or identifier) from route
     * @return array<string, mixed>
     */
    public function indexRecords($category): array {
        // Retrieve top 5 categories ranked by posts count
        $topCategories = Category::select('name', 'image')
            ->withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(5)
            ->get();

        // Determine the current category name (fallback to first top category)
        $currentCategoryName = $category ?? $topCategories->first()?->name;

        // Resolve the current category model
        $currentCategory = $currentCategoryName
            ? Category::where('name', $currentCategoryName)->first()
            : null;

        // Retrieve posts for the current category (if exists)
        $posts = $currentCategory
            ? $currentCategory->posts()
                ->with('admin')
                ->latest()
                ->paginate(21)
            : collect();

        return [
            'topCategories'  => $topCategories,
            'currentCategory'=> $currentCategory,
            'posts'          => $posts,
        ];
    }
}