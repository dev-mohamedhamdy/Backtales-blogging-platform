<?php

namespace App\Jobs\Auth;

use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmailJob implements ShouldQueue {
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param  mixed  $record
     * The target model that should receive the notification.
     * Expected to be any model that uses the Notifiable trait
     * (e.g. User, Admin).
     *
     * @param  mixed  $notification
     * The notification instance responsible for delivering
     * the message (typically via mail).
     */
    public function __construct(public $record, public $notification) {
        //
    }

    /**
     * Execute the job.
     *
     * Sends the notification to the given model asynchronously.
     * Using a queued job prevents delaying the main request
     * during email delivery.
     *
     * @return void
     */
    public function handle(): void {
        $this->record->notify($this->notification);
    }
}
