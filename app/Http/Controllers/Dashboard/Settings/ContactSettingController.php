<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Settings\ContactSettingRequest;
use App\Models\Dashboard\Settings\ContactSetting;
use App\Traits\Dashboard\Settings\ContactSettingTrait;

/**
 * Controller responsible for handling Contact settings in the Dashboard.
 *
 * This controller leverages the ContactSettingTrait to encapsulate
 * the business logic for retrieving and updating contact settings.
 */
class ContactSettingController extends Controller {
    use ContactSettingTrait;

    /**
     * Display the Contact settings page.
     *
     * Retrieves the first ContactSetting record and passes it to the view.
     *
     * @return \Illuminate\View\View
     */
    public function index() {
        $contactSetting = ContactSetting::first(); // Fetch the first (and likely only) contact setting record
        return view('Dashboard.Pages.Settings.contact-setting', compact('contactSetting'));
    }

    /**
     * Handle updating the Contact settings.
     *
     * Uses form request validation (ContactSettingRequest) to ensure valid input,
     * then delegates the update logic to the trait method.
     *
     * @param ContactSettingRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update_setting(ContactSettingRequest $request) {
        $this->contactSettingUpdate($request); // Perform update using trait logic
        return redirect()->route('dashboard'); // Redirect back to dashboard after successful update
    }
}
