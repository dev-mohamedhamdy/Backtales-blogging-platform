<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Auth\SignInController;
use App\Http\Controllers\Dashboard\Auth\SignUpController;
use App\Http\Controllers\Dashboard\Auth\ResetPasswordController;

// ================== Routes for Guest Admins ================== //
Route::group(['middleware' => 'guest:admin'], function () {

    // ----- Sign-in ----- //
    Route::get("/signin", [SignInController::class, 'signInView'])->name("signin"); 
    Route::post("/signin_check", [SignInController::class, 'signInCheck'])->middleware('throttle:dashboard-signin')->name("signin.check"); 

    // ----- Sign-up ----- //
    Route::get("/signup", [SignUpController::class, 'signUpView'])->name('signup'); 
    Route::post("/signup_record", [SignUpController::class, 'signUpRecord'])->name('signup.record'); 

    // ----- Password Reset ----- //
    Route::group(['prefix' => "reset/password", 'as' => 'reset.password.'], function() {

        // Step 1: Request reset via email
        Route::get('email', [ResetPasswordController::class, 'emailView'])->name('email');
        Route::post('email', [ResetPasswordController::class, 'emailProcess'])->name('email.process');

        // Step 2: Verify code
        Route::get('verification', [ResetPasswordController::class, 'verificationView'])->name('verification');
        Route::post('verification/check', [ResetPasswordController::class, 'verificationCheck'])->name('verification.check');
        Route::post('verification/resend', [ResetPasswordController::class, 'verificationResend'])->name('verification.resend');

        // Step 3: Reset password
        Route::get('/', [ResetPasswordController::class, 'resetPasswordView'])->name('view');
        Route::post('/', [ResetPasswordController::class, 'resetPassword'])->name('process');
    });
});
