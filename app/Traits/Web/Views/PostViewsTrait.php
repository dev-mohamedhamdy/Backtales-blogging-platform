<?php

namespace App\Traits\Web\Views;

use Illuminate\Support\Facades\DB;

/**
 * Provides post-specific view tracking logic.
 *
 * Responsibilities:
 * - Prevent duplicate view increments within a defined cookie window
 * - Increment view counters per (post_id, viewer_id)
 * - Store daily tracking metadata for analytics
 *
 * Expected request payload:
 * - post_id   : identifier of the viewed post
 * - viewer_id : unique client identifier (e.g., UUID stored in cookie)
 *
 * Persistence strategy:
 * - Uses updateOrInsert to maintain one record per (post_id, viewer_id)
 * - Increments the `count` column atomically using DB::raw
 */
trait PostViewsTrait {
    /**
     * Track a post view event.
     *
     * Workflow:
     * 1) Generate a deterministic cookie name based on post_id
     * 2) If the cookie already exists → skip counting (prevents refresh spam)
     * 3) Otherwise:
     *    - Increment the view counter in the database
     *    - Set a cookie to prevent re-counting for 24 hours
     *
     * Notes:
     * - Cookie lifetime is set to 24 hours (60 minutes × 24)
     * - Proper indexing on (post_id, viewer_id) is recommended
     *   for performance and data integrity
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\Response|null
     */
    public function track($request){
        $today = now()->toDateString();

        $postId   = $request->post_id;
        $viewerId = $request->viewer_id;

        // Unique cookie per post to prevent duplicate counts
        $cookieName = 'viewed_' . md5($postId);

        // If already viewed within cookie window → skip
        if ($request->hasCookie($cookieName)) {
            return null;
        }

        DB::table('post_views')->updateOrInsert(
            [
                'post_id'   => $postId,
                'viewer_id' => $viewerId,
            ],
            [
                'view_date'  => $today,
                'count'      => DB::raw('count + 1'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Prevent re-counting for 24 hours
        return response()
            ->noContent()
            ->cookie($cookieName, 1, 60 * 24);
    }
}