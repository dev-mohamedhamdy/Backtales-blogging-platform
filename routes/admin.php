<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Auth\SignInController;
use App\Http\Controllers\Dashboard\Auth\SignUpController;
use App\Http\Controllers\Dashboard\Auth\SignOutController;
use App\Http\Controllers\Dashboard\Auth\ResetPasswordController;
use App\Http\Controllers\Dashboard\Auth\EmailVerificationController;

// Routes for authenticated admins
Route::group(['middleware' => 'auth:admin'], function () {
    // Routes accessible only after email verification
    route::group(['middleware' => 'verified'], function(){
        // Admins list page
        Route::get("/admins", function () {
            return view("Dashboard.Pages.admins"); 
        })->name("admins");
    });

    // Email verification notice
    Route::get('admin/email/verification', [EmailVerificationController::class, 'emailVerificationView'])
        ->middleware('email.not.verified:admin')
        ->name('admin.verification.notice');

    // Resend verification code
    Route::post('admin/email/verification/resend', [EmailVerificationController::class, 'emailVerificationResend'])
        ->name('admin.resend.verification.notice');

    // Check verification code
    Route::post('admin/email/verification/check', [EmailVerificationController::class, 'emailVerificationCheck'])
        ->name('admin.check.verification.notice');

    // Logout
    Route::post('signout', [SignOutController::class, "signOut"])->name("signout"); 
});

// Routes for guest admins
Route::group(['middleware' => 'guest:admin'], function () {
    // Sign-in page
    Route::get("/signin", [SignInController::class, 'signInView'])->name("signin"); 
    // Sign-in process
    Route::post("/signin_check", [SignInController::class, 'signInCheck'])->name("signin.check"); 
    
    // Sign-up page
    Route::get("/signup", [SignUpController::class, 'signUpView'])->name('signup'); 
    // Sign-up process
    Route::post("/signup_record", [SignUpController::class, 'signUpRecord'])->name('signup.record'); 


    // Password reset routes
    Route::group(['prefix'=>"reset/password/", 'as' => 'reset.password'],function(){
        // Email input for reset
        Route::get('email',[ResetPasswordController::class, 'emailView'])->name('.email');
        Route::post('email',[ResetPasswordController::class, 'emailProcess'])->name('.email.process');
    
        // Verification code form
        Route::get('verification',[ResetPasswordController::class, 'verificationView'])->name('.verification');
        // Verification code check
        Route::post('verification/check',[ResetPasswordController::class, 'verificationCheck'])->name('.verification.check');
        // Resend verification code
        Route::post('verification/resend',[ResetPasswordController::class, 'verificationResend'])->name('.resend.verification');
    
        // Reset password form
        Route::get('/',[ResetPasswordController::class, 'resetPasswordView'])->name('.view');
        // Reset password action
        Route::post('/',[ResetPasswordController::class, 'resetPassword']);
    });

});
