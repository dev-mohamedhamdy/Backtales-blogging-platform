<?php

namespace App\Http\Controllers\Dashboard\Users;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Dashboard\Users\User;
use App\Traits\Dashboard\Users\ViewUsersTrait;
use App\Traits\Dashboard\Users\DestroyUserTrait;
use App\Traits\Dashboard\Users\UpdateUserStatusTrait;

class UsersController extends Controller {
    /**
     * Include reusable logic for:
     * - Viewing users
     * - Deleting users
     * - Updating user status
     */
    use DestroyUserTrait, UpdateUserStatusTrait, ViewUsersTrait;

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
    public function index(Request $request) {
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
    public function destroy(Request $request) {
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
    public function updateStatus(Request $request) {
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
    public function user(User $user) {
        return view('Dashboard.Pages.Users.user-detalis', compact('user'));
    }
}
