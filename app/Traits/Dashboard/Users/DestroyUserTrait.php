<?php

namespace App\Traits\Dashboard\Users;

use App\Models\Dashboard\Users\User;

trait DestroyUserTrait {
    /**
     * Delete a user by ID.
     *
     * This method:
     * - Retrieves the user by the given request ID
     * - Checks if the user exists
     * - Deletes the user if found
     * - Returns a JSON response indicating success or failure
     *
     * @param  mixed  $request  The incoming request containing the user ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyUser($request) {
        // Find the user by ID
        $user = User::find($request->id);

        // Check if the user exists
        if (! $user) {
            return response()->json([
                'type'    => 'error',
                'title'   => __('dashboard/users.user-delete.not_found_title'),
                'message' => __('dashboard/users.user-delete.not_found_message'),
            ]);
        }

        // Delete the user record from the database
        $user->delete();

        // Return a success JSON response
        return response()->json([
            'type'    => 'success',
            'title'   => __('dashboard/users.user-delete.deleted_title'),
            'message' => __('dashboard/users.user-delete.deleted_message'),
        ]);
    }
}
