<?php

namespace App\Http\Controllers\Dashboard\Main;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\Dashboard\Main\SearchTrait;

class SearchController extends Controller {
    use SearchTrait;

    /**
     * Handles the search request from the main search page.
     *
     * Retrieves the search keyword from the incoming HTTP request,
     * delegates the search logic to the SearchTrait, and returns
     * a view containing the full search result page.
     *
     * @param Request $request The incoming HTTP request containing search parameters.
     * @return \Illuminate\View\View The rendered search results page.
     */
    public function searchResult(Request $request) {
        $results = $this->searchResults($request);
        return view('Dashboard.Pages.Main.search-page', compact('results'));
    }

    /**
     * Handles the search request triggered from the search bar component (AJAX/live search).
     *
     * This method returns only the rendered HTML fragment for the search
     * results component instead of a full page, making it suitable for
     * dynamic UI updates without a full page reload.
     *
     * @param Request $request The incoming HTTP request containing search parameters.
     * @return string The rendered HTML of the search results component.
     */
    public function searchBar(Request $request) {
        $results = $this->searchResults($request);
        return view('Dashboard.components.search-results', ['results' => $results ?? collect()])->render();
    }
}
