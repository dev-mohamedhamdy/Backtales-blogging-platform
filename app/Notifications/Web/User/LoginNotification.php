<?php

namespace App\Notifications\Web\User;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $user)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $firstName = $this->user->f_name;
        $date = date('d M Y');
        $time = date('g:i A');

        // Send a custom email view for login notification
        return (new MailMessage)
            ->subject('New login detected on your account')
            ->view(
                'Web.Notification.login-message',
                [
                    'firstName' => $firstName,
                    'date' => $date,
                    'time' => $time,
                ]
            );
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
