<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Posts\Tag;
use Illuminate\Http\Request;

/**
 * Handles rendering the tag page and its related posts.
 *
 * Responsibilities:
 * - Fetching posts associated with a specific tag (route model binding)
 * - Eager-loading required relations to avoid N+1 queries
 * - Returning either a full page view or an AJAX partial response
 */
class TagPageController extends Controller {
    /**
     * Display the tag page with paginated posts.
     *
     * Behavior:
     * - For standard requests: returns the full tag page view.
     * - For AJAX requests: returns the posts component (used for pagination/infinite scroll).
     *
     * Query details:
     * - Fetches posts for the given tag
     * - Eager-loads admin and category relationships
     * - Orders results by latest and paginates 20 per page
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dashboard\Posts\Tag  $tag
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\View
     */
    public function index(Request $request, Tag $tag){
        $posts = $tag->posts()
            ->getQuery()
            ->select('posts.id', 'title', 'description', 'post_slug', 'image', 'admin_id', 'category_id', 'created_at')
            ->with(['admin:id,f_name,l_name', 'admin.profile:id,avatar,gender,admin_id', 'category:id,name,slug'])
            ->latest()
            ->paginate(20);

        return $request->ajax()
            ? view('Web.components.Pages.posts-tag', compact('posts'))
            : view('Web.Pages.tag', compact('tag', 'posts'));
    }
}