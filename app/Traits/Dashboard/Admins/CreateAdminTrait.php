<?php

namespace App\Traits\Dashboard\Admins;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Admins\AdminProfile;
use App\Models\Dashboard\Admins\AdminSettings;

trait CreateAdminTrait {
    /**
     * Create a new admin with profile and settings.
     *
     * @param object $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createAdmin($request) {
        // Prevent creating another owner if one already exists
        if(has_owner() && $request->role == 2){ 
            return connectify(
                'error',
                'Admin Creation Failed',
                'The admin account could not be created. Please try again.'
            );
        }

        // Create main admin record
        $adminRegister = Admin::create([
            'f_name' => $request->f_name,
            'l_name' => $request->l_name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => config('admins.role.' . $request->role), // Map role index to role name
        ]);

        // Create profile for the admin
        $adminProfile = AdminProfile::create([
            'admin_id' => $adminRegister->id,
            'gender' => config('admins.gender.' . $request->gender), // Map gender index to gender string
        ]);

        // Create default settings for the admin
        $adminSettings = AdminSettings::create([
            'admin_id' => $adminRegister->id,
        ]);

        // Return success or error message
        return $adminRegister && $adminProfile && $adminSettings
            ? connectify('success', 'Admin Created', 'The admin account has been created successfully.')
            : connectify('error', 'Admin Creation Failed', 'The admin account could not be created. Please try again.');
    }
}
