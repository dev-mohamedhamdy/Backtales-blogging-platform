<?php

namespace App\Http\Middleware\Dashboard\Admins;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminStatusMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $check): Response {
        // Check access for suspended admins
        if($check == 'access'){
            $adminSession = Auth::guard('admin')->user();
            // Redirect suspended non-owner admins to the suspended page
            if($adminSession->role != 'owner' && $adminSession->status == 'suspended'){
                return redirect()->route('admin.suspended');
            }
        }

        // Block access for pages that should not be accessed by non-suspended admins
        if($check == 'block'){
            $admin = Auth::guard('admin')->user();
            if($admin->status != 'suspended'){
                // If coming from suspended or verification notice pages, redirect to admin list
                // Otherwise, go back to previous page
                return url()->previous() == route('admin.suspended') || url()->previous() == route('admin.verification.notice')
                    // Redirect the admin based on their role
                    ? ($admin->role == 'owner'? redirect()->route('dashboard') : ($admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list')))
                    : redirect()->back();
            }
        }
        
        // Continue to the next middleware/request
        return $next($request);
    }
}
