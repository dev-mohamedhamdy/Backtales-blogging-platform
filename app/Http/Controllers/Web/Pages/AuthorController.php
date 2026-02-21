<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Admins\Admin;
use App\Models\Web\Post\Follow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles displaying an author's public profile page.
 *
 * Responsible for:
 * - Retrieving the author's posts with pagination
 * - Determining whether the authenticated user follows the author
 * - Returning either a full page view or an AJAX partial response
 */
class AuthorController extends Controller {
    /**
     * Display the author page with their published posts.
     *
     * If the request is AJAX-based, a rendered posts component and
     * pagination state are returned as a JSON-compatible array.
     * Otherwise, the full author page view is rendered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dashboard\Admins\Admin  $admin  The author instance (route model binding)
     * @return \Illuminate\View\View|array
     */
    public function index(Request $request, Admin $admin){
        // Retrieve the author's posts ordered by latest and paginate them
        $posts = $admin->posts()->latest()->paginate(9)->onEachSide(0);

        // Determine if the currently authenticated user follows this author
        $is_following = Follow::where('admin_id', $admin->id)->where('user_id', Auth::user()?->id)->exists();

        // Return partial content for AJAX requests (used in infinite scroll or load more)
        return $request->ajax()
            ? [
                'body' => view('Web/components/Pages/posts-author', compact('posts'))->render(),
                'isLastPage' => !$posts->hasMorePages(),
            ]
            : view('Web.Pages.author', compact('admin', 'posts', 'is_following'));
    }
}