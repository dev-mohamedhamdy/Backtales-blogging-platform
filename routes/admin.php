<?php

use App\Http\Controllers\Dashboard\Admins\AdminAccessController;
use App\Http\Controllers\Dashboard\Admins\AdminController;
use App\Http\Controllers\Dashboard\Admins\AdminProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Auth\SignOutController;
use App\Http\Controllers\Dashboard\Auth\EmailVerificationController;

// ===================== Routes for Authenticated Admins ===================== //
Route::group(['middleware' => 'auth:admin'], function () {
    // Routes requiring email verification
    Route::group(['middleware' => 'verified'], function(){
        // Admin-related routes
        Route::group(['prefix'=>'admin', 'as'=>'admin.'], function(){
            // Routes protected by custom admin management and status middleware
            Route::middleware(['admin.management:access', 'admin.status:access'])->group(function(){

                // Admin management routes (CRUD, requests, verification)
                Route::controller(AdminController::class)->group(function(){
                    Route::get("/list", 'index')->name("list"); // List all admins
                    Route::get("/requests/list", 'requests')->name("requests")->middleware('owner.access.request'); // Admin requests
                    Route::put("/requests/management", 'requestsManagement')->name("requests-management")->middleware('owner.access.request'); // Accept/Reject requests
                    Route::get("/add", 'add')->name("add"); // Add admin form
                    Route::post("/register", 'register')->name("register"); // Register admin
                    Route::get("/edit/{admin}", 'edit')->name("edit"); // Edit admin form
                    Route::put("/update/{admin}", 'update')->name("update"); // Update admin
                    Route::get("/verify/owner", 'verifyOwner')->name("verify-owner"); // Verify owner
                    Route::put("/update-sensitive", 'updateSensitive')->name("update-sensitive"); // Update sensitive data
                    Route::delete("/destroy", 'destroy')->name("destroy"); // Delete admin
                    Route::get('/details/{admin}', 'details')->name('details'); // Admin details
                    Route::put("/update-status", 'updateStatus')->name("update-status"); // Update admin status
                });

                // Admin profile routes
                Route::controller(AdminProfileController::class)->group(function(){
                    Route::get("/profile", "index")->name("profile"); // Admin profile page
                    Route::get("/profile/settings", "profileSettings")->name("profile.settings"); // Profile settings page
                    Route::post("/profile/settings/update", "profileSettingsUpdate")->name("profile.settings.update"); // Update profile settings
                });

            });

            // Access-restricted pages for suspended/block statuses
            Route::get('/suspended', [AdminAccessController::class, 'suspended'])
                ->name('suspended')
                ->middleware('admin.status:block');

            Route::get('/request/loading', [AdminAccessController::class, 'loadingRequest'])
                ->name('loading-request')
                ->middleware('admin.management:block');
        });
    });

    // ===================== Email Verification Routes ===================== //
    Route::controller(EmailVerificationController::class)->group(function(){
        // Show email verification notice if not verified
        Route::get('admin/email/verification', 'emailVerificationView')
            ->middleware('email.not.verified:admin')
            ->name('admin.verification.notice');

        // Resend verification code
        Route::post('admin/email/verification/resend', 'emailVerificationResend')
            ->name('admin.resend.verification.notice');

        // Check verification code
        Route::post('admin/email/verification/check', 'emailVerificationCheck')
            ->name('admin.check.verification.notice');
    });

    // Logout route
    Route::post('signout', [SignOutController::class, "signOut"])->name("signout"); 
});

// ===================== Routes for Guest Admins ===================== //
require __DIR__ . '/admin-auth.php';
