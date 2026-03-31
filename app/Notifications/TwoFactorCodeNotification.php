<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    public function __construct(private string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Two-Factor Authentication Code')
            ->greeting('Hello ' . $notifiable->first_name . '!')
            ->line('Your verification code is:')
            ->line('**' . $this->code . '**')
            ->line('This code expires in 10 minutes.')
            ->line('If you did not request this code, please ignore this email.');
    }
}