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
     * Build paginated interaction datasets for the given user.
     *
     * Pagination details:
     * - 12 items per page
     * - Custom page query parameters:
     *      liked_page
     *      shares_page
     *      saved_page
     * - withQueryString() preserves existing query parameters
     *
     * @param  \App\Models\Web\Users\User  $user
     * @return array<string, \Illuminate\Contracts\Pagination\LengthAwarePaginator>
     */
    public function indexRecords($user): array {
        return [
            'liked_posts' => $user->likedPosts()->paginate(12, ['*'], 'liked_page')->withQueryString(),
            'shares' => $user->sharedPosts()->paginate(12, ['*'], 'shares_page')->withQueryString(),
            'saved_posts' => $user->savedPosts()->paginate(12, ['*'], 'saved_page')->withQueryString(),
        ];
    }
}