<?php

namespace App\Listeners;

use App\Events\UserNotificationCreated;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\Events\NotificationSent;

class BroadcastDatabaseNotification
{
    public function handle(NotificationSent $event): void
    {
        // Ignore notifications that are not sent through the database channel, are not for a User model, or do not have a database notification response.
        if (
            $event->channel !== 'database'
            || ! $event->notifiable instanceof User
            || ! $event->response instanceof DatabaseNotification
        ) {
            return;
        }

        // Extract the notification data payload.
        $data = $event->response->data;

        // Only broadcast specific notification types to the frontend.
        if (! in_array($data['type'] ?? null, ['points_earned', 'points_redeemed'], true)) {
            return;
        }

        // Dispatch a real-time event with the notification details.
        UserNotificationCreated::dispatch(
            (string) $event->notifiable->getKey(),
            [
                'id' => $event->response->getKey(),
                'title' => $data['title'] ?? 'Notification',
                'message' => $data['message'] ?? '',
                'type' => $data['type'],
                'url' => $data['url'] ?? null,
                'created_at' => $event->response->created_at?->toIso8601String(),
            ],
        );
    }
}
