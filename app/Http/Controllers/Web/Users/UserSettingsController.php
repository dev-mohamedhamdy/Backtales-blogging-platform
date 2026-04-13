<?php

namespace App\Http\Controllers\Web\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Users\UserSettingsRequest;
use App\Models\Web\Pages\EmailSubscriber;
use App\Models\Web\Users\User;
use App\Traits\Web\Users\UserProfileTrait;
use Illuminate\Support\Facades\Auth;

/**
 * Manages the authenticated user's settings page and update actions.
 *
 * Responsibilities:
 * - Rendering the user settings page
 * - Routing settings update requests to the appropriate update handler
 * - Updating privacy settings flags/values on the user's settings relation
 *
 * Note:
 * Core update logic is delegated to {@see UserProfileTrait}.
 */
class UserSettingsController extends Controller {
    use UserProfileTrait;

    /**
     * The currently authenticated user.
     *
     * Note: This is resolved at controller instantiation time.
     * If auth state can change during the request lifecycle, consider
     * resolving via request()->user() inside each method instead.
     *
     * @var \App\Models\Web\Users\User
     */
    public User $user;

    /**
     * Create a new controller instance and bind the authenticated user.
     */
    public function __construct(){
        $this->user = Auth::user();
    }

    /**
     * Display the user settings page.
     *
     * @return \Illuminate\View\View
     */
    public function Settings(){
        $user = $this->user;
        
        // Check if the user's email is subscribed
        $isSubscribed = EmailSubscriber::where('email', $user->email)->exists();

        return view('Web/Pages/user-settings', compact('user', 'isSubscribed'));
    }

    /**
     * Handle user settings updates based on the provided "type".
     *
     * Supported types:
     * - profile          : Update basic profile information
     * - presonal_info    : Update personal information (typo kept for compatibility)
     * - social_links     : Update social links
     * - update_password  : Update account password
     * - change_email     : Update email and reset verification state
     * - privacy_settings : Update privacy flags stored in the settings relation
     *
     * The corresponding update logic (except privacy settings) is delegated to
     * {@see UserProfileTrait} methods.
     *
     * @param  \App\Http\Requests\Web\Users\UserSettingsRequest  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed|null
     */
    public function SettingUpdate(UserSettingsRequest $request){
        if ($request->type === 'profile') {
            return $this->updateProfile($request);
        }

        if ($request->type === 'presonal_info') {
            return $this->updatePresonalInfo($request);
        }

        if ($request->type === 'social_links') {
            return $this->updateSocialLinks($request);
        }

        if ($request->type === 'update_password') {
            return $this->updatePassword($request);
        }

        if ($request->type === 'change_email') {
            return $this->updateEmail($request);
        }

        if ($request->type === 'privacy_settings') {
            // Update a single privacy setting key resolved from configuration.
            // The value is expected to be JSON-encoded (e.g., true/false).
            $this->user->setting()->update([
                config("user-settings.$request->id") => json_decode($request->value),
            ]);

            return null;
        }

        return null;
    }
}