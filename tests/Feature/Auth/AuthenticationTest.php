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

        // Confirm the page has a neutral heading and a password visibility control.
        $response->assertStatus(200)
            ->assertSee('Welcome to PUPCurvey')
            ->assertDontSee('Welcome back')
            ->assertSee('data-password-toggle', false)
            ->assertDontSeeText('Show password');
    }

    public function test_password_recovery_screens_render_glass_cards_and_icon_only_toggles(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('account-glass', false)
            ->assertSee('account-password-request', false);

        $this->get(route('password.reset', ['token' => 'test-token']))
            ->assertOk()
            ->assertSee('account-glass', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('aria-controls="password_confirmation"', false)
            ->assertDontSeeText('Show password');
    }

    public function test_admin_password_recovery_links_follow_the_form_actions(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('admin-forgot-link', false);

        $this->get('/admin/password-reset/request')
            ->assertOk()
            ->assertSee('admin-reset-login', false)
            ->assertSeeText('Back to login');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false))
            ->assertSessionHas('success', 'Welcome, '.$user->name.'!');
    }

    public function test_returning_users_receive_a_welcome_back_greeting(): void
    {
        $user = User::factory()->create(['last_login_at' => now()->subDay()]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHas('success', 'Welcome back, '.$user->name.'! Good to see you again.');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        // Check that invalid credentials receive a useful message without details.
        $response->assertSessionHasErrors([
            'email' => 'Email or password is incorrect. Please try again.',
        ]);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/')
            ->assertSessionHas('error', 'You have signed out.');
    }

    public function test_admin_logout_returns_to_the_public_homepage(): void
    {
        $admin = User::factory()->create(['program' => 'ADMIN', 'role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin)->post(route('filament.admin.auth.logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', 'You have signed out.');
        $this->assertGuest();
        // Ensure the logout notice is styled as an error and dismissed shortly.
        $this->get(route('home'))->assertOk()->assertSee('You have signed out.')
            ->assertSee('class="notice notice-error"', false)->assertSee('data-auto-dismiss="4000"', false)
            ->assertSee('Join PUPCurvey')->assertSee(route('login'))
            ->assertDontSeeText('Student login')->assertDontSeeText('Create account')->assertDontSeeText('Admin login');
        $this->get(route('filament.admin.auth.login'))->assertOk()->assertSee('Back to PUPCurvey home');
    }
}
