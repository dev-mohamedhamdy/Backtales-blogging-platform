<?php

namespace App\Notifications\Dashboard\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification {
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param  mixed  $admin  The admin instance requesting a password reset
     */
    public function __construct(public $admin) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * This notification will be delivered via email.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * Retrieves the admin's first name and the reset password code,
     * then renders a custom email view with these variables.
     *
     * @param  object  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage {
        $firstName = $this->admin->f_name;
        $code = $this->admin->securityCodes()->where('type', 'reset_password')->value('code');

        return (new MailMessage)
            ->subject('Reset Your Password')
            ->view(
                'Dashboard.Pages.Auth.Notification.reset-password-message',
                [
                    'firstName' => $firstName,
                    'code' => $code,
                ]
            );
    }

    /**
     * Get the array representation of the notification.
     *
     * Can be used for database or broadcast channels if needed.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            // Add custom payload here if you use database/broadcast channels
        ];
    }
}
