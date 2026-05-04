<?php

namespace App\Traits\Web\Pages;

use App\Models\Web\Post\Follow;
use Illuminate\Support\Facades\Auth;

trait AuthourPageTrait {
    
    /**
     * Build the dataset for the author page.
     *
     * Responsibilities:
     * - Return the author (admin) model.
     * - Load paginated posts authored by the admin with related data.
     * - Determine whether the authenticated user follows this author.
     *
     * Notes:
     * - Pagination is set to 9 items per page.
     * - onEachSide(0) minimizes pagination link range for compact UI.
     *
     * @param  mixed  $admin
     * @return array{
     *     admin: mixed,
     *     posts: \Illuminate\Contracts\Pagination\LengthAwarePaginator,
     *     is_following: bool
     * }
     */
    public function indexRecords($admin): array{

        return [
            // Author (admin) model instance
            'admin' => $admin->load(['profile', 'setting:id,show_followers_count,admin_id']),

            // Paginated posts created by the author
            'posts' => $admin->posts()
                ->select('id', 'title', 'post_slug', 'image', 'category_id', 'created_at')
                ->with('category:id,name,slug')
                ->latest()
                ->paginate(18)
                ->onEachSide(0),

            // Check if the current authenticated user follows this author
            'is_following' => Follow::where('admin_id', $admin->id)->where('user_id', Auth::user()?->id)->exists()
        ];
    }
}