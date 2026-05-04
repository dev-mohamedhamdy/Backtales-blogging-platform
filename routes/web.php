<?php

use App\Http\Controllers\Web\Auth\EmailVerificationController;
use App\Http\Controllers\Web\Auth\SignOutController;
use App\Http\Controllers\Web\Pages\AboutUsController;
use App\Http\Controllers\Web\Pages\AuthorController;
use App\Http\Controllers\Web\Pages\CategoriesPageController;
use App\Http\Controllers\Web\Pages\ContactUsController;
use App\Http\Controllers\Web\Pages\HomePageController;
use App\Http\Controllers\Web\Pages\SearchResultsController;
use App\Http\Controllers\Web\Post\CommentController;
use App\Http\Controllers\Web\Post\FollowController;
use App\Http\Controllers\Web\Pages\SinglePostController;
use App\Http\Controllers\Web\Pages\TagPageController;
use App\Http\Controllers\Web\Users\EmailSubscriberController;
use App\Http\Controllers\Web\Users\UserDetailsController;
use App\Http\Controllers\Web\Users\UserProfileController;
use App\Http\Controllers\Web\Users\UserSettingsController;
use App\Http\Controllers\Web\Views\PageViewsController;
use App\Http\Controllers\Web\Views\PostViewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Define all public and authenticated web routes for the application.
*/

// Home page route.
Route::get('/home', [HomePageController::class, 'index'])->name('home');

// Store a new email subscription with rate limiting to prevent abuse
Route::post('/home/subscription', [EmailSubscriberController::class, 'store'])->middleware('throttle:subscriptions')->name('subscription.store');

// Delete an existing email subscription
Route::delete('/home/subscription/destroy', [EmailSubscriberController::class, 'destroy'])->name('subscription.destroy');

// Display a single post page using route model binding.
Route::get('/post/{post}', [SinglePostController::class, 'index'])->name('post');

// Display an author's public profile page with their posts.
Route::get('/author/{admin}', [AuthorController::class, 'index'])->name('author');

// Track generic page views for analytics (AJAX endpoint).
Route::post('/track/page-view', [PageViewsController::class, 'trackViews'])->name('track.page.view');
// Track post-specific views for engagement analytics (AJAX endpoint).
Route::post('/track/post-view', [PostViewsController::class, 'trackViews'])->name('track.post.view');

// Display a public user details page using route model binding.
Route::get('user/details/{user}', [UserDetailsController::class, 'index'])->name('user.web.details');

// Render the categories listing page with optional category filtering (supports AJAX updates).
Route::get('categories/{category?}', [CategoriesPageController::class, 'index'])->name('categories.page');

// Render the tag page and display paginated posts associated with the given tag.
Route::get('tag/{tag}', [TagPageController::class, 'index'])->name('tag.page');

// Render the public Contact Us page.
Route::get('contact', [ContactUsController::class, 'index'])->name('contact.page');

// Handle Contact Us form submission
Route::post('contact/submit-message', [ContactUsController::class, 'submitMessage'])->name('contact.submit.message');

// Render the public About Us page.
Route::get('about', [AboutUsController::class, 'index'])->name('about.page');

// Search page
Route::get('search', [SearchResultsController::class, 'index'])->name('search.page');

// Live search
Route::post('live-search', [SearchResultsController::class, 'liveSearchBar'])->name('live.search');

// Helpe page
Route::view('help','Web.Pages.help')->name('web.help');

// Routes accessible only to authenticated web users.
Route::group(['middleware' => 'auth:web'], function () {

    // Group all post-related interaction routes under the "post" prefix.
    Route::prefix('post')->group(function () {

        // Post-level interactions (like, save, share).
        Route::controller(SinglePostController::class)->group(function () {
            Route::post('like', 'likePost')->name('like.post');
            Route::post('save', 'savePost')->name('save.post');
            Route::post('share', 'sharePost')->name('share.post');
        });

        // Comment-level interactions (create, delete, report, like/dislike).
        Route::controller(CommentController::class)->group(function () {
            Route::post('send/comment', 'sendComment')->name('send.comment');
            Route::delete('destroy/comment', 'destroyComment')->name('destroy.comment');
            Route::post('report/comment', 'reportComment')->name('report.comment');
            Route::post('comment/likes', 'commentLikes')->name('comment.likes');
            Route::post('comment/dislikes', 'commentDislikes')->name('comment.dislikes');
        });
    });

    // Handle follow/unfollow action for a specific author (AJAX endpoint).
    Route::post('follow/author/', [FollowController::class, 'followAuthor'])->name('follow.author');
       
    // Display the authenticated user's profile page.
    Route::get('user/profile', [UserProfileController::class, 'index'])->name('user.profile');

    // Render the user account settings page.
    Route::get('user/account/settings', [UserSettingsController::class, 'Settings'])->name('user.settings');

    // Handle AJAX-based updates for user account settings.
    Route::post('user/account/settings/update', [UserSettingsController::class, 'SettingUpdate'])->name('user.setting.update');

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
