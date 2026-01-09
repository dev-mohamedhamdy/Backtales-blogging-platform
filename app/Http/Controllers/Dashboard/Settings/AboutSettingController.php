<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Settings\AboutSettingRequest;
use App\Traits\Dashboard\Settings\AboutSettingTrait;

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
        $this->aboutSettingUpdate($request); // Perform the update using trait logic
        return redirect()->route('dashboard'); // Redirect back to the dashboard after successful update
    }
}
