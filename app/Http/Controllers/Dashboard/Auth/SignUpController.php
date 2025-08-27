<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Models\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Auth\SignUpRequest;
use Illuminate\Support\Facades\Auth;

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

        // Log in the new admin immediately after registration
        if ($admin) {
            Auth::guard('admin')->login($admin, $request->boolean('remember_me')); 
        }

        // Redirect to the admin dashboard
        return redirect()->route('admins');
    }
}
