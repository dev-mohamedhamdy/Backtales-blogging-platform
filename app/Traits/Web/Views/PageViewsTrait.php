<?php

namespace App\Traits\Web\Views;

use Illuminate\Support\Facades\DB;

/**
 * Provides generic page view tracking logic.
 *
 * Responsibilities:
 * - Prevent duplicate view counts within a defined cookie window
 * - Increment view counters per (page_key, viewer_id)
 * - Persist daily view tracking metadata
 *
 * Expected request payload:
 * - page_key  : unique identifier for the page
 * - viewer_id : unique client identifier (e.g., UUID stored in cookie)
 *
 * Storage strategy:
 * - Uses updateOrInsert to maintain a single record per (page_key, viewer_id)
 * - Increments the `count` column atomically
 */
trait PageViewsTrait {
    /**
     * Track a page view event.
     *
     * Workflow:
     * 1) Generate a deterministic cookie name based on page_key
     * 2) If the cookie already exists → skip counting (prevents refresh spam)
     * 3) Otherwise:
     *    - Increment the view counter in the database
     *    - Set a cookie to prevent re-counting for 24 hours
     *
     * Notes:
     * - count increment uses DB::raw to avoid race conditions
     * - Cookie lifetime is set to 24 hours (60 minutes × 24)
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\Response|null
     */
    public function track($request){
        $today = now()->toDateString();

        $pageKey  = $request->page_key;
        $viewerId = $request->viewer_id;

        // Unique cookie per page to prevent duplicate counts
        $cookieName = 'viewed_' . md5($pageKey);

        // If already viewed within cookie window → skip
        if ($request->hasCookie($cookieName)) {
            return null;
        }

        DB::table('page_views')->updateOrInsert(
            [
                'page_key'  => $pageKey,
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