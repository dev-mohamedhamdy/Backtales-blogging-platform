<?php

namespace App\Traits\Web\Users;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Provides user profile and account settings update operations.
 *
 * This trait encapsulates the core business logic for updating:
 * - Profile information (name, avatar, personal info, gender)
 * - Personal details (address/state)
 * - Social links
 * - Password (with support for social accounts / null password scenario)
 * - Email (with password confirmation and email re-verification)
 *
 * Expected context:
 * - The consuming class must expose the authenticated user via $this->user.
 * - Requests should be validated using a dedicated FormRequest.
 * - Responses are JSON to support AJAX-based forms.
 */
trait UserProfileTrait {
    /**
     * Update user profile including avatar, name, personal info, and gender.
     *
     * Workflow:
     * - Keeps the current avatar by default
     * - If a new avatar is uploaded:
     *   - deletes the existing avatar file (if present)
     *   - stores the new avatar under the public disk
     * - Updates:
     *   - users table (first/last name)
     *   - profile relation (avatar, personal info, gender)
     *
     * Notes:
     * - Avatar removal is controlled via has_delete_avatar (JSON boolean string).
     * - Gender is mapped from a numeric input (1 => male, otherwise female).
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile($request){
        // Preserve current avatar as a default
        $imageName = $this->user->profile->avatar;

        // Handle avatar upload (replace existing image)
        if ($request->hasFile('avatar')) {
            $oldPath = 'Web/assets/images/avatar/' . $this->user->profile->avatar;

            // Delete old avatar file if it exists
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Store the new avatar with a unique filename
            $imageName = time() . rand(1000, 9999) . '.' . $request->avatar->extension();
            $request->avatar->storeAs('Web/assets/images/avatar', $imageName);
        }

        // Update main user info and related profile info in a single operation
        $updateUserInfo = $this->user->update([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
        ]) && $this->user->profile()->update([
            'avatar'        => json_decode($request->has_delete_avatar) ? null : $imageName,
            'personal_info' => $request->personal_info,
            'gender'        => $request->gender == 1 ? 'male' : 'female',
        ]);

        return $updateUserInfo
            ? response()->json([
                'type'    => 'success',
                'title'   => 'Profile Updated Successfully',
                'message' => 'Your profile information has been updated successfully.',
            ], 200)
            : response()->json([
                'type'    => 'error',
                'title'   => 'Profile Update Failed',
                'message' => 'An error occurred while updating your profile. Please try again.',
            ], 200);
    }

    /**
     * Update the user's personal information (address and state).
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePresonalInfo($request){
        $updateAdminPersonalInfo = $this->user->profile()->update([
            'address' => $request->address,
            'state'   => $request->state,
        ]);

        return $updateAdminPersonalInfo
            ? response()->json([
                'type'    => 'success',
                'title'   => 'Personal Information Updated',
                'message' => 'Your personal information has been updated successfully.',
            ])
            : response()->json([
                'type'    => 'error',
                'title'   => 'Update Failed',
                'message' => 'Something went wrong while updating your personal information.',
            ]);
    }

    /**
     * Update the user's social media profile links.
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSocialLinks($request){
        $updateAdminSocialLinks = $this->user->profile()->update([
            'facebook_url' => $request->facebook_url,
            'linkedin_url' => $request->linkedin_url,
            'twitter_url'  => $request->twitter_url,
        ]);

        return $updateAdminSocialLinks
            ? response()->json([
                'type'    => 'success',
                'title'   => 'Social Links Updated',
                'message' => 'Your social media links have been updated successfully.',
            ])
            : response()->json([
                'type'    => 'error',
                'title'   => 'Update Failed',
                'message' => 'Unable to update your social media links. Please try again.',
            ]);
    }

    /**
     * Update the user's password.
     *
     * Supported flows:
     * - Social account with no local password yet:
     *   - password_is_null = true AND social_id is not null
     *   - sets a new password without requiring current_password
     * - Standard password update:
     *   - requires current_password to match the stored hash
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePassword($request){
        // Allow social users (no existing password) to set a password directly
        if ($request->boolean('password_is_null') && $this->user->social_id != null) {
            $this->user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => 'Password Updated',
                'message' => 'Your password has been updated successfully.',
            ]);
        }

        // Verify current password before updating
        if (Hash::check($request->current_password, $this->user->password)) {
            $this->user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => 'Password Updated',
                'message' => 'Your password has been updated successfully.',
            ]);
        }

        // Current password is incorrect
        return response()->json([
            'type'    => 'error',
            'title'   => 'Password Update Failed',
            'message' => 'The current password you entered is incorrect.',
        ]);
    }

    /**
     * Update the user's email address after verifying the provided password.
     *
     * Side effects:
     * - Resets email_verified_at to force re-verification of the new email
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateEmail($request){
        if (Hash::check($request->your_password, $this->user->password)) {
            $this->user->update([
                'email'             => $request->new_email,
                'email_verified_at' => null,
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => 'Email Updated',
                'message' => 'Your email address has been updated successfully. Please verify your new email address.',
            ]);
        }

        return response()->json([
            'type'    => 'error',
            'title'   => 'Email Update Failed',
            'message' => 'The password you entered is incorrect.',
        ]);
    }
}