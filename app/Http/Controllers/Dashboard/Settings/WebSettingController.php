<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Dashboard\Settings\WebSetting;
use App\Traits\Dashboard\Settings\WebSettingTrait;
use App\Http\Requests\Dashboard\Settings\WebSettingRequest;
use Illuminate\Support\Facades\Cache;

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
        // Check if the admin has owner-level access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('owner.access')){
            return abort(403);
        }
        $webSetting = Cache::rememberForever('web_settings', function () { return WebSetting::first(); }); // Fetch the first (main) website setting record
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
        // Check if the admin has owner-level access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('owner.access')){
            return abort(403);
        }
        $this->webSettingUpdate($request); // Perform update using trait logic
        return redirect()->route('dashboard'); // Redirect back to dashboard after successful update
    }
}
