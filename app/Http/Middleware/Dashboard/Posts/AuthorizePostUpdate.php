<?php

namespace App\Http\Middleware\Dashboard\Posts;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthorizePostUpdate
{
    /**
     * Handle the authorization for updating a post.
     * Allows only the post owner or the admin with 'owner' role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('admin')->user()->role != 'owner' && $request->post->admin_id != Auth::guard('admin')->user()->id){
            abort(403);
        }
        
        return $next($request);
    }
}
