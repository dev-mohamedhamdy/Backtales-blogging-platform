<?php

namespace App\Traits\Dashboard\Admins;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use App\Models\Dashboard\Admins\Admin;

trait UpdateAdminTrait {
    /**
     * Display the update admin page.
     *
     * Prevent non-owners from editing the owner account.
     *
     * @param Admin $admin
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function viewUpdate($admin) {
        if ($admin->role == 'owner' && Auth::guard('admin')->user()->role != 'owner') {
            connectify('error', 'Access Denied', 'You are not authorized to edit this admin.');
            return redirect()->back();
        }

        return view('Dashboard.Pages.Admins.update-admin', compact('admin'));
    }

    /**
     * Process updates for sensitive data such as email or role.
     *
     * Only the system owner can update sensitive admin data.
     * Redirects to owner verification page.
     *
     * @param Admin $admin
     * @param object $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processSinstivData($admin, $request){
        // Only owner can update sensitive data
        if (Auth::guard('admin')->user()->role != "owner") {
            connectify('error', 'Permission Denied', 'Sensitive admin data can only be updated by the system owner.');
            return redirect()->back();
        }

        // Owner cannot change their own role
        if ($admin->role == "owner" && $request->role != 2) {
            connectify('error', 'Action Blocked', 'Owners cannot modify their own role. You may assign ownership to another admin instead.');
            return redirect()->back();
        }

        // Passed all restrictions → redirect to owner verification with encrypted request data
        return redirect()->route('admin.verify-owner', [
            'oldRequest' => Crypt::encrypt(json_encode($request->all())),
            'id' => $admin->id
        ]);
    }

    /**
     * Update personal data (name, gender, show_in_team).
     *
     * @param object $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePersonalData($request , $id){
        $adminUpdated = Admin::find($id)?->update([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
        ]) &&
        Admin::find($id)?->profile()?->update([
            'gender' => config('admins.gender.' . $request->gender),
            'show_in_team' => $request->boolean('show_in_team'),
        ]);

        return $adminUpdated
            ? connectify('success', 'Admin Updated', 'The admin account has been updated successfully.')
            : connectify('error', 'Update Failed', 'The admin account could not be updated. Please try again.');
    } 

    /**
     * Update sensitive admin data after owner verification.
     *
     * Handles email, role, and personal data changes securely.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function updateSensitiveData($request){
        // Decrypt and get the original request data
        $oldRequest = json_decode(Crypt::decrypt($request->oldReqeust));
        $admin = Admin::find($request->id);
        $owner = Auth::guard('admin')->user();

        // If the original role was owner, downgrade the current owner
        if($oldRequest->role == 2){
            Admin::find($owner->id)->update(['role'=>'admin']);
        }
        
        // Verify owner's password before applying changes
        if (Hash::check($request->password, $owner->password)) {
            $adminUpdated = $admin?->update([
                'f_name' => $oldRequest->f_name,
                'l_name' => $oldRequest->l_name,
                'email' => $oldRequest->email,
                'role' => config('admins.role.' . $oldRequest->role),
                'email_verified_at' => $oldRequest->email != $admin->email ? null : $admin->email_verified_at,
            ]) &&
            $admin?->profile()?->update([
                'gender' => config('admins.gender.' . $oldRequest?->gender),
                'show_in_team' => property_exists($oldRequest, 'show_in_team'),
            ]);
    
            return $adminUpdated
                ? connectify('success', 'Admin Updated', 'The admin account has been updated successfully.')
                : connectify('error', 'Update Failed', 'The admin account could not be updated. Please try again.');
        }
    } 
}
