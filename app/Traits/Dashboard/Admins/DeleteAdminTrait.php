<?php

namespace App\Traits\Dashboard\Admins;

use Illuminate\Support\Facades\Auth;
use App\Models\Dashboard\Admins\Admin;

trait DeleteAdminTrait {
    /**
     * Delete an admin account.
     *
     * Only the owner can delete admins, and the owner account itself cannot be deleted.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function AdminDestroy($request) {
        $admin = Admin::find($request->id);

        // Ensure the authenticated admin is the owner
        if(Auth::guard('admin')->user()->role != 'owner'){
            return response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.delete-admin.permission_denied_title'),
                'message' => __('dashboard/popup-messages.delete-admin.permission_denied_message')
            ]);
        }

        // Check if the admin exists
        if(! $admin){
            return response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.delete-admin.not_found_title'),
                'message' => __('dashboard/popup-messages.delete-admin.not_found_message')
            ]);
        }

        // Prevent deleting the owner account
        if($admin->role == 'owner'){
            return response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.delete-admin.action_blocked_title'),
                'message' => __('dashboard/popup-messages.delete-admin.action_blocked_message')
            ]);
        }

        // Delete the admin
        $admin->delete();

        // Return success response
        return response()->json([
            'type' => 'success',
            'title' => __('dashboard/popup-messages.delete-admin.deleted_title'),
            'message' => __('dashboard/popup-messages.delete-admin.deleted_message')
        ]);
    }
}
