<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenericHrisNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $subjectLine,
        public string $body,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subjectLine)
            ->line($this->body);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'subject' => $this->subjectLine,
        ];
    }
}
