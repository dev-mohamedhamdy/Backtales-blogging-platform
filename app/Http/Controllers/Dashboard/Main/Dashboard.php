<?php

namespace App\Http\Controllers\Dashboard\Main;

use App\Http\Controllers\Controller;
use App\Traits\Dashboard\Main\DashboardTrait;

/**
 * Controller responsible for displaying the main Dashboard page.
 *
 * Utilizes DashboardTrait to encapsulate business logic for retrieving
 * all necessary records and data for the dashboard view.
 */
class Dashboard extends Controller {
    use DashboardTrait;

    /**
     * Display the Dashboard page.
     *
     * Retrieves the necessary data using the trait method and passes it to the view.
     *
     * @return \Illuminate\View\View
     */
    public function index() {
        $records = $this->dashboardRecords(); // Fetch all records and metrics needed for the dashboard
        return view('Dashboard.Pages.Main.Dashboard', $records); // Pass the data to the dashboard view
    }
}
