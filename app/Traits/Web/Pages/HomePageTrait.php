<?php

namespace App\Traits\Web\Pages;

use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Posts\Post;
use App\Models\Dashboard\Settings\HomeSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

trait HomePageTrait
{
    /**
     * Build the dataset required for rendering the home page.
     *
     * Responsibilities:
     * - Provide global home settings.
     * - Retrieve header posts (priority-based or fallback random selection).
     * - Load latest posts for general listing.
     * - Fetch top categories ranked by post count.
     * - Identify trending posts from the past week based on views.
     * - Retrieve posts from writers followed by the authenticated user.
     *
     * Notes:
     * - Uses a shared base query to ensure consistency and reduce duplication.
     * - Clones the base query to avoid query mutation side effects.
     *
     * @return array<string, mixed>
     */
    public  function homePageRecords(): array
    {
        // Base query for posts with common selected fields and relationships
        $baseQuery = Post::select('id', 'title', 'post_slug', 'image', 'admin_id', 'category_id', 'created_at')->with(['admin:id,f_name,l_name', 'admin.profile:id,avatar,gender,admin_id', 'category:id,name,slug']);

        return [
            // Fetch the home page settings (assumes only one record exists)
            'homeSetting' => Cache::rememberForever('home_settings', function () {
                return HomeSetting::first();
            }),

            // Fetch posts to display in the header
            'headerPosts' => Cache::rememberForever('header_posts', function () use ($baseQuery) {
                return (clone $baseQuery)->where('show_in_header', true)->exists()
                    ? (clone $baseQuery)->where('show_in_header', true)->addSelect('description')->orderByDesc('updated_at')->take(5)->get()
                    : (clone $baseQuery)->inRandomOrder()->addSelect('description')->take(3)->get();
            }),

            // Fetch all latest posts
            'latestPosts' =>  Cache::rememberForever('home_latest_posts', function () use ($baseQuery) {
                return (clone $baseQuery)->latest()->take(50)->get();
            }),

            // Fetch top 5 categories with most posts
            'categories' => Cache::remember('home_top_categories', now()->addDay(), function () {
                return Category::select('id', 'name', 'image', 'slug')->withCount('posts')->orderByDesc('posts_count')->take(5)->get();
            }),

            // Fetch top posts from the past week based on views
            'weeklyTopPosts' => Cache::remember('home_weekly_top_posts', now()->addDay(), function () use ($baseQuery) {
                return (clone $baseQuery)->where('created_at', '>=', now()->subWeek())
                    ->withSum('views as total_views', 'count')
                    ->orderByDesc('total_views')
                    ->take(5)
                    ->get();
            }),

            // Retrieve the 6 latest posts from writers followed by the authenticated user
            'followedWritersPosts' => auth('web')->check() ? (clone $baseQuery)->whereIn('admin_id', Auth::user()->following->pluck('admin_id'))->latest()->take(6)->get() : [],
        ];
    }
}
