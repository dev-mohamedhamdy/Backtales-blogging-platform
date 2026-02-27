<?php

namespace App\Traits\Dashboard\Main;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Carbon\Carbon;

/**
 * Trait to provide Dashboard-related data for the admin panel.
 *
 * Encapsulates logic to fetch statistics and records required to render the dashboard view.
 */
trait DashboardTrait {
    /**
     * Retrieve records and statistics for the dashboard.
     *
     * This includes total posts, total users, post views, and more.
     * Also calculates users registered per month (last 5 months) and fetches latest posts.
     *
     * @return array<string, mixed> Array of dashboard metrics and records
     */
    public function dashboardRecords(): array {
        // Calculate users registered per month, grouped by "Month-Year"
        $usersPerMonth = User::orderByDesc('created_at')->get()
            ->groupBy(function ($user) {
                return Carbon::parse($user->created_at)->format('M-Y');
            })
            ->map->count()   // Count users per month
            ->take(5)        // Take last 5 months
            ->reverse();     // Reverse to show oldest to newest

        // Compile dashboard records
        $records = [
            'totalPostViews'       => Post::withSum('views', 'count')->get()->sum('views_sum_count'),    // Sum of all post views
            'totalPosts'           => Post::count(),                  // Total number of posts
            'totalPostLikes'       => 111,                            // Demo value; replace with real logic if available
            'totalUsers'           => User::count(),                  // Total registered users
            'usersPerMonth'        => $usersPerMonth->toArray(),      // Users per month as array
            'latestPosts'          => Post::latest()->take(4)->get(), // Latest 4 posts
            'highestRatedComments' => User::take(4)->get(),           // Demo value; replace with real logic if available
        ];

        return $records;
    }
}
