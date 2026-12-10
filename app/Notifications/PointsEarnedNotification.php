<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PointsEarnedNotification extends Notification
{
    use Queueable;

    // Store the survey title to include it in the notification message.
    public function __construct(private readonly string $surveyTitle) {}

    // Specify that this notification should be stored in the database.
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Define the data payload stored in the database notification.
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Points earned',
            'message' => "You earned 1 point for answering {$this->surveyTitle}.",
            'type' => 'points_earned',
            'url' => route('inbox.wallet', absolute: false),
        ];
    }
}
