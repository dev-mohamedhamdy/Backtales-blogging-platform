<?php

namespace App\Notifications\Dashboard\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FailedLoginNotification extends Notification {
    use Queueable;

    /**
     * Create a new notification instance.
     * 
     * @param object $admin The admin user who experienced the failed login
     */
    public function __construct(public $admin) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param object $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array {
        // Deliver the notification via email
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param object $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage {
        $firstName = $this->admin->f_name;
        $date = date('d M Y');
        $time = date('g:i A');

        // Send a custom email view for failed login notification
        return (new MailMessage)
            ->subject('Failed Login To Your Account')
            ->view(
                'Dashboard.Pages.Admins.Notification.failed-login-message',
                [
                    'firstName' => $firstName,
                    'date' => $date,
                    'time' => $time,
                ]
            );
    }

    /**
     * Get the array representation of the notification.
     * Useful for database or broadcast notifications (currently empty).
     *
     * @param object $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array {
        return [
            //
        ];
    }
}
