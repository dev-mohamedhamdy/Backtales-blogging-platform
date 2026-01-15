<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Admins\AdminProfile;
use App\Models\Dashboard\Admins\AdminSettings;
use App\Http\Requests\Dashboard\Auth\SignUpRequest;

class SignUpController extends Controller
{
    /**
     * Display the admin sign-up page.
     *
     * @return \Illuminate\View\View
     */
    function signUpView(){
        return view('Dashboard.Pages.Auth.signup');
    }

    /**
     * Handle the admin sign-up request and store the new account.
     *
     * @param SignUpRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    function signUpRecord(SignUpRequest $request){
        // Create a new admin account
        $admin = Admin::create(
            $request->except(['_token','password_confirmation','remember_me'])
        );

        // If there is no owner yet, assign this new admin as the owner
        if (!has_owner()) {
            $admin->update(['role' => 'owner', 'status' => 'active']);
        }

        // Check if the admin was successfully created
        if ($admin) {
            // Create a profile record linked to the newly registered admin
            AdminProfile::create(["admin_id" => $admin->id]);

            // Create a settings record linked to the newly registered admin
            AdminSettings::create(["admin_id" => $admin->id]);

            // Automatically log in the newly registered admin
            // 'remember_me' allows persistent login if the checkbox is checked
            Auth::guard('admin')->login($admin, $request->boolean('remember_me'));
        }

        // Redirect the admin based on their role
        return $admin->role == 'owner'? redirect()->route('dashboard') : ($admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list') );
    }
}
