<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SupervisionCreatedNotification extends Notification
{
    public function __construct(public $supervision, public string $type) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->type === 'project'
            ? 'New Project Supervision Assigned to You'
            : 'New Research Supervision Assigned to You';

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('A new supervision has been assigned to you.')
            ->line('**Title:** ' . ($this->supervision->title ?? 'N/A'))
            ->line('**Theme:** ' . ($this->supervision->theme ?? 'N/A'))
            ->line('**Start Date:** ' . ($this->supervision->start_date ?? 'N/A'))
            ->line('**Status:** ' . ($this->supervision->status ?? 'N/A'))
            ->line('Please log in to the platform for more details.');
    }
}