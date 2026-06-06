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
 * - The consuming class must expose the authenticated user via $user.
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
    public function updateProfile($request, $user){
        // Preserve current avatar as a default
        $imageName = $user->profile->avatar;

        // Handle avatar upload (replace existing image)
        if ($request->hasFile('avatar')) {
            $oldPath = 'Web/assets/images/avatar/' . $user->profile->avatar;

            // Delete old avatar file if it exists
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Store the new avatar with a unique filename
            $imageName = time() . rand(1000, 9999) . '.' . $request->avatar->extension();
            $request->avatar->storeAs('Web/assets/images/avatar', $imageName);
        }

        // Delete the existing avatar image if the user requested avatar removal.
        if(json_decode($request->has_delete_avatar) && $imageName){
            $imagePath = 'Web/assets/images/avatar/'.$imageName;
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        }

        // Update main user info and related profile info in a single operation
        $updateUserInfo = $user->update([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
        ]) && $user->profile()->update([
            'avatar'        => json_decode($request->has_delete_avatar) ? null : $imageName,
            'personal_info' => $request->personal_info,
            'gender'        => $request->gender == 1 ? 'male' : 'female',
        ]);

        return $updateUserInfo
            ? response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.profile_updated_title'),
                'message' => __('web/pages.user-settings.profile_updated_msg'),
            ], 200)
            : response()->json([
                'type'    => 'error',
                'title'   => __('web/pages.user-settings.profile_update_failed_title'),
                'message' => __('web/pages.user-settings.profile_update_failed_msg'),
            ], 200);
    }

    /**
     * Update the user's personal information (address and state).
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePersonalInfo($request, $user){
        $updateAdminPersonalInfo = $user->profile()->update([
            'address' => $request->address,
            'state'   => $request->state,
        ]);

        return $updateAdminPersonalInfo
            ? response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.personal_info_updated_title'),
                'message' => __('web/pages.user-settings.personal_info_updated_msg'),
            ])
            : response()->json([
                'type'    => 'error',
                'title'   => __('web/pages.user-settings.update_failed_title'),
                'message' => __('web/pages.user-settings.personal_info_failed_msg'),
            ]);
    }

    /**
     * Update the user's social media profile links.
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSocialLinks($request, $user){
        $updateAdminSocialLinks = $user->profile()->update([
            'facebook_url' => $request->facebook_url,
            'linkedin_url' => $request->linkedin_url,
            'twitter_url'  => $request->twitter_url,
        ]);

        return $updateAdminSocialLinks
            ? response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.social_links_updated_title'),
                'message' => __('web/pages.user-settings.social_links_updated_msg'),
            ])
            : response()->json([
                'type'    => 'error',
                'title'   => __('web/pages.user-settings.update_failed_title'),
                'message' => __('web/pages.user-settings.social_links_failed_msg'),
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
    public function updatePassword($request, $user){
        // Allow social users (no existing password) to set a password directly
        if ($request->boolean('password_is_null') && $user->social_id != null) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.password_updated_title'),
                'message' => __('web/pages.user-settings.password_updated_msg'),
            ]);
        }

        // Verify current password before updating
        if (Hash::check($request->current_password, $user->password)) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.password_updated_title'),
                'message' => __('web/pages.user-settings.password_updated_msg'),
            ]);
        }

        // Current password is incorrect
        return response()->json([
            'type'    => 'error',
            'title'   => __('web/pages.user-settings.password_update_failed_title'),
            'message' => __('web/pages.user-settings.password_incorrect_msg'),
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
    public function updateEmail($request, $user){
        if (Hash::check($request->your_password, $user->password)) {
            $user->update([
                'email'             => $request->new_email,
                'email_verified_at' => null,
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => __('web/pages.user-settings.email_updated_title'),
                'message' => __('web/pages.user-settings.email_updated_msg'),
            ]);
        }

        return response()->json([
            'type'    => 'error',
            'title'   => __('web/pages.user-settings.email_update_failed_title'),
            'message' => __('web/pages.user-settings.password_incorrect_msg'),
        ]);
    }
}