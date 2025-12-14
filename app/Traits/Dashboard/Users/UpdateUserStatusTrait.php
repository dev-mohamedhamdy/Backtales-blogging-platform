<?php

namespace App\Traits\Dashboard\Users;

use App\Models\Dashboard\Users\User;

trait UpdateUserStatusTrait {
    /**
     * Update the user's status (ban / unban).
     *
     * This method toggles the user status based on the current status
     * sent in the request:
     * - If the current status is "ban", it will be changed to "unban"
     * - Otherwise, it will be changed to "ban"
     *
     * @param  mixed  $request  The incoming request containing user ID and status
     * @return void
     */
    public function updateUserStatus($request) {
        // Toggle user status based on the current status
        $user_status = $request->status === 'ban' ? 'unban' : 'ban';

        // Update the user's status in the database
        User::where('id', $request->id)->update([
            'status' => $user_status
        ]);
    }
}
