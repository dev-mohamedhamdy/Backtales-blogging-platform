<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\Auth\SendEmailJob;
use App\Notifications\Web\User\LoginNotification;
use App\Traits\Web\Auth\SocialiteAuthTrait;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteAuthController extends Controller {
    use SocialiteAuthTrait;

    /**
     * Redirect the user to the selected social provider's authentication page.
     *
     * This method initiates the OAuth flow using Laravel Socialite
     * (e.g. Google, Facebook, GitHub).
     */
    public function redirect($provider) {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle the callback from the social provider.
     *
     * This method:
     * - Retrieves the authenticated user information from the provider.
     * - Registers or updates the local user record via SocialiteAuthTrait.
     * - Logs the user into the application.
     */
    public function register($provider) {
        // Retrieve the user's details from the social provider.
        $socialiteRecord = Socialite::driver($provider)->user();

        // Create or update the local user record.
        $user = $this->userRegister($socialiteRecord);

        if($user->status == 'ban'){
            return redirect()->route('user.signin')->withErrors(['user_banned' => __('validation.custom.account.banned')]);
        }

        // Authenticate the user within the application.
        Auth::login($user, true);

        // Create the user profile using the Socialite avatar (if provided).
        // If the profile already exists, it will not be duplicated.
        $user->profile()->firstOrCreate(['user_id' => $user->id], ['avatar' => $socialiteRecord->getAvatar() ?? null]);

        // Ensure default user settings exist.
        // Prevent duplicate entry due to unique constraint on user_id.
        $user->setting()->firstOrCreate(['user_id' => $user->id], []);

        if(Auth::check() && $user->setting->email_login_notification){
            SendEmailJob::dispatch($user, new LoginNotification($user))->delay(now()->addSeconds(10));
        }

        // Redirect the user to the home page after successful authentication.
        return  redirect()->intended(route('home'));
    }
}
