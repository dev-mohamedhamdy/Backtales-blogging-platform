<?php

namespace App\Http\Controllers\Dashboard\Main;

use App\Http\Controllers\Controller;
use App\Traits\Dashboard\Main\DashboardTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Controller responsible for displaying the main Dashboard page.
 *
 * Utilizes DashboardTrait to encapsulate business logic for retrieving
 * all necessary records and data for the dashboard view.
 */
class DashboardController extends Controller {
    use DashboardTrait;

    /**
     * Display the Dashboard page.
     *
     * Retrieves the necessary data using the trait method and passes it to the view.
     *
     * @return \Illuminate\View\View
     */
    public function index() {
        // Check if the admin has owner-level access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('owner.access')){
            return abort(403);
        }
        $records = $this->dashboardRecords(); // Fetch all records and metrics needed for the dashboard
        return view('Dashboard.Pages.Main.Dashboard', $records); // Pass the data to the dashboard view
    }
}
