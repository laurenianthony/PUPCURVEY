<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Send a GET request to the application root.
        $response = $this->get('/');

        // Assert that the response returns a 200 OK status code.
        $response->assertStatus(200);
    }
}
