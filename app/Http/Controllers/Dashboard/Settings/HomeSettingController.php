<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Traits\Dashboard\Settings\HomeSettingTrait;
use App\Http\Requests\Dashboard\Settings\HomeSettingRequest;

/**
 * Controller responsible for handling Home Page settings in the Dashboard.
 *
 * Utilizes HomeSettingTrait to encapsulate the business logic for
 * retrieving and updating home page settings.
 */
class HomeSettingController extends Controller {
    use HomeSettingTrait;

    /**
     * Display the Home settings page.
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
        $records = $this->homeIndexRecords(); // Fetch records for home page settings
        return view('Dashboard.Pages.Settings.home-setting', $records);
    }

    /**
     * Handle updating the Home settings.
     *
     * Uses form request validation (HomeSettingRequest) to ensure valid input,
     * then delegates the update logic to the trait method.
     *
     * @param HomeSettingRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update_setting(HomeSettingRequest $request) {
        // Check if the admin has owner-level access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('owner.access')){
            return abort(403);
        }
        $this->homeSettingUpdate($request); // Perform the update using trait logic
        return redirect()->route('dashboard'); // Redirect to dashboard after successful update
    }
}
