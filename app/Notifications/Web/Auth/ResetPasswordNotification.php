<?php

namespace App\Notifications\Web\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification {
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param  mixed  $user
     * The notifiable user model instance (e.g. User)
     * requesting a password reset.
     */
    public function __construct(public $user){
    }

    /**
     * Determine the delivery channels for the notification.
     *
     * This notification is delivered exclusively via email.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array {
        return ['mail'];
    }

    /**
     * Build the email message for the password reset process.
     *
     * Retrieves the user's first name and the latest
     * reset-password security code, then renders
     * a custom Blade view as the email content.
     *
     * @param  object  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage {
        // Personalize the message using the user's first name
        $firstName = $this->user->f_name;

        // Retrieve the reset-password verification code
        $code = $this->user->securityCodes()->where('type', 'reset_password')->value('code');

        // Compose the email using a custom Blade view
        return (new MailMessage)
            ->subject('Let’s set a new password')
            ->view(
                'Web.Auth.Notification.reset-password-message',
                [
                    'firstName' => $firstName,
                    'code'      => $code,
                ]
            );
    }

    /**
     * Get the array representation of the notification.
     *
     * This method is reserved for future support of
     * database or broadcast notification channels.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array {
        return [
            // Payload can be added here if non-mail channels are enabled
        ];
    }
}
