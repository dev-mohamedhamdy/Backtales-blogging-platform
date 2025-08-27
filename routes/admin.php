<?php

use App\Http\Controllers\Dashboard\Auth\SignInController;
use App\Http\Controllers\Dashboard\Auth\SignOutController;
use App\Http\Controllers\Dashboard\Auth\SignUpController;
use Illuminate\Support\Facades\Route;

// Routes for authenticated admins
Route::group(['middleware' => 'auth:admin'], function () {
    Route::get("/admins", function () {
        return view("Dashboard.Pages.admins"); // Admins list page
    })->name("admins");

    Route::post('signout', [SignOutController::class, "signOut"])->name("signout"); // Logout
});

// Routes for guest admins
Route::group(['middleware' => 'guest:admin'], function () {
    Route::get("/signin", [SignInController::class, 'signInView'])->name("signin"); // Sign-in page
    Route::post("/signin_check", [SignInController::class, 'signInCheck'])->name("signin.check"); // Sign-in action
    
    Route::get("/signup", [SignUpController::class, 'signUpView'])->name('signup'); // Sign-up page
    Route::post("/signup_record", [SignUpController::class, 'signUpRecord'])->name('signup.record'); // Sign-up action
});
