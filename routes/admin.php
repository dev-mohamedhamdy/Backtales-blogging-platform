<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Posts\PostController;
use App\Http\Controllers\Dashboard\Main\SearchController;
use App\Http\Controllers\Dashboard\Users\UsersController;
use App\Http\Controllers\Dashboard\Admins\AdminController;
use App\Http\Controllers\Dashboard\Auth\SignOutController;
use App\Http\Controllers\Dashboard\Main\DashboardController;
use App\Http\Controllers\Dashboard\Admins\AdminAccessController;
use App\Http\Controllers\Dashboard\Admins\AdminProfileController;
use App\Http\Controllers\Dashboard\Settings\WebSettingController;
use App\Http\Controllers\Dashboard\Settings\HomeSettingController;
use App\Http\Controllers\Dashboard\Categories\CategoriesController;
use App\Http\Controllers\Dashboard\Settings\AboutSettingController;
use App\Http\Controllers\Dashboard\Auth\EmailVerificationController;
use App\Http\Controllers\Dashboard\Main\ContactInboxController;
use App\Http\Controllers\Dashboard\Main\ReportsController;
use App\Http\Controllers\Dashboard\Settings\ContactSettingController;

// ===================== Routes for Authenticated Admins ===================== //
Route::group(['middleware' => 'auth:admin'], function () {
    // Routes requiring email verification
    Route::group(['middleware' => 'verified'], function(){
        // Routes protected by custom admin management and status middleware
        Route::middleware(['admin.management:access', 'admin.status:access'])->group(function(){
            // Admin-related routes
            Route::group(['prefix'=>'admin', 'as'=>'admin.'], function(){

                // Admin management routes (CRUD, requests, verification)
                Route::controller(AdminController::class)->group(function(){
                    Route::get("/list", 'index')->name("list"); // List all admins
                    Route::get("/requests/list", 'requests')->name("requests"); // Admin requests
                    Route::put("/requests/management", 'requestsManagement')->name("requests-management"); // Accept/Reject requests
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

            // Category routes
            Route::controller(CategoriesController::class)->group(function(){
                // Display the list of categories
                Route::get('/categories', 'index')->name('categories');

                // Show the form to add a new category
                Route::get('/category/add', 'add')->name('category.add');

                // Handle the creation of a new category
                Route::post('/category/create', 'create')->name('category.create');

                // Show the form to edit an existing category (route model binding by 'name')
                Route::get('/category/edit/{category}', 'edit')->name('category.edit');

                // Handle updating an existing category
                Route::put('category/update/{category}', 'update')->name('category.update');

                // Handle deleting a category
                Route::delete("category/destroy", 'destroy')->name("category.destroy");

                Route::get('category/{category}', 'category')->name('category.single');
            });

            // Posts routes
            Route::controller(PostController::class)->group(function (){

                // Route to display a list of all posts
                Route::get('/posts', 'index')->name('post.list');

                // Group routes under 'post' prefix and 'post.' route name prefix
                Route::group(['prefix'=>'post', 'as'=>'post.'], function (){

                    // Route to show the form for adding a new post
                    Route::get('/add', 'add')->name('add');

                    // Route to handle the creation of a new post via POST request
                    Route::post('/create', 'create')->name('create');

                    // Route to show the form for editing an existing post
                    Route::get('/edit/{post}', 'edit')->name('edit');

                    // Route to handle updating an existing post via PUT request
                    Route::put('/update', 'update')->name('update');

                    // Route to handle deleting a post via DELETE request
                    Route::delete('/destroy', 'destroy')->name('destroy');

                    // Route to display a single post by its ID or slug
                    Route::get('/{post}', 'post')->name('single'); 
                });
            });

            // Users routes
            Route::controller(UsersController::class)->group(function () {

                // Show users list
                Route::get('/users', 'index')->name('users.list');

                // User-related routes
                Route::group(['prefix' => '/user', 'as' => 'user.'], function () {

                    // Delete a user
                    Route::delete('/destroy', 'destroy')->name('destroy');

                    // Ban or unban a user
                    Route::put('/update/status', 'updateStatus')->name('update.status');
                    
                    // Display the list of user email subscribers
                    Route::get('/subscribers', 'emailSubscribers')->name('subscribers');

                    // Show user details
                    Route::get('/{user}', 'user')->name('details');
                });
            });

            // Settings routes
            Route::group(['prefix'=>'settings', 'as'=>'setting.'], function(){
                // Home Page Settings
                // GET: Show the home page settings form
                Route::get('/home', [HomeSettingController::class, 'index'])->name('home');
                // POST: Update the home page settings
                Route::post('/home/store', [HomeSettingController::class, 'update_setting'])->name('home.store');

                // Contact Page Settings
                // GET: Show the contact page settings form
                Route::get('/contact', [ContactSettingController::class, 'index'])->name('contact');
                // POST: Update the contact page settings
                Route::post('/contact/store', [ContactSettingController::class, 'update_setting'])->name('contact.store');

                // About Page Settings
                // GET: Show the about page settings form
                Route::get('/about', [AboutSettingController::class, 'index'])->name('about');
                // POST: Update the about page settings
                Route::post('/about/store', [AboutSettingController::class, 'update_setting'])->name('about.store');

                // Website Global Settings
                // GET: Show the website settings form
                Route::get('/website', [WebSettingController::class, 'index'])->name('web');
                // POST: Update the website global settings
                Route::post('/website/store', [WebSettingController::class, 'update_setting'])->name('web.store');
            });

            // Dashboard route
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            // Search routes
            // Displays the main search results page after submitting a search query
            Route::get('/search/result', [SearchController::class, 'searchResult'])->name('search.result');

            // Handles live search requests from the search bar (AJAX), returns partial HTML
            Route::post('/search/bar', [SearchController::class, 'searchBar'])->name('search.bar');

            // Show contact inbox page or redirect if the message is missing
            Route::get('contact/inbox/{currentMessage?}', [ContactInboxController::class, 'index'])->missing(fn() => redirect()->route('contact.inbox'))->name('contact.inbox');

            // Update the status of a single contact message (e.g., read, replied)
            Route::post('contact/message/update-status', [ContactInboxController::class, 'updateStatus'])->name('contact.message.update.status');

            // Delete a single replied contact message
            Route::delete('contact/messages/destroy', [ContactInboxController::class, 'destroy'])->name('contact.messages.destroy');

            // Delete all replied contact messages
            Route::delete('contact/messages/destroy-all', [ContactInboxController::class, 'destroyAll'])->name('contact.messages.destroy.all');

            // Delete a message and block the sender's IP address
            Route::delete('contact/messages/delete-and-ban', [ContactInboxController::class, 'deleteAndBan'])->name('contact.messages.delete-ban');

            // Open Gmail to reply to a message from one of your contacts
            Route::post('contact/message/reply', [ContactInboxController::class, 'reply'])->name('contact.message.reply');  
            
            // Display all comment reports in the dashboard
            Route::get('reports', [ReportsController::class ,'index'])->name('reports');

            // Delete a specific comment from a report
            Route::delete('reports/delete/comment', [ReportsController::class , 'deleteComment'])->name('reports.delete.comment');

            // Ignore (dismiss) a specific comment report
            Route::delete('reports/ignore/report', [ReportsController::class , 'ignoreReport'])->name('reports.ignore.report');        
        });
        
        // Access-restricted pages for suspended/block statuses
        Route::group(['prefix'=>'admin', 'as'=>'admin.'], function(){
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
    
    // Helpe page
    Route::view('help','Dashboard.Pages.Main.help')->name('dashboard.help');
});


// Terms & Conditions page
Route::view('terms','Dashboard.Pages.Main.terms')->name('dashboard.terms');

// Privacy page
Route::view('privacy','Dashboard.Pages.Main.privacy')->name('dashboard.privacy');
// ===================== Routes for Guest Admins ===================== //
require __DIR__ . '/admin-auth.php';
