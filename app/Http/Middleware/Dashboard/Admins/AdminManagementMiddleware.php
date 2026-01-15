<?php

namespace App\Http\Middleware\Dashboard\Admins;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminManagementMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $check): Response {
        // Check access for admins with 'request' role
        if($check == 'access'){
            if(Auth::guard('admin')->user()->role == 'request'){
                // Redirect admins with pending request role to loading-request page
                return redirect()->route('admin.loading-request');
            }
        }

        // Block access for certain pages based on role
        if($check == 'block'){
            $admin = Auth::guard('admin')->user();
            if($admin->role != 'request'){
                // If coming from loading-request or verification notice, redirect to admin list
                // Otherwise, go back to previous page
                return url()->previous() == route('admin.loading-request') || url()->previous() == route('admin.verification.notice')
                    // Redirect the admin based on their role
                    ?  ($admin->role == 'owner'? redirect()->route('dashboard') : ($admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list')))
                    : redirect()->back();
            }
        }
        
        // Continue to the next middleware/request
        return $next($request);
    }
}
