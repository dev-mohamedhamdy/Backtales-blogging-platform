<?php

namespace App\Jobs\Dashboard\Auth;

use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmailJob implements ShouldQueue {
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param  mixed  $admin  The notifiable admin instance
     * @param  mixed  $notification  The notification instance to send
     */
    public function __construct(public $admin, public $notification) {
        // Properties are promoted and initialized automatically
    }

    /**
     * Execute the job.
     * Send the given notification to the provided admin.
     *
     * @return void
     */
    public function handle(): void {
        // Dispatch the notification to the admin
        $this->admin->notify($this->notification);
    }
}
