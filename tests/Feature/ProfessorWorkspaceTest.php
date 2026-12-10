<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Survey;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessorWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_professors_can_browse_approved_surveys_but_not_use_student_actions(): void
    {
        // Create an active professor account with an associated profile.
        $professorUser = User::factory()->create([
            'role' => 'professor',
            'status' => 'active',
        ]);
        Professor::create([
            'user_id' => $professorUser->id,
            'name' => 'Professor Test',
        ]);

        // Create a regular user who owns the surveys.
        $creator = User::factory()->create(['status' => 'active']);

        // Create one approved, non-demo survey.
        $survey = Survey::create([
            'user_id' => $creator->id,
            'title' => 'Approved student research',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'schema' => ['sections' => []],
            'status' => 'approved',
        ]);

        // Create one approved, demo-only survey to verify filtering.
        Survey::create([
            'user_id' => $creator->id,
            'title' => 'Sample-only survey',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'schema' => ['sections' => []],
            'status' => 'approved',
            'is_demo' => true,
        ]);

        // Verify the professor can view the survey list and details.
        $this->actingAs($professorUser)
            ->get(route('professor.surveys.index'))
            ->assertOk()
            ->assertSee($survey->title);

        $this->get(route('professor.surveys.show', $survey))
            ->assertOk()
            ->assertSee($survey->title);

        // Verify the professor dashboard shows the correct non-demo survey count.
        $this->get(route('professor.dashboard'))
            ->assertOk()
            ->assertViewHas('publishedSurveysCount', 1);

        // Verify professors are forbidden from accessing student-only routes.
        $this->get(route('surveys.index'))->assertForbidden();
        $this->get(route('surveys.create'))->assertForbidden();
        $this->post(route('responses.store', $survey), ['answers_json' => '{}'])
            ->assertForbidden();
    }

    public function test_legacy_student_accounts_remain_allowed_in_the_student_workspace(): void
    {
        // Create a user with the legacy 'student' role.
        $student = User::factory()->create([
            'role' => 'student',
            'status' => 'active',
        ]);

        // Verify legacy student accounts can still access the student survey feed.
        $this->actingAs($student)
            ->get(route('surveys.index'))
            ->assertOk();
    }

    public function test_dashboard_metrics_link_to_filtered_redemptions_without_changing_totals(): void
    {
        // Create an active professor account with an associated profile.
        $professorUser = User::factory()->create([
            'role' => 'professor',
            'status' => 'active',
        ]);
        $professor = Professor::create([
            'user_id' => $professorUser->id,
            'name' => 'Professor Test',
        ]);

        // Create two students to test filtering.
        $pendingStudent = User::factory()->create(['name' => 'Pending Student']);
        $verifiedStudent = User::factory()->create(['name' => 'Verified Student']);

        // Create a pending redemption transaction.
        $pendingRedemption = WalletTransaction::create([
            'user_id' => $pendingStudent->id,
            'professor_id' => $professor->id,
            'type' => 'prof_redemption',
            'amount' => -4,
            'description' => 'Pending points redemption',
        ]);

        // Create a verified redemption transaction.
        $verifiedRedemption = WalletTransaction::create([
            'user_id' => $verifiedStudent->id,
            'professor_id' => $professor->id,
            'type' => 'prof_redemption',
            'amount' => -3,
            'description' => 'Verified points redemption',
        ]);
        $verifiedRedemption->forceFill(['verified_at' => now()])->save();

        // Verify the dashboard correctly filters pending redemptions while keeping totals intact.
        $this->actingAs($professorUser)
            ->get(route('professor.dashboard', ['redemption_status' => 'pending']))
            ->assertOk()
            ->assertViewHas('pendingRedemptionsCount', 1)
            ->assertViewHas('verifiedRedemptionsCount', 1)
            ->assertViewHas('redemptions', fn($redemptions): bool => $redemptions->total() === 1
                && $redemptions->first()->is($pendingRedemption))
            ->assertSee($pendingStudent->name)
            ->assertDontSee($verifiedStudent->name);
    }
}
