<?php

namespace App\Traits\Dashboard\Notifications;

use App\Models\Dashboard\Admins\Admin;

trait GeneratesActivityTrait
{
    /**
     * Retrieve admins with activity metrics filtered by a dynamic setting flag.
     */
    public function admins($column, $lastTime){

        $admins = Admin::whereHas('setting', fn($q) => $q->where($column, true))
            ->with(['posts' => function ($query) use ($lastTime) {
                $query->withCount([
                    'comments as comments_count' => function ($q) use ($lastTime) {
                        $q->where('created_at', '>=', $lastTime);
                    },
                    'likes as likes_count' => function ($q) use ($lastTime) {
                        $q->where('created_at', '>=', $lastTime);
                    }
                ])
                ->withSum(['views as views_sum' => function ($q) use ($lastTime) {
                    $q->where('created_at', '>=', $lastTime);
                }], 'count');
            }])
            ->get();
        return $admins;
    }
}
