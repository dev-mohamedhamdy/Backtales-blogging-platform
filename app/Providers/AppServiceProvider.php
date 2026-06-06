<?php

namespace App\Providers;

use App\Http\Controllers\Dashboard\Components\NavBarNotificationsController;
use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Posts\Tag;
use App\Models\Dashboard\Settings\WebSetting;
use App\Models\Web\Users\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Define application authorization gates for admin roles and permissions
        Gate::define('owner.access', function (Admin $admin) {
            return $admin->role == 'owner';
        });

        // Allow access for owners and admins
        Gate::define('admin.access', function (Admin $admin) {
            return $admin->role == 'owner' || $admin->role == 'admin';
        });

        // Control post actions: owners have full access, others only to their own posts
        Gate::define('post.actions', function (Admin $admin, $post) {
            if ($admin->role == 'owner') {
                return true;
            }

            return $admin->id == $post->admin_id;
        });

        // Allow the action only if the user's email address has been verified.
        Gate::define('user.verified', function (User $user) {
            return $user->email_verified_at;
        });

        View::composer('*', function ($view) {
            // Retrieve the global website settings.
            // These settings are shared across all views to provide
            // consistent access to site-wide configuration (e.g. logo, meta data).
            $webSettings = Cache::rememberForever('web_settings', function () { return WebSetting::first(); });

            // Make the website settings available to all views.
            $view->with('webSettings', $webSettings);
        });


        View::composer('web.components.footer', function ($view) {
            // Cache the top categories displayed in the footer to reduce database queries.
            // The cache is refreshed every hour to keep the data reasonably up to date.
            $categories = Cache::remember('footer_top_categories', now()->addDay(), function () {
                return Category::withCount('posts')
                    ->orderByDesc('posts_count')
                    ->limit(8)
                    ->get();
            });

            // Cache the most popular tags for the footer.
            // This improves performance by avoiding repeated aggregation queries
            // on every page load.
            $tags = Cache::remember('footer_top_tags', now()->addDay(), function () {
                return Tag::withCount('posts')
                    ->orderByDesc('posts_count')
                    ->limit(9)
                    ->get();
            });

            // Share the cached footer data with the footer view.
            $view->with(compact('categories', 'tags'));
        });
        
        
        // Bind navbar notifications data to the dashboard header view.
        View::composer('Dashboard.components.header', function ($view) {
            $data = app(NavBarNotificationsController::class)->data();
            $view->with($data);
        });

        /**
         * Define rate limiting rules for email subscriptions.
         *
         * Logic:
         * - Applies only to guest users (non-authenticated subscriptions).
         * - Limits attempts to 3 requests every 15 minutes per IP address.
         * - Returns a custom JSON response when the limit is exceeded,
         *   suitable for AJAX-based forms.
         *
         * Key:
         * - Uses the request IP to uniquely identify the client.
         *
         * @param  \Illuminate\Http\Request  $request
         * @return \Illuminate\Cache\RateLimiting\Limit|null
         */
        RateLimiter::for('subscriptions', function (Request $request) {
            if ($request->type == 'guest') {
                return Limit::perMinutes(15, 3)->by($request->ip())->response(function () {
                    return response()->json([
                        'status' => false,
                        'errors' => [
                            'email' => [
                                'You have exceeded the maximum number of attempts. Please try again in 10 minutes.'
                            ],
                        ],
                    ], 200);
                });
            }
        });

        // Apply rate limiting for web user sign-in attempts based on IP address
        RateLimiter::for('web-signin', function (Request $request) {
            return Limit::perMinutes(10, 10)->by($request->ip())
                // Return validation error response when limit is exceeded
                ->response(function () {
                    return redirect()
                        ->back()
                        ->withErrors([
                            'web-limit' => __('auth.signin.web-limit')
                        ]);
                });
        });

        // Apply stricter rate limiting for dashboard admin sign-in attempts
        RateLimiter::for('dashboard-signin', function (Request $request) {
            // Handle excessive failed login attempts
            return Limit::perMinutes(20, 5)->by($request->ip())->response(function () use ($request) {
                    // Auto-suspend admin account if email exists and conditions are met
                    if ($request->filled('email')) {
                        $admin = Admin::where('email', $request->email)->first();

                        // Prevent suspending owners or already suspended accounts
                        if ($admin && $admin->status !== 'suspended' && $admin->role !== 'owner') {
                            $admin->update([
                                'status' => 'suspended'
                            ]);
                        }
                    }

                    // Redirect back with rate limit error message
                    return redirect()->back()->withErrors(['dashboard-limit' => __('auth.signin.dashboard-limit')]);
                });
        });
    }
}
