<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

return Application::configure(basePath: dirname(__DIR__))

    // Configure routing for your application
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php', // Artisan console routes
        health: '/up',                              // Health check endpoint
        then: function () {
            // Main web routes
            Route::middleware('web')
            ->prefix(LaravelLocalization::setLocale())
            ->group(base_path('routes/web.php'));
            
            // Group admin dashboard routes with prefix and middleware
            Route::middleware('admin')
                ->prefix(LaravelLocalization::setLocale().'/dashboard')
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

        // Define a custom middleware group for "web"
        $middleware->group('web', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\Web\Auth\CheckBanned::class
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
            'admin.status'  => \App\Http\Middleware\Dashboard\Admins\AdminStatusMiddleware::class,
            'admin.management'  => \App\Http\Middleware\Dashboard\Admins\AdminManagementMiddleware::class,
            /**** OTHER MIDDLEWARE ALIASES ****/
            'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
            /**** OTHER MIDDLEWARE ALIASES END ****/
        ]);
    })

    // Configure exception handling
    ->withExceptions(function (Exceptions $exceptions) {
        // Add custom exception handling here if needed
    })

    ->create();
