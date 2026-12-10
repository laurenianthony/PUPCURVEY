<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        foreach (['name', 'email', 'student_id', 'program', 'year_level', 'password', 'password_confirmation'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
        $response->assertSee('aria-controls="password"', false)
            ->assertSee('aria-controls="password_confirmation"', false)
            ->assertDontSeeText('Show password');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'student_id' => '2024-00001-CL-0',
            'program' => 'BSIT',
            'year_level' => 1,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.pending'));
        // Confirm new users see a welcome note while awaiting approval.
        $this->get(route('verification.pending'))->assertOk()
            ->assertSee('class="account-page account-glass', false)
            ->assertSee('Welcome to PUPCurvey, Test User! Your account is waiting for verification.');
        $check = route('verification.pending', ['check' => 1]);
        $this->get($check)->assertOk()->assertSee('Still awaiting approval')->assertSee('<dialog open', false);
        auth()->user()->update(['status' => 'active']);
        $this->followingRedirects()->get($check)->assertOk()->assertSee('Survey feed');
    }

    public function test_admin_overview_avoids_a_duplicate_verification_callout(): void
    {
        $admin = \App\Models\User::factory()->create(['role' => 'super_admin', 'program' => 'ADMIN', 'status' => 'active']);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Campus administration')
            ->assertDontSee('Student verification')
            ->assertSee('Wallet ledger');
        $this->get(\App\Filament\Resources\PendingUserResource::getUrl(panel: 'admin'))->assertOk();
        $this->get(\App\Filament\Resources\SurveyReviewResource::getUrl(parameters: [
            'tableFilters' => ['status' => ['value' => 'approved']],
        ], panel: 'admin'))->assertOk();
    }
}
