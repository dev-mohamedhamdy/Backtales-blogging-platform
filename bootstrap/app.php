<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    // Configure routing for your application
    ->withRouting(
        web: __DIR__.'/../routes/web.php',          // Main web routes
        commands: __DIR__.'/../routes/console.php', // Artisan console routes
        health: '/up',                              // Health check endpoint
        using: function () {
            // Group admin dashboard routes with prefix and middleware
            Route::middleware('admin')
                ->prefix('dashboard')
                ->group(base_path('routes/admin.php'));
        },
    )

    // Configure middleware
    ->withMiddleware(function (Middleware $middleware) {

        // Define a custom middleware group for "admin"
        $middleware->group('admin', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Aliases for easier usage in routes
        $middleware->alias([
            /**
            * Override default auth & guest middleware 
            * to use custom Authenticate and RedirectIfAuthenticated classes
            **/
            'auth'   => \App\Http\Middleware\Authenticate::class,
            'guest'  => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'verified'  => \App\Http\Middleware\EnsureEmailIsVerified::class,
            'email.not.verified'  => \App\Http\Middleware\Dashboard\Auth\EnsureEmailNotVerified::class,
            'owner.access.request'  => \App\Http\Middleware\Dashboard\Admins\OwnerAccessRequestMiddleware::class,
            'admin.status'  => \App\Http\Middleware\Dashboard\Admins\AdminStatusMiddleware::class,
            'admin.management'  => \App\Http\Middleware\Dashboard\Admins\AdminManagementMiddleware::class,
        ]);
    })

    // Configure exception handling
    ->withExceptions(function (Exceptions $exceptions) {
        // Add custom exception handling here if needed
    })

    ->create();
