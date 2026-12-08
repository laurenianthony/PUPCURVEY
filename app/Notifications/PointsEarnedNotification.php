<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PointsEarnedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $surveyTitle)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Points earned',
            'message' => "You earned 1 point for answering {$this->surveyTitle}.",
            'type' => 'points_earned',
            'url' => route('inbox.wallet'),
        ];
    }
}
