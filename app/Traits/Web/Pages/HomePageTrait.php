<?php

namespace App\Traits\Web\Pages;

use App\Models\Dashboard\Posts\Post;
use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Settings\HomeSetting;

trait HomePageTrait {
    
    public  function homePageRecords() : array {
        return [
            // Fetch the home page settings (assumes only one record exists)
            'homeSetting' => HomeSetting::first(),

            // Fetch posts to display in the header
            'headerPosts' => Post::where('show_in_header', true)->exists()
                ? Post::where('show_in_header', true)->orderByDesc('updated_at')->take(5)->get()
                : Post::inRandomOrder()->take(3)->get(),

            // Fetch all latest posts
            'latestPosts' => Post::latest()->get(),

            // Fetch top 5 categories with most posts
            'categories' => Category::withCount('posts')->orderByDesc('posts_count')->take(5)->get(),

            // Fetch top posts from the past week based on views
            'weeklyTopPosts' => Post::where('created_at', '>=', now()->subWeek())->withCount('views')
                ->orderByDesc('views_count')->take(5)->get(),

            // Fetch posts from followed writers (demo/randomized)
            'followedWritersPosts' => Post::inRandomOrder()->take(6)->get(),
        ];
    }
}
