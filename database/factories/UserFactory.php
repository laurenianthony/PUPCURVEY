<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Generate a random name and a unique, safe email address.
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            // Match the required program field in the current users table.
            'program' => 'BSIT',
            // Set the email as verified by default and hash the default password.
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            // Generate a random remember token for session persistence.
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        // Override the default state to clear the email verification timestamp.
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
