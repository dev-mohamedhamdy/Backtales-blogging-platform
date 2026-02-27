<?php

namespace App\Traits\Web\Post;

use App\Models\Web\Post\Follow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Provides follow/unfollow logic for author entities.
 *
 * This trait encapsulates the business rules for managing
 * follow relationships between users and authors.
 *
 * Expected context:
 * - The consuming class must expose an authenticated user
 *   via $this->user.
 * - The request must include:
 *      - author_id (target entity)
 *      - status (boolean: true = follow, false = unfollow)
 */
trait FollowTrait {
    /**
     * Toggle follow relationship based on request status.
     *
     * Behavior:
     * - If status = true → create follow record (if not exists)
     * - If status = false → delete existing follow record
     *
     * Uses firstOrCreate to prevent duplicate follow entries.
     *
     * Note:
     * It is strongly recommended to enforce a unique database
     * constraint on (user_id, admin_id) to guarantee integrity.
     *
     * @param  mixed  $request
     * @return void
     */
    public function follow($request){
        // Ensure the authenticated admin has a verified email address
        if (! Gate::forUser(Auth::user())->allows('user.verified')) {
            return response()->json([
                'type'    => 'error',
                'title'   => 'Email Not Verified',
                'message' => 'Your email address must be verified before performing this action.',
            ]);
        }
        
        if ($request->boolean('status')) {
            // Create follow relationship if it does not already exist
            Follow::firstOrCreate([
                'user_id'  => $this->user?->id,
                'admin_id' => $request->author_id,
            ]);
        }

        if (!$request->boolean('status')) {
            // Remove follow relationship
            Follow::where('user_id', $this->user?->id)
                ->where('admin_id', $request->author_id)
                ->delete();
        }
    }
}