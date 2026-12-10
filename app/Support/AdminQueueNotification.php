<?php

namespace App\Support;

use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

final class AdminQueueNotification
{
    public static function send(string $title, string $body, string $url, string $actionLabel, string $icon): void
    {
        // Retrieve all active users with administrative roles.
        $administrators = User::query()
            ->whereIn('role', ['admin', 'super_admin'])
            ->where('status', 'active')
            ->get();

        // Stop execution if there are no active administrators to notify.
        if ($administrators->isEmpty()) {
            return;
        }

        // Build and send a database notification to each administrator.
        Notification::make()
            ->title($title)
            ->body($body)
            ->icon($icon)
            ->warning()
            ->actions([
                // Add an action button that links to the relevant admin page and marks the notification as read.
                Action::make('review')
                    ->label($actionLabel)
                    ->url($url)
                    ->markAsRead(),
            ])
            ->sendToDatabase($administrators);
    }
}
