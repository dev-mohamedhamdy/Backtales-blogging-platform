<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Traits\Dashboard\Settings\AboutSettingTrait;
use App\Http\Requests\Dashboard\Settings\AboutSettingRequest;

/**
 * Controller responsible for handling "About" settings in the Dashboard.
 *
 * Uses the AboutSettingTrait to encapsulate business logic for retrieving and updating settings.
 */
class AboutSettingController extends Controller {
    use AboutSettingTrait;

    /**
     * Display the About settings page.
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
        $records = $this->aboutIndexRecords(); // Fetch records for the About settings page
        return view('Dashboard.Pages.Settings.about-setting', $records);
    }   

    /**
     * Handle updating the About settings.
     *
     * Uses form request validation (AboutSettingRequest) to ensure valid input,
     * then delegates the update logic to the trait method.
     *
     * @param AboutSettingRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update_setting(AboutSettingRequest $request) {
        // Check if the admin has owner-level access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('owner.access')){
            return abort(403);
        }
        $this->aboutSettingUpdate($request); // Perform the update using trait logic
        return redirect()->route('dashboard'); // Redirect back to the dashboard after successful update
    }
}
