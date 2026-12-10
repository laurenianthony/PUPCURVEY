<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQueueNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_student_registration_sends_an_actionable_admin_notification(): void
    {
        // Create a super admin to receive the notification.
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'program' => 'ADMIN',
            'status' => 'active',
        ]);

        // Simulate a new student registering.
        $this->post(route('register'), [
            'name' => 'Pending Student',
            'email' => 'pending@example.com',
            'student_id' => '2024-12345-CL-1',
            'program' => 'BSIT',
            'year_level' => 1,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('verification.pending'));

        // Retrieve the first notification sent to the admin.
        $notification = $admin->notifications()->firstOrFail();

        // Assert the notification content and action URL are correct.
        $this->assertSame('Student verification awaiting review', $notification->data['title']);
        $this->assertSame('Review verification', $notification->data['actions'][0]['label']);
        $this->assertStringContainsString('/admin/pending-users', $notification->data['actions'][0]['url']);
    }

    public function test_new_survey_submission_sends_an_actionable_admin_notification(): void
    {
        // Create an admin to receive the notification.
        $admin = User::factory()->create([
            'role' => 'admin',
            'program' => 'ADMIN',
            'status' => 'active',
        ]);

        // Create an active student who will submit the survey.
        $student = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'program' => 'BSIT',
            'year_level' => 2,
        ]);

        // Simulate the student submitting a new survey for moderation.
        $this->actingAs($student)->post(route('surveys.store'), [
            'title' => 'Campus access study',
            'description' => 'A sample survey for review.',
            'target_programs' => ['BSIT'],
            'target_year_levels' => ['2'],
            'schema_json' => json_encode(['sections' => []]),
        ])->assertRedirect(route('inbox.my-surveys'));

        // Retrieve the first notification sent to the admin.
        $notification = $admin->notifications()->firstOrFail();

        // Assert the notification content and action URL are correct.
        $this->assertSame('Survey awaiting moderation', $notification->data['title']);
        $this->assertSame('Review survey', $notification->data['actions'][0]['label']);
        $this->assertStringContainsString('status%5D%5Bvalue%5D=pending_review', $notification->data['actions'][0]['url']);
    }
}
