<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_error_pages_show_status_codes_and_recovery_guidance(): void
    {
        config(['app.debug' => false]);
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

        foreach ($pages as $code => $heading) {
            Route::get("/test-errors/{$code}", fn () => abort($code));

            $this->get("/test-errors/{$code}")
                ->assertStatus($code)
                ->assertSee($heading)
                ->assertSee("<p class=\"error-code\">{$code}</p>", false)
                ->assertSee('class="error-card"', false)
                ->assertSee('Return home');
        }

        $this->get('/missing-page')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('<p class="error-code">404</p>', false)
            ->assertSee('Return home');

        Route::get('/test-errors/method', fn () => response('OK'));

        $this->post('/test-errors/method')
            ->assertStatus(405)
            ->assertSee('Action unavailable')
            ->assertSee('<p class="error-code">405</p>', false);
    }
}
