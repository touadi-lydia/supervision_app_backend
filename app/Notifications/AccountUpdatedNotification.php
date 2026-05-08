<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AccountUpdatedNotification extends Notification
{
    public function __construct(public array $changedFields) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
{
    $mail = (new MailMessage)
        ->subject('Your Account Has Been Updated')
        ->greeting('Hello ' . $notifiable->first_name . ',')
        ->line('An administrator has made changes to your account:');

    foreach ($this->changedFields as $field) {
        $mail->line('• ' . $field);
    }

    return $mail
        ->line('If you did not expect these changes, please contact your administrator.')
        ->salutation('Regards, Supervision App Team');
}
}