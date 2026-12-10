<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_settings_page_is_displayed(): void
    {
        // Create an active user to access the settings page.
        $user = User::factory()->create(['status' => 'active']);

        // Simulate an authenticated request to the settings edit route.
        $response = $this
            ->actingAs($user)
            ->get(route('settings.edit'));

        // Assert the page loads correctly, returns the expected view, and displays the password form.
        $response
            ->assertOk()
            ->assertViewIs('settings.edit')
            ->assertViewHas('user', $user)
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee(route('password.update'), false);
    }
}
