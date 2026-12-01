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
        $user = User::factory()->create(['status' => 'active']);

        $response = $this
            ->actingAs($user)
            ->get(route('settings.edit'));

        $response
            ->assertOk()
            ->assertViewIs('settings.edit')
            ->assertViewHas('user', $user);
    }
}
