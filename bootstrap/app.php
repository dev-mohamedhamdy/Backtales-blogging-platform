<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $middleware->validateCsrfTokens(except: [
            '*/dashboard/signout',
            'dashboard/signout',
            '*/signout',
            '/signout',
        ]);
    })

    // Configure exception handling
    ->withExceptions(function (Exceptions $exceptions) {
        // Redirect back to the previous page while preserving submitted form data,
        // excluding the CSRF token from the flashed input.
        $exceptions->render(function (Request $request) {
            return back()->withInput($request->except('_token'));
        });

        // Redirect unauthorized dashboard users to an appropriate dashboard page based on their role.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {

            // Apply custom handling only for dashboard routes
            $isAdminDashboard = $request->is('*/dashboard/*') || $request->is('*/dashboard');

            if ($e->getStatusCode() === 403 && $isAdminDashboard) {

                // Get the authenticated admin user
                $admin = Auth::guard('admin')->user();

                // Redirect according to role-specific dashboard access
                return $admin->role == 'owner'
                    ? redirect()->route('dashboard')
                    : ($admin->role == 'admin'
                        ? redirect()->route('admin.list')
                        : redirect()->route('post.list'));
            }
        });
    })

    ->create();
