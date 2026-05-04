<?php

namespace App\Jobs\Dashboard;

use App\Notifications\Dashboard\Admin\DailyActivityNotification;
use App\Traits\Dashboard\Notifications\GeneratesActivityTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DailyActivityJob implements ShouldQueue
{
    use Queueable, GeneratesActivityTrait;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $admins = $this->admins('daily_activity', now()->subDay());

        foreach ($admins as $admin) {
            $stats = [
                'views'    => $admin->posts->sum('views_sum') ?? 0,
                'comments' => $admin->posts->sum('comments_count') ?? 0,
                'likes'    => $admin->posts->sum('likes_count') ?? 0,
            ];
            $admin->notify(new DailyActivityNotification($stats));
        }  
    }
}
