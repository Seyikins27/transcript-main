<?php

namespace App\Services;

use App\Notifications\PortalActivityNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class NotificationDispatcher
{
    public static function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notifiable, 'notify')) {
            return;
        }

        try {
            $notifiable->notify($notification);
        } catch (Throwable $e) {
            Log::warning('Notification dispatch failed: ' . $e->getMessage());

            // Ensure in-app database notification is preserved if mail/push transport threw
            if (method_exists($notification, 'via') && in_array('database', $notification->via($notifiable), true) && method_exists($notification, 'toArray')) {
                try {
                    if ($notifiable->notifications()->where('type', $notification::class)->where('created_at', '>=', now()->subSeconds(5))->doesntExist()) {
                        $notifiable->notifications()->create([
                            'id' => (string) Str::uuid(),
                            'type' => $notification::class,
                            'data' => $notification->toArray($notifiable),
                        ]);
                    }
                } catch (Throwable) {
                    // ignore fallback failure
                }
            }
        }
    }

    public static function sendActivity(
        object $notifiable,
        string $actionKey,
        string $title,
        string $message,
        ?string $actionUrl = null,
        string $actionLabel = 'Open Portal',
        array $extra = [],
    ): void {
        self::send(
            $notifiable,
            new PortalActivityNotification($actionKey, $title, $message, $actionUrl, $actionLabel, $extra)
        );
    }
}
