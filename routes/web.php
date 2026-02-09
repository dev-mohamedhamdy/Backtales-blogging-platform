<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\SignOutController;
use App\Http\Controllers\Web\Pages\HomePageController;
use App\Http\Controllers\Web\Auth\EmailVerificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Define all public and authenticated web routes for the application.
*/

// Home page route.
Route::get('/home', [HomePageController::class, 'index'])->name('home');

// Routes accessible only to authenticated web users.
Route::group(['middleware' => 'auth:web'], function () {

    // Handle user sign-out requests.
    // Uses POST to comply with security best practices.
    Route::post('signout', [SignOutController::class, 'signOut'])->name('user.signout');

    // ===================== Email Verification Routes ===================== //

    Route::controller(EmailVerificationController::class)->group(function(){
        // Show email verification notice if not verified
        Route::get('user/email/verification', 'emailVerificationView')
            ->middleware('email.not.verified:web')
            ->name('user.verification.notice');

        // Resend verification code
        Route::post('user/email/verification/resend', 'emailVerificationResend')
            ->name('user.resend.verification.notice');

        // Check verification code
        Route::post('user/email/verification/check', 'emailVerificationCheck')
            ->name('user.check.verification.notice');
    });
});

// ===================== Guest Authentication Routes ===================== //
// Load authentication routes for unauthenticated users
// (e.g. sign in, sign up, password reset).
require __DIR__ . '/web-auth.php';
