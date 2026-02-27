<?php

namespace App\Traits\Web\Auth;

use App\Models\Web\Users\User;

trait SocialiteAuthTrait
{
    /**
     * Register or retrieve a user using social authentication data.
     *
     * This method handles social login scenarios by:
     * - Checking if a user already exists using the provider email.
     * - Falling back to the provider's unique social ID when no email is available.
     * - Creating or updating the user record accordingly.
     *
     * @param  mixed  $socialiteRecord  The user data returned by the social provider.
     * @return \App\Models\Dashboard\Users\User
     */
    public function userRegister($socialiteRecord)
    {
        // Initialize a base query for the User model.
        $query = User::query();

        // If the provider supplies an email and it already exists,
        // retrieve the existing user to avoid duplicate accounts.
        if (
            $socialiteRecord->getId() &&
            $query->where('social_id', $socialiteRecord->getId())->exists()
        ) {
            $user = $query->where('social_id', $socialiteRecord->getId())->first();
        } else {
            // Split the full name into first and last names (when available).
            $fullName = explode(' ', $socialiteRecord->getName());

            // Create or update the user using the social provider's unique ID.
            // This ensures idempotent behavior for repeated social logins.
            $user = $query->updateOrCreate(
                [
                    'social_id' => $socialiteRecord->getId(),
                ],
                [
                    'f_name' => $fullName[0],
                    'l_name' => $fullName[1] ?? null,
                    'email'  => $socialiteRecord->getEmail() ?? null,
                    'email_verified_at' => now()
                ]
            );
        }

        // Return the resolved user instance.
        return $user;
    }
}