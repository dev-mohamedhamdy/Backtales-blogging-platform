<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Traits\Web\Pages\SearchResultsTrait;
use Illuminate\Http\Request;

/**
 * Handles search result pages and live search functionality.
 *
 * Responsibilities:
 * - Rendering the main search results page
 * - Handling AJAX-based search pagination
 * - Providing live search suggestions for the search bar
 *
 * Core search logic is delegated to {@see SearchResultsTrait}.
 */
class SearchResultsController extends Controller {
    use SearchResultsTrait;

    /**
     * Display the search results page.
     *
     * Behavior:
     * - For standard requests: returns the full search results page.
     * - For AJAX requests: returns only the posts results component
     *   (used for pagination or dynamic updates).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\View
     */
    public function index(Request $request){
        // Retrieve search results
        $posts = $this->searchResults();

        return $request->ajax()
            ? view('Web.components.Pages.posts-search-results', compact('posts'))
            : view('Web/Pages/search', compact('posts'));
    }

    /**
     * Handle live search requests from the search bar.
     *
     * This endpoint returns rendered HTML for search suggestions
     * while the user types in the search input.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    public function liveSearchBar(Request $request){
        $records = $this->liveSearch($request);

        return view('Web.components.search-results', $records)->render();
    }
}