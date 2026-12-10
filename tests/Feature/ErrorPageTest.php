<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_error_pages_show_status_codes_and_recovery_guidance(): void
    {
        // Disable debug mode to ensure the custom error pages are rendered.
        config(['app.debug' => false]);

        // Define the expected status codes and their corresponding headings.
        $pages = [
            401 => 'Sign in to continue',
            403 => 'Access denied',
            405 => 'Action unavailable',
            419 => 'Your session expired',
            422 => 'Check your submission',
            429 => 'Too many requests',
            500 => 'Something went wrong',
            503 => 'Temporarily unavailable',
        ];

        // Loop through each status code to test the custom error page.
        foreach ($pages as $code => $heading) {
            // Register a temporary route that aborts with the specific status code.
            Route::get("/test-errors/{$code}", fn() => abort($code));

            // Assert that the error page renders correctly with the expected content.
            $this->get("/test-errors/{$code}")
                ->assertStatus($code)
                ->assertSee($heading)
                ->assertSee("<p class=\"error-code\">{$code}</p>", false)
                ->assertSee('class="error-card"', false)
                ->assertSee('Return home');
        }

        // Assert that a non-existent route returns a 404 error page.
        $this->get('/missing-page')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('<p class="error-code">404</p>', false)
            ->assertSee('Return home');

        // Register a temporary route that only accepts GET requests.
        Route::get('/test-errors/method', fn() => response('OK'));

        // Assert that sending a POST request returns a 405 error page.
        $this->post('/test-errors/method')
            ->assertStatus(405)
            ->assertSee('Action unavailable')
            ->assertSee('<p class="error-code">405</p>', false);
    }
}
