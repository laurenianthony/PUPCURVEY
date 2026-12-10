<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow all requests to be validated by this form request.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        // Check if the login attempt has exceeded the rate limit.
        $this->ensureIsNotRateLimited();

        // Attempt to log in the user with the provided credentials.
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // Increment the rate limiter if authentication fails.
            RateLimiter::hit($this->throttleKey());

            // Do not reveal whether the email or password was incorrect.
            throw ValidationException::withMessages([
                'email' => 'Email or password is incorrect. Please try again.',
            ]);
        }

        // Clear the rate limiter on a successful login.
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        // Allow the request if there are fewer than 5 failed attempts.
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        // Dispatch the Lockout event when the limit is exceeded.
        event(new Lockout($this));

        // Retrieve the remaining seconds until the rate limit resets.
        $seconds = RateLimiter::availableIn($this->throttleKey());

        // Throw a validation error with the throttle message.
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        // Combine the normalized email and IP address to form a unique throttle key.
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}
