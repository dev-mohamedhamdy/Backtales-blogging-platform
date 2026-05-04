<?php

namespace App\Jobs\Dashboard;

use App\Models\Dashboard\Admins\Admin;
use App\Notifications\Dashboard\Admin\WeeklyReportNotification;
use App\Traits\Dashboard\Notifications\GeneratesActivityTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class WeeklyReportJob implements ShouldQueue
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
        $admins = $this->admins('weekly_report', now()->subWeek());

        foreach ($admins as $admin) {
            $stats = [
                'views'    => $admin->posts->sum('views_sum') ?? 0,
                'comments' => $admin->posts->sum('comments_count') ?? 0,
                'likes'    => $admin->posts->sum('likes_count') ?? 0,
            ];
            $admin->notify(new WeeklyReportNotification($stats));
        }  
    }
}
