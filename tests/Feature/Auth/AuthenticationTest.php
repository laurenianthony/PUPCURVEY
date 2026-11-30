<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admin_logout_returns_to_the_public_homepage(): void
    {
        $admin = User::factory()->create(['program' => 'ADMIN', 'role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin)->post(route('filament.admin.auth.logout'))->assertRedirect(route('home'));
        $this->assertGuest();
        $this->get(route('home'))->assertOk()->assertSee('You have signed out.')
            ->assertSee('Dive in to the portal')->assertSee(route('login'))
            ->assertDontSeeText('Student login')->assertDontSeeText('Create account')->assertDontSeeText('Admin login');
        $this->get(route('filament.admin.auth.login'))->assertOk()->assertSee('Back to PUPulse home');
    }
}
