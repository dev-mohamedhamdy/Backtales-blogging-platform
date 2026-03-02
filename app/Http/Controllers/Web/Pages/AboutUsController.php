<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Traits\Dashboard\Settings\AboutSettingTrait;

/**
 * Handles rendering of the public "About Us" page.
 *
 * Responsibilities:
 * - Retrieving about page content/settings from the dashboard layer
 * - Passing prepared records to the frontend view
 *
 * Data preparation logic is delegated to {@see AboutSettingTrait}.
 */
class AboutUsController extends Controller {
    use AboutSettingTrait;

    /**
     * Display the About Us page.
     *
     * @return \Illuminate\View\View
     */
    public function index(){
        // Retrieve about page data (content, media, etc.)
        $records = $this->aboutIndexRecords();

        return view('Web/Pages/about-us', $records);
    }
}