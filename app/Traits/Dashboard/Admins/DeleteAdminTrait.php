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
                'title' => 'Permission Denied',
                'message' => 'Only the owner can delete an admin.'
            ]);
        }

        // Check if the admin exists
        if(! $admin){
            return response()->json([
                'type' => 'error',
                'title' => 'Admin Not Found',
                'message' => 'The specified admin does not exist.'
            ]);
        }

        // Prevent deleting the owner account
        if($admin->role == 'owner'){
            return response()->json([
                'type' => 'error',
                'title' => 'Action Blocked',
                'message' => 'You cannot delete the owner account.'
            ]);
        }

        // Delete the admin
        $admin->delete();

        // Return success response
        return response()->json([
            'type' => 'success',
            'title' => 'Admin Deleted',
            'message' => 'The admin account has been deleted successfully.'
        ]);
    }
}
