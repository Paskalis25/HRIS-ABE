<?php

namespace App\Services;

use App\Jobs\SendChannelNotification;
use App\Models\User;
use App\Notifications\GenericHrisNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function notify(User $user, string $subject, string $body): void
    {
        if (! $user->email) {
            return;
        }
        Notification::route('mail', $user->email)->notify(new GenericHrisNotification($subject, $body));
    }

    public function notifyChannel(string $channel, string $recipient, string $message): void
    {
        SendChannelNotification::dispatch(
            $channel,
            $recipient,
            $message,
            sha1($channel.'|'.$recipient.'|'.$message)
        );
    }
}
