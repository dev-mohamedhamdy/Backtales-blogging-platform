<?php

namespace App\Notifications\Dashboard\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerifyNotification extends Notification {
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param  mixed  $admin  The admin instance for which the email verification is sent
     */
    public function __construct(public $admin) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * By default, this notification is delivered via email.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array {
        return ['mail'];
    }

    /**
     * Create the email notification for account verification.
     *
     * Retrieves the admin's first name and the email verification code,
     * then composes a custom mail message using a Blade view.
     *
     * @param  object  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage {
        $firstName = $this->admin->f_name;
        $code = $this->admin->securityCodes()->where('type', 'email_verification')->value('code');

        return (new MailMessage)
            ->subject('Verify your Account')
            ->view(
                'Dashboard.Pages.Auth.Notification.email-verification-message',
                [
                    'firstName' => $firstName,
                    'code' => $code,
                ]
            );
    }


    /**
     * Get the array representation of the notification.
     *
     * Useful if you want to send the notification via database or broadcast.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            // Add custom payload here if needed for non-mail channels
        ];
    }
}
