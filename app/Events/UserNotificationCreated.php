<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserNotificationCreated implements ShouldBroadcastNow, ShouldDispatchAfterCommit
{
    // Provides the ability to dispatch the event, interact with sockets, and serialize models for queues.
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     * Readonly properties ensure the event payload cannot be mutated after creation.
     */
    public function __construct(
        public readonly string $userId,
        public readonly array $notification,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     * Uses a private channel format that Laravel Echo recognizes for user-specific notifications.
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel('App.Models.User.' . $this->userId)];
    }

    /**
     * The event name to broadcast as.
     * Explicitly setting this allows the frontend to listen for a clean, custom event name.
     */
    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    /**
     * The data to broadcast with the event.
     * Wraps the notification array in a parent array to maintain the expected payload structure.
     */
    public function broadcastWith(): array
    {
        return ['notification' => $this->notification];
    }
}
