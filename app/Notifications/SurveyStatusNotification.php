<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SurveyStatusNotification extends Notification
{
    use Queueable;

    // Store the notification title, message, type, and URL for later use.
    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly string $type,
        private readonly string $url,
    ) {}

    // Specify that this notification should be stored in the database.
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Define the data payload stored in the database notification.
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'type' => $this->type,
            'url' => $this->url,
        ];
    }
}
