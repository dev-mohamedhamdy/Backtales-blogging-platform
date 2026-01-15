<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;
        $admin = Auth::guard('admin')->user();
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return match ($guard) {
                    // Redirect the admin based on their role
                    'admin' => $admin->role == 'owner'? redirect()->route('dashboard') : ($admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list') ),
                    'web'   => redirect('/home'),
                    default => redirect('/'),
                };
            }
        }

        return $next($request);
    }
}
