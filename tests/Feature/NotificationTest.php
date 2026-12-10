<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PointsEarnedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_page_shows_unread_state_and_can_mark_it_read(): void
    {
        // Create an active user to receive the notification.
        $user = User::factory()->create(['status' => 'active']);

        // Send a points earned notification to the user.
        $user->notify(new PointsEarnedNotification('Campus library study'));

        // Assert that the notification payload contains the correct redirect URL.
        $this->assertSame('/inbox/wallet', $user->notifications()->firstOrFail()->data['url']);

        // Verify the notifications page displays the unread notification properly.
        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertViewHas('unreadNotificationsCount', 1)
            ->assertSee('Points earned')
            ->assertSee('href="/inbox/wallet"', false)
            ->assertSee('Mark all as read');

        // Retrieve the notification instance and mark it as read.
        $notification = $user->notifications()->firstOrFail();
        $this->post(route('notifications.read', $notification->id))
            ->assertRedirect();

        // Verify the notifications page now shows zero unread notifications.
        $this->get(route('notifications.index'))
            ->assertOk()
            ->assertViewHas('unreadNotificationsCount', 0)
            ->assertDontSee('Mark all as read');
    }
}
