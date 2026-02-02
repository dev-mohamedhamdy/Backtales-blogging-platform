<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\SignInController;
use App\Http\Controllers\Web\Auth\SignUpController;
use App\Http\Controllers\Web\Auth\SocialiteAuthController;

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
| Routes in this file are accessible only to unauthenticated (guest) users.
| They handle user registration, sign-in, and social authentication.
*/

Route::group(['middleware' => 'guest:web'], function () {

    // ===================== Sign Up (Registration) ===================== //

    // Display the user registration page.
    Route::get('/signup', [SignUpController::class, 'signupView'])->name('user.signup');

    // Handle the user registration form submission.
    Route::post('/signup_record', [SignUpController::class, 'signUpRecord'])->name('user.signup.record');

    // ============================ Sign In ============================= //

    // Display the user sign-in page.
    Route::get('/signin', [SignInController::class, 'signinView'])->name('user.signin');

    // Handle the user sign-in form submission.
    Route::post('/signin_record', [SignInController::class, 'signinRecord'])->name('user.signin.record');

    // ====================== Social Authentication ==================== //

    // Redirect the user to the selected social provider's authentication page.
    Route::get('auth/{provider}/redirect', [SocialiteAuthController::class, 'redirect'])->name('provider.redirect');

    // Handle the callback from the social authentication provider.
    Route::get('auth/{provider}/callback', [SocialiteAuthController::class, 'register'])->name('provider.register');
});
