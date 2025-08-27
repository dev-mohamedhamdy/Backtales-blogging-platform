<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Auth\SignInRequest;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller
{
    /**
     * Display the admin sign-in page.
     */
    function signInView() {
        return view("Dashboard.Pages.Auth.signin");
    }

    /**
     * Handle the admin sign-in request.
     *
     * @param SignInRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    function signInCheck(SignInRequest $request){
        Auth::guard('admin')->attempt(
            $request->except('_token','remember_me'),
            $request->boolean('remember_me')
        );

        return redirect()->route('admins');
    }
}
