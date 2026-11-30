<?php

namespace App\Domains\Notification\Services;

use App\Domains\Notification\Events\NotificationRequested;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class NotificationService
{
    public function send(
        iterable $recipients,
        Notification $notification
    ): void {
        $recipients = collect($recipients)
            ->filter(fn($recipient) => is_string($recipient) && filter_var($recipient, FILTER_VALIDATE_EMAIL))

            ->unique()
            ->values()
            ->all();

        if (empty($recipients)) {
            return;
        }


        foreach ($recipients as $email) {
            NotificationFacade::route('mail', $email)
                ->notify($notification);
        }

        // event(new NotificationRequested(
        //     recipients: $recipients,
        //     notification: $notification,
        // ));
    }
}