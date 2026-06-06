<?php

namespace App\Traits\Web\Auth;

use App\Models\Web\Users\User;

trait SocialiteAuthTrait
{
    /**
     * Register a new user or retrieve an existing one using social authentication data.
     *
     * This method ensures a seamless login flow by:
     * 1- Checking if the user has logged in with this social account before (via social_id).
     * 2- Linking the social account to an existing email profile if found, preventing duplicate accounts.
     * 3- Intelligently splitting compound full names into first and last names.
     * 4- Creating a secure, idempotent user record if no match exists.
     *
     * @param  mixed  $socialiteRecord  The payload returned by the Socialite driver.
     * @return \App\Models\Web\Users\User
     */
    public function userRegister($socialiteRecord)
    {
        $email = $socialiteRecord->getEmail();
        $socialId = $socialiteRecord->getId();

        // Primary Check: Lookup by unique Social ID for fastest execution
        if ($socialId) {
            $user = User::where('social_id', $socialId)->first();
            if ($user) {
                return $user;
            }
        }

        // Secondary Check: Lookup by Email to link existing native accounts
        if ($email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                // Link the social identity to this existing profile for future logins
                $user->update(['social_id' => $socialId]);
                return $user;
            }
        }

        // The limit (2) ensures that everything after the first space stays together in the second element
        $nameParts = explode(' ', trim($socialiteRecord->getName()), 2);

        $f_name = $nameParts[0]; // Captures the very first word (e.g., "Mohamed")
        $l_name = $nameParts[1] ?? null; // Captures everything else remaining (e.g., "Hamdy mohamed")

        // Persistence: Provision a new user safely without query state mutations
        return User::updateOrCreate(
            [
                'social_id' => $socialId,
            ],
            [
                'f_name'            => $f_name,
                'l_name'            => $l_name ?? null,
                'email'             => $email ?? null,
                'email_verified_at' => now(),
            ]
        );
    }
}