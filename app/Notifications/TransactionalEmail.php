<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransactionalEmail extends Notification
{
    public function __construct(private array $content) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)->subject($this->content['title'])
            ->from(config('mail.from.address'), $this->content['brand'])
            ->view(['mail.transactional', 'mail.transactional-text'], $this->content);

        if ($this->content['replyTo']) {
            $message->replyTo($this->content['replyTo'], $this->content['brand']);
        }

        return $message;
    }
}
