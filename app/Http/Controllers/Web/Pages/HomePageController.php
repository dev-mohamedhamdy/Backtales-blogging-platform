<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Traits\Web\Pages\HomePageTrait;

class HomePageController extends Controller {
    use HomePageTrait;

    /**
     * Display the home page.
     *
     * This method retrieves all data required for rendering
     * the home page using a dedicated trait to keep the
     * controller lightweight and focused.
     */
    public function index() {
        // Fetch all records needed for the home page view.
        $records = $this->homePageRecords();

        // Render the home page view with the prepared data.
        return view('Web.Pages.home', $records);
    }
}
