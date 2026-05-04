<?php

namespace App\Traits\Web\Users;

/**
 * Provides reusable logic for retrieving paginated
 * post interaction data for a user profile/details page.
 *
 * Responsibilities:
 * - Fetch liked posts
 * - Fetch shared posts
 * - Fetch saved posts
 *
 * Each interaction type uses a dedicated pagination key
 * to allow independent pagination on the same page.
 */
trait ManagesPostInteractionsTrait {
    /**
     * Build paginated datasets for user interactions (likes, shares, saved posts).
     *
     * Pagination:
     * - 12 items per dataset
     * - Custom page query parameters:
     *      liked_page
     *      shares_page
     *      saved_page
     * - withQueryString() preserves existing query parameters
     *
     * Notes:
     * - Applies a shared query modifier to ensure consistent selection, ordering, and eager loading
     * - Optimized to select only required columns from the posts table
     *
     * @param  \App\Models\Web\Users\User  $user
     * @return array{
     *     user: \App\Models\Web\Users\User,
     *     liked_posts: \Illuminate\Contracts\Pagination\LengthAwarePaginator,
     *     shares: \Illuminate\Contracts\Pagination\LengthAwarePaginator,
     *     saved_posts: \Illuminate\Contracts\Pagination\LengthAwarePaginator
     * }
     */
    public function indexRecords($user): array {

        // Shared query modifier for all interaction types
        $applyStandardFilters = function ($query) {
            return $query
                ->select(
                    'posts.id',
                    'posts.title',
                    'posts.description',
                    'posts.post_slug',
                    'posts.image',
                    'posts.category_id'
                )
                ->with('category:id,name,slug')
                ->latest('posts.created_at');
        };

        return [
            // User model instance
            'user' => $user,

            // Posts liked by the user
            'liked_posts' => $applyStandardFilters($user->likedPosts())->paginate(12, ['*'], 'liked_page')->withQueryString(),

            // Posts shared by the user
            'shares' => $applyStandardFilters($user->sharedPosts())->paginate(12, ['*'], 'shares_page')->withQueryString(),

            // Posts saved (bookmarked) by the user
            'saved_posts' => $applyStandardFilters($user->savedPosts())->paginate(12, ['*'], 'saved_page')->withQueryString(),
        ];
    }
}