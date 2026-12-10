<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Survey;
use App\Models\User;
use Database\Seeders\MockDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MockDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seed_is_repeatable_and_creates_three_surveys_per_program(): void
    {
        // Run the mock data seeder for the first time.
        $this->seed(MockDataSeeder::class);

        // Store the initial password hash to verify it remains unchanged after re-seeding.
        $initialPasswordHash = User::where('email', 'agnes@pupcurvey.test')->value('password');

        // Run the seeder a second time to test idempotency.
        $this->seed(MockDataSeeder::class);

        // Retrieve all demo surveys to verify the count.
        $demoSurveys = Survey::where('is_demo', true)->get();

        // Assert that exactly 9 demo surveys exist (3 per program).
        $this->assertCount(9, $demoSurveys);

        // Verify that each program has exactly 3 demo surveys.
        foreach (['BSIT', 'BTLED', 'BSENT'] as $program) {
            $this->assertSame(
                3,
                $demoSurveys->where('target_programs', [$program])->count(),
            );
        }

        // Assert that re-seeding does not overwrite the professor's password.
        $this->assertSame($initialPasswordHash, User::where('email', 'agnes@pupcurvey.test')->value('password'));

        // Verify the total number of professors and their linked user accounts.
        $this->assertSame(5, User::where('role', 'professor')->count());
        $this->assertSame(5, Professor::whereNotNull('user_id')->count());

        // Verify the number of demo student accounts with student IDs.
        $this->assertSame(3, User::whereNotNull('student_id')->where('is_demo', true)->count());
    }
}
