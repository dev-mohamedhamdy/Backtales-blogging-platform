<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Auth\SignInRequest;
use App\Jobs\Auth\SendEmailJob;
use App\Models\Dashboard\Admins\Admin;
use App\Notifications\Dashboard\Admin\LoginNotification;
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
        $logged = Auth::guard('admin')->attempt(
            $request->except('_token','remember_me'),
            $request->boolean('remember_me')
        );

        // Retrieve the admin by the email provided in the request
        $admin = Admin::where('email', $request->email)->first();

        // Check if the admin has enabled login alert notifications
        if ($logged && $admin->setting->login_alert) {
            // Dispatch a queued email job to send a login notification
            // The email will be sent after a 10-second delay
            SendEmailJob::dispatch($admin, new LoginNotification($admin))->delay(now()->addSeconds(10));
        }
        // Redirect the admin based on their role
        return $admin->role == 'owner'? redirect()->route('dashboard') : ($admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list') );
    }
}
