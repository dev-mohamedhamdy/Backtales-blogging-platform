<?php

namespace App\Traits\Dashboard\Main;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Comments\Comment;
use App\Models\Web\Post\Like;
use App\Models\Web\Users\User;
use App\Models\Web\Views\PageView;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
        // Retrieve the total page views aggregated by month for the last 6 months
        $totalViewsPerMonth = Cache::remember('dash_views_monthly', now()->addDay(), function(){ 
            return PageView::select(
                DB::raw('SUM(count) as total_sum'), 
                DB::raw("DATE_FORMAT(created_at, '%b-%Y') as month_year"),
            )
            ->groupBy('month_year')
            ->orderByDesc(DB::raw('MIN(created_at)'), 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->pluck('total_sum', 'month_year');
        });
         

        // Get comments ordered by the highest number of 'like' interactions
        $highestRatedComments = Cache::remember('highest_rated_comments', now()->addHour(), function(){ 
            return Comment::select('id','content','user_id', 'post_id')->with(['post:id,post_slug', 'user:id,f_name,l_name', 'user.profile:id,avatar,gender,user_id'])
            ->withCount(['interactions as likes_count' => function ($query) {
                $query->where('type', 'like');
            }])
            ->orderByDesc('likes_count')
            ->take(10)
            ->get();
        }); 

        // Compile dashboard records
        return [
            // Sum of all post views
            'totalPostViews'       => Cache::remember('total_post_views', now()->addHour(), function(){ return DB::table('post_views')->sum('count'); }),    

            // Total number of posts
            'totalPosts'           => Cache::rememberForever('total_posts', function(){ return Post::count(); }),                            

            // Total likes for posts
            'totalPostLikes'       => Cache::remember('total_likes', now()->addHour(), function(){ return Like::count(); }),                            

            // Total registered users
            'totalUsers'           => Cache::remember('total_users', now()->addHour(), function(){ return User::count(); }),                            

            // Latest 10 posts
            'latestPosts'          => Cache::rememberForever('dash_latest_posts', function(){ return Post::latest()->select('id', 'title', 'post_slug', 'image', 'created_at')->take(10)->get(); }), 

            // Users per month as array
            'totalViewsPerMonth'   => $totalViewsPerMonth->toArray(),      

            // Fetch comments sorted by the highest number of 'like' interactions
            'highestRatedComments' => $highestRatedComments,                    
        ];
    }
}
