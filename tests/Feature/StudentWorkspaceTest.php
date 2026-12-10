<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_and_my_survey_filters_accept_all_and_search_titles_or_descriptions(): void
    {
        // Create an owner (survey creator) and a separate student.
        $owner = User::factory()->create(['program' => 'BSIT', 'year_level' => 2, 'role' => 'user', 'status' => 'active']);
        $student = User::factory()->create(['program' => 'BSIT', 'year_level' => 3, 'role' => 'user', 'status' => 'active']);

        // Create a closed survey that should still appear in the "all" availability filter.
        $feedSurvey = $owner->surveys()->create([
            'title' => 'Campus access study',
            'description' => 'A closed survey included by the all-availability filter.',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'status' => 'approved',
            'is_closed' => true,
            'schema' => ['sections' => []],
        ]);

        // Create a pending survey that matches a search query.
        $matchingSurvey = $owner->surveys()->create([
            'title' => 'Library hours',
            'description' => 'Campus research for the semester.',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'status' => 'pending_review',
            'schema' => ['sections' => []],
        ]);

        // Create a rejected survey that should not match the search.
        $otherSurvey = $owner->surveys()->create([
            'title' => 'Dining preferences',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'status' => 'rejected',
            'schema' => ['sections' => []],
        ]);

        // Verify the student feed correctly searches titles/descriptions and includes closed surveys.
        $this->actingAs($student)
            ->get(route('surveys.index', [
                'search' => 'campus',
                'status' => 'all',
                'availability' => 'all',
            ]))
            ->assertOk()
            ->assertSee($feedSurvey->title);

        // Verify the owner inbox correctly filters by search and approval status.
        $this->actingAs($owner)
            ->get(route('inbox.my-surveys', [
                'search' => 'campus',
                'approval' => 'pending_review',
                'state' => 'all',
            ]))
            ->assertOk()
            ->assertSee($matchingSurvey->title)
            ->assertDontSee($otherSurvey->title);
    }

    public function test_an_answer_connects_the_feed_wallet_and_creators_results(): void
    {
        // Create an owner, a student, and a professor.
        $owner = User::factory()->create(['program' => 'BSIT', 'year_level' => 2, 'role' => 'user', 'status' => 'active']);
        $student = User::factory()->create(['program' => 'BSIT', 'year_level' => 3, 'role' => 'user', 'status' => 'active']);
        $professor = Professor::create(['name' => 'Test professor']);

        // Create an approved survey with one required short-answer question.
        $survey = $owner->surveys()->create([
            'title' => 'Library hours',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'status' => 'approved',
            'schema' => ['sections' => [[
                'id' => 'library',
                'title' => 'Library use',
                'questions' => [['id' => 'visit', 'type' => 'short_answer', 'label' => 'When do you visit?', 'required' => true]],
            ]]],
        ]);

        // Verify the student can view the survey in the feed and answer it.
        $this->actingAs($student);
        $this->get(route('surveys.index'))->assertOk()->assertSee($survey->title);
        $this->get(route('surveys.show', $survey))->assertOk()->assertSee('answers_json');

        // Submit a response and verify the redirect.
        $this->post(route('responses.store', $survey), ['answers_json' => json_encode(['visit' => 'Afternoons'])])
            ->assertRedirect(route('surveys.index'));

        // Verify the answered survey is removed from the student's feed.
        $this->actingAs($student->fresh());
        $this->get(route('surveys.index'))->assertOk()->assertDontSee($survey->title);

        // Verify the student can redeem points with the professor.
        $this->get(route('inbox.wallet'))->assertOk()->assertSee($professor->name);
        $this->post(route('wallet.redeem'), ['professor_id' => $professor->id, 'points' => 1])->assertRedirect();
        $this->assertSame(0, $student->fresh()->wallet_balance);

        // Verify the wallet shows the redemption transaction.
        $this->get(route('inbox.wallet'))
            ->assertOk()
            ->assertSee('Redeemed with ' . $professor->name);

        // Verify the student can access settings.
        $this->get(route('settings.edit'))->assertOk();

        // Verify the owner can view their own survey, results, and edit page.
        $this->actingAs($owner);
        $this->get(route('surveys.index'))->assertOk()->assertDontSee($survey->title);
        $this->get(route('inbox.my-surveys'))->assertOk()->assertSee($survey->title);
        $this->get(route('surveys.results', $survey))->assertOk()->assertSee('Afternoons');
        $this->get(route('surveys.edit', $survey))->assertOk()->assertSee('schema_json');
        $this->get(route('surveys.create'))->assertOk()->assertSee('schema_json');
    }
}
