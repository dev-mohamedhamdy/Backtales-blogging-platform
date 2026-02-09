<?php

namespace App\Notifications\Web\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerifyNotification extends Notification {
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param  mixed  $user
     * The notifiable user model instance (e.g. User)
     * for which the email verification message is generated.
     */
    public function __construct(public $user) {
    }

    /**
     * Determine the delivery channels for the notification.
     *
     * This notification is sent only via email.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array {
        return ['mail'];
    }

    /**
     * Build the email message for account verification.
     *
     * Retrieves the user's first name and the latest
     * email verification security code, then renders
     * a custom Blade view as the email body.
     *
     * @param  object  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage {
        // Extract the user's first name for personalization
        $firstName = $this->user->f_name;

        // Retrieve the verification code associated with email verification
        $code = $this->user->securityCodes()->where('type', 'email_verification')->value('code');

        // Compose the email using a custom Blade view
        return (new MailMessage)
            ->subject('Let’s confirm your account')
            ->view(
                'Web.Auth.Notification.email-verification-message',
                [
                    'firstName' => $firstName,
                    'code'      => $code,
                ]
            );
    }

    /**
     * Get the array representation of the notification.
     *
     * This method is useful if the notification is later
     * extended to support database or broadcast channels.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array {
        return [
            // Payload can be added here if non-mail channels are used
        ];
    }
}
