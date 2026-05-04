<?php

namespace App\Http\Controllers\Web\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Users\UserSettingsRequest;
use App\Models\Web\Pages\EmailSubscriber;
use App\Models\Web\Users\User;
use App\Traits\Web\Users\UserProfileTrait;
use Illuminate\Http\Request;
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
     * - profile           : Update basic profile information
     * - personal_info     : Update extended personal details
     * - social_links      : Update social media links
     * - update_password   : Update account password
     * - change_email      : Update email and reset verification state
     * - privacy_settings  : Update boolean flags in user settings
     *
     * Notes:
     * - Most operations are delegated to UserProfileTrait methods.
     * - Privacy settings are handled internally via a config-driven mapping.
     * - Returns a JSON response for invalid or unsupported types.
     *
     * @param  \App\Http\Requests\Web\Users\UserSettingsRequest  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed|null
     */
    public function SettingUpdate(UserSettingsRequest $request){
        // Get authenticated user instance
        $user = $this->user;

        // Route request to the appropriate handler based on type
        return match ($request->type) {
            'profile'           => $this->updateProfile($request, $user),
            'personal_info'     => $this->updatePersonalInfo($request, $user),
            'social_links'      => $this->updateSocialLinks($request, $user),
            'update_password'   => $this->updatePassword($request, $user),
            'change_email'      => $this->updateEmail($request, $user),
            'privacy_settings'  => $this->handlePrivacyUpdate($request),
            default             => response()->json(null, 400),
        };
    }

    /**
     * Handle updates to user privacy settings.
     *
     * Workflow:
     * - Resolve the corresponding database column via config mapping.
     * - Validate that the config key exists.
     * - Persist the boolean value into the user's settings relation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|null
     */
    protected function handlePrivacyUpdate(Request $request){

        // Resolve setting key from configuration (prevents direct column manipulation)
        $configKey = config("user-settings.{$request->id}");

        // Validate config key existence
        if (!$configKey) {
            return response()->json(null, 422);
        }

        // Update user settings (value expected as JSON-encoded boolean)
        $this->user->setting()->update([
            $configKey => json_decode($request->value),
        ]);
    }
}