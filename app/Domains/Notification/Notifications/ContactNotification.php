<?php

namespace App\Domains\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $fullName,
        public string $subject,
        public string $message,
        public string $phoneNumber
    ) {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Enquiry - ' . $this->subject)
            ->line('Full Name - ' . $this->fullName)
            ->line($this->message)

            ->line($this->phoneNumber)
            ->salutation('Regards, ABFI Team');
    }
}