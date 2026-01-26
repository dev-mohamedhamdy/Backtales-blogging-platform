<?php

namespace App\Providers;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Settings\WebSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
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

        View::composer('*', function($view){
            $webSettings = WebSetting::first();
            $view->with('webSettings', $webSettings);
        });
    }
}
