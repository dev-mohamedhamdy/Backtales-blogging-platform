<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Admins\Admin;
use App\Traits\Web\Pages\AuthourPageTrait;
use Illuminate\Http\Request;

/**
 * Handles displaying an author's public profile page.
 *
 * Responsible for:
 * - Retrieving the author's posts with pagination
 * - Determining whether the authenticated user follows the author
 * - Returning either a full page view or an AJAX partial response
 */
class AuthorController extends Controller {
    use AuthourPageTrait;
    /**
     * Render the author page or return AJAX payload for infinite scroll.
     *
     * Behavior:
     * - Loads author dataset (posts + metadata) via indexRecords().
     * - For AJAX requests: returns rendered posts HTML and pagination state.
     * - For normal requests: returns the full author page view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dashboard\Admins\Admin  $admin
     * @return \Illuminate\View\View|array
     */
    public function index(Request $request, Admin $admin){

        // Retrieve author data (posts, follow state, etc.)
        $records = $this->indexRecords($admin);

        // Extract paginated posts collection
        $posts = $records['posts'];

        // Return partial response for AJAX (e.g., infinite scroll)
        return $request->ajax()
            ? [
                'body' => view('Web/components/Pages/posts-author', compact('posts', 'admin'))->render(),
                'isLastPage' => !$posts->hasMorePages(),
            ]
            : view('Web.Pages.author', $records);
    }
}