<?php

namespace App\Http\Middleware\Dashboard\Admins;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OwnerAccessRequestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow access only to admins with 'owner' role
        // Redirect others back to the previous page
        return Auth::guard('admin')->user()->role != 'owner'
            ? redirect()->back()
            : $next($request);
    }
}
