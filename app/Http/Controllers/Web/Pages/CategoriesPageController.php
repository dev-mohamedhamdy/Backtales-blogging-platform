<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Traits\Web\Pages\CategoriesPageTrait;
use Illuminate\Http\Request;

/**
 * Handles rendering of the categories listing page.
 *
 * Responsibilities:
 * - Preparing category page records (current category + posts collection)
 * - Returning either a full page view or an AJAX-rendered partial body
 *
 * Data preparation logic is delegated to {@see CategoriesPageTrait}.
 */
class CategoriesPageController extends Controller {
    use CategoriesPageTrait;

    /**
     * Display the categories page and its posts.
     *
     * Behavior:
     * - For standard requests: returns the full categories page view.
     * - For AJAX requests: returns only the category body partial HTML
     *   (used for filtering/pagination without full page reload).
     *
     * @param  mixed  $category  Optional category identifier (e.g., slug/name) depending on your route setup
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|string
     */
    public function index($category = null, Request $request){
        // Prepare page records (currentCategory, posts, etc.)
        $records = $this->indexRecords($category);

        return $request->ajax()
            ? view('Web.components.Pages.category-body', [
                'currentCategory' => $records['currentCategory'],
                'posts'           => $records['posts'],
            ])->render()
            : view('Web/Pages/categories', $records);
    }
}