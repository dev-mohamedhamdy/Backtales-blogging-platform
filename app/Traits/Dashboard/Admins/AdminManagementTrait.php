<?php

namespace App\Traits\Dashboard\Admins;

use Illuminate\Support\Facades\Auth;
use App\Models\Dashboard\Admins\Admin;

trait AdminManagementTrait {
    /**
     * Manage the status of an admin (active/suspended).
     *
     * Only the owner can update the status.
     * 
     * @param object $request
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function manageStatus($request){
        // Check if the authenticated admin is the owner
        if (Auth::guard('admin')->user()->role != 'owner') {
            return response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.admin-management.permission_denied_title'),
                'message' => __('dashboard/popup-messages.admin-management.permission_denied_message')
            ]);
        }

        // Update the admin status based on the request
        Admin::find($request->id)->update([
            'status'=> json_decode($request->status) ? 'active' : 'suspended'
        ]);
    }

    /**
     * Manage pending admin requests.
     *
     * Approve the request and set role to 'writer', or reject and delete the admin.
     * Returns JSON response indicating the result.
     * 
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function manageRequests($request) {
        $admin = Admin::find($request->id);

        // Check if the admin exists
        if (! $admin) {
            return response()->json([
                'type' => 'error',
                'title' => __('dashboard/popup-messages.admin-management.not_found_title'),
                'message' => __('dashboard/popup-messages.admin-management.not_found_message'),
            ]);
        }

        // Approve request
        if (json_decode($request->hasAccepted)) {
            $admin->update(['role' => 'writer']);
            return response()->json([
                'type' => 'success',
                'title' => __('dashboard/popup-messages.admin-management.request_approved_title'),
                'message' => __('dashboard/popup-messages.admin-management.request_approved_message'),
                'hasAdminRequest' => Admin::where('role','request')->exists()
            ]);
        }

        // Reject request and delete the admin
        $admin->delete();
        return response()->json([
            'type' => 'success',
            'title' => __('dashboard/popup-messages.admin-management.admin_deleted_title'),
            'message' => __('dashboard/popup-messages.admin-management.admin_deleted_message'),
            'hasAdminRequest' => Admin::where('role','request')->exists()
        ]);
    }
}
