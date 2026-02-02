<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\SignOutController;
use App\Http\Controllers\Web\Pages\HomePageController;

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
});

// ===================== Guest Authentication Routes ===================== //
// Load authentication routes intended for unauthenticated users
// (e.g. sign-in, sign-up).
require __DIR__ . '/web-auth.php';
