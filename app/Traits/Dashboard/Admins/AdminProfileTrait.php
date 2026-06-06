<?php

namespace App\Traits\Dashboard\Admins;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

trait AdminProfileTrait {

    /**
     * Build the dataset for an author's posts listing.
     */
    public function indexRecords($admin) : array {
        return [
            'admin' => $admin->load('profile:id,avatar,gender,admin_id'),
            'posts' => $admin->posts()
                ->select('id', 'title', 'description', 'post_slug', 'image', 'category_id', 'created_at')
                ->with('category:id,name,slug')
                ->latest()
                ->paginate(9)
                ->onEachSide(0),
        ];
        
    }
    
    /**
     * Update admin profile including avatar, name, personal info, and gender.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile($request, $admin) {
        // Set current avatar
        $imageName = $admin->profile->avatar; 

        // Handle avatar upload
        if($request->hasFile('image')){
            $oldPath = 'dashboard/assets/images/avatar/'.$admin->profile->avatar;
            
            // Delete old avatar if exists
            if(Storage::disk('public')->exists($oldPath)){
                Storage::disk('public')->delete($oldPath);
            }

            // Store new avatar
            $imageName = time().rand(1000,9999).'.'.$request->image->extension();
            $request->image->storeAs('dashboard/assets/images/avatar', $imageName);
        }

        // Delete the admin avatar image if avatar removal was requested.
        if(json_decode($request->has_delete_image) && $imageName){
            $imagePath = 'dashboard/assets/images/avatar/'.$imageName;
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
        }

        // Update admin main info and profile info
        $updateAdminProfile = $admin->update([
            "f_name" => $request->f_name,
            "l_name" => $request->l_name
        ]) && $admin->profile()->update([
            'avatar' => json_decode($request->has_delete_image) ? null : $imageName,
            'personal_info' => $request->personal_info,
            'gender' => $request->gender == 1 ? "male":"female"
        ]);
        
        // Return JSON response
        return $updateAdminProfile
            ? response()->json([
                'type' => 'success',
                'title' => __('dashboard/popup-messages.admin-profile.updated_title'),
                'message' => __('dashboard/popup-messages.admin-profile.updated_message')
            ])
            : response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.admin-profile.update_failed_title'),
                'message' => __('dashboard/popup-messages.admin-profile.update_failed_message')
            ]);
    }

    /**
     * Update personal information like address and state.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePresonalInfo($request, $admin) {
        $updateAdminPersonalInfo = $admin->profile()->update([
            'address' => $request->address,
            'state' => $request->state
        ]);

        return $updateAdminPersonalInfo
            ? response()->json([
                'type' => 'success',
                'title' => __('dashboard/popup-messages.admin-profile.info_updated_title'),
                'message' => __('dashboard/popup-messages.admin-profile.info_updated_message')
            ])
            : response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.admin-profile.update_failed_title'),
                'message' => __('dashboard/popup-messages.admin-profile.info_update_failed_message')
            ]);
    }

    /**
     * Update social media links for the admin.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSocialLinks($request, $admin){
        $updateAdminSocialLinks = $admin->profile()->update([
            'facebook_url' => $request->facebook_url,
            'linkedin_url' => $request->linkedin_url,
            'twitter_url' => $request->twitter_url
        ]);

        return $updateAdminSocialLinks
            ? response()->json([
                'type' => 'success',
                'title' => __('dashboard/popup-messages.admin-profile.social_updated_title'),
                'message' => __('dashboard/popup-messages.admin-profile.social_updated_message')
            ])
            : response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.admin-profile.update_failed_title'),
                'message' => __('dashboard/popup-messages.admin-profile.social_update_failed_message')
            ]);
    }

    /**
     * Update the admin's password after verifying the current password.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePassword($request, $admin) {
        // Verify current password
        if (Hash::check($request->current_password, $admin->password)) {

            // Update password
            $admin->update([
                'password' => Hash::make($request->password)
            ]);

            return response()->json([
                'type'    => 'success',
                'title'   => __('dashboard/popup-messages.admin-profile.password_updated_title'),
                'message' => __('dashboard/popup-messages.admin-profile.password_updated_message')
            ]);
        }

        // Return error if verification fails
        return response()->json([
            'type'    => 'error',
            'title'   => __('dashboard/popup-messages.admin-profile.operation_failed_title'),
            'message' => __('dashboard/popup-messages.admin-profile.operation_failed_message')
        ]);
    }
}
