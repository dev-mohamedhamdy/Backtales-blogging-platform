<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Settings\WebSettingRequest;
use App\Models\Dashboard\Settings\WebSetting;
use App\Traits\Dashboard\Settings\WebSettingTrait;

/**
 * Controller responsible for handling Website settings in the Dashboard.
 *
 * Uses the WebSettingTrait to encapsulate the business logic
 * for retrieving and updating website settings.
 */
class WebSettingController extends Controller {
    use WebSettingTrait;

    /**
     * Display the Web settings page.
     *
     * Retrieves the first WebSetting record and passes it to the view.
     *
     * @return \Illuminate\View\View
     */
    public function index() {
        $webSetting = WebSetting::first(); // Fetch the first (main) website setting record
        return view('Dashboard.Pages.Settings.web-setting', compact('webSetting'));
    }

    /**
     * Handle updating the Web settings.
     *
     * Uses form request validation (WebSettingRequest) to ensure valid input,
     * then delegates the update logic to the trait method.
     *
     * @param WebSettingRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update_setting(WebSettingRequest $request) {
        $this->webSettingUpdate($request); // Perform update using trait logic
        return redirect()->route('dashboard'); // Redirect back to dashboard after successful update
    }
}
