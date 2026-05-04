<?php

namespace App\Traits\Dashboard\Settings;

use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Posts\Post;
use App\Models\Dashboard\Settings\HomeSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Trait to handle Home Page settings in the Dashboard.
 *
 * Provides methods to:
 *  - Fetch records needed for the Home Settings page.
 *  - Update Home Page settings, including handling the quote image upload.
 */
trait HomeSettingTrait
{
    /**
     * Retrieve data required for the Home Settings page.
     *
     * @return array<string, mixed> Array containing home settings, posts, and categories
     */
    public function homeIndexRecords(): array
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

            // Fetch posts from followed writers (demo/randomized)
            'followedWritersPosts' => Cache::remember('home_followed_demo', now()->addDay(), function () use ($baseQuery) {
                return (clone $baseQuery)->inRandomOrder()->take(6)->get();
            }),
        ];
    }

    /**
     * Update the Home Page settings.
     *
     * Handles updating boolean toggles and optionally updates the quote image.
     * If a new image is uploaded, the old image is deleted from storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function homeSettingUpdate($request): void
    {
        $homeSetting = HomeSetting::first();

        // Handle quote image upload
        if ($request->hasFile('quote_image')) {
            // Delete old quote image if it exists
            if ($homeSetting->quote_image) {
                $oldQuoteImagePath = 'dashboard/assets/images/home-setting/' . $homeSetting->quote_image;
                if (Storage::disk('public')->exists($oldQuoteImagePath)) {
                    Storage::disk('public')->delete($oldQuoteImagePath);
                }
            }

            // Store new image with unique name
            $imageName = time() . rand(1000, 9999) . '.' . $request->quote_image->extension();
            $request->quote_image->storeAs('dashboard/assets/images/home-setting', $imageName);
        }

        // Update home settings fields
        $isUpdated = $homeSetting->update([
            'is_latest_articles'       => $request->boolean('is_latest_articles'),
            'is_quote'                 => $request->boolean('is_quote'),
            'quote_image'              => $request->hasFile('quote_image') ? $imageName : $homeSetting->quote_image,
            'is_categorise'            => $request->boolean('is_categorise'),
            'is_week_top_highlights'   => $request->boolean('is_week_top_highlights'),
            'is_followed_posts'        => $request->boolean('is_followed_posts'),
            'is_newsletter'            => $request->boolean('is_newsletter'),
        ]);

        // Notify the user whether the update was successful or failed
        $isUpdated
            ? connectify(
                'success',
                __('dashboard/popup-messages.home-setting.settings_updated_title'),
                __('dashboard/popup-messages.home-setting.settings_updated_message')
            )
            : connectify(
                'error',
                __('dashboard/popup-messages.home-setting.update_failed_title'),
                __('dashboard/popup-messages.home-setting.update_failed_message')
            );
    }
}
