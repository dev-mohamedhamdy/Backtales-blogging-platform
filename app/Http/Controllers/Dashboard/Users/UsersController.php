<?php

namespace App\Http\Controllers\Dashboard\Users;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Web\Users\User;
use App\Traits\Dashboard\Users\ViewUsersTrait;
use App\Traits\Dashboard\Users\DestroyUserTrait;
use App\Traits\Dashboard\Users\EmailSubscriberTrait;
use App\Traits\Dashboard\Users\UpdateUserStatusTrait;
use App\Traits\Web\Users\ManagesPostInteractionsTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UsersController extends Controller
{
    /**
     * Include reusable logic for:
     * - Viewing users
     * - Deleting users
     * - Updating user status
     */
    use DestroyUserTrait, UpdateUserStatusTrait, ViewUsersTrait, EmailSubscriberTrait, ManagesPostInteractionsTrait;

    /**
     * Display the users list.
     *
     * If the request is an AJAX request, it returns a partial view
     * (users table) along with a flag indicating whether users exist.
     * Otherwise, it returns the full users list page.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View|array
     */
    public function index(Request $request)
    {
        // Check if the admin has permission to access using Gate
        if (! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')) {
            return abort(403);
        }
        // Get paginated users list using the trait method
        $users = $this->users($request);

        return $request->ajax()
            ? [
                // Render only the table body for AJAX requests
                'body' => view('Dashboard.components.Pages.User-table', compact('users'))->render(),

                // Flag used to check if there are no users
                'hasUsers' => $users->total() == 0
            ]
            // Render the full users list page for normal requests
            : view('Dashboard.Pages.Users.users-list', compact('users'));
    }

    /**
     * Delete a user.
     *
     * The actual delete logic is handled inside DestroyUserTrait.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function destroy(Request $request)
    {
        // Check if the admin has permission to access using Gate
        if (! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')) {
            return response()->json([
                'type' => 'error',
                'title' => 'Access Denied',
                'message' => 'You are not authorized to delete this user.'
            ]);
        }
        return $this->destroyUser($request);
    }

    /**
     * Update the user's status (e.g. active / banned).
     *
     * The update logic is handled inside UpdateUserStatusTrait.
     *
     * @param  Request  $request
     * @return void
     */
    public function updateStatus(Request $request)
    {
        // Check if the admin has permission to access using Gate
        if (! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')) {
            return response()->json([
                'type' => 'error',
                'title' => 'Access Denied',
                'message' => 'You are not authorized to update this user status.'
            ]);
        }
        $this->updateUserStatus($request);
    }

    /**
     * Show a single user's details page.
     *
     * Route model binding is used to automatically resolve the User model.
     *
     * @param  User  $user
     * @return \Illuminate\View\View
     */
    public function user(User $user, Request $request)
    {
        // Prepare user-related post interaction records
        $records = $this->indexRecords($user);

        return $request->ajax()
            ? view('Web.components.Pages.user-interaction-posts', $records)->render()
            : view('Dashboard.Pages.Users.user-detalis', $records);
    }

    /**
     * Retrieve and display email subscribers with optional filtering.
     *
     * Responsibilities:
     * - Authorize admin access to the subscribers section.
     * - Delegate data retrieval and filtering to a dedicated method (indexRecord).
     * - Return paginated results prepared by the data layer.
     * - Serve either a partial view (AJAX) or full page view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|string
     */
    public function emailSubscribers(Request $request){
        // Ensure the admin has access permission
        if (!Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')) {
            abort(403);
        }

        // Retrieve subscribers via abstraction layer (separation of concerns)
        $subscribers = $this->indexRecord($request);

        // Return AJAX partial or full view
        return $request->ajax() 
            ? view('Dashboard.components.Pages.subscribers-table', compact('subscribers'))->render()
            : view('Dashboard.Pages.Users.email-subscribers', compact('subscribers'));
    }
}
