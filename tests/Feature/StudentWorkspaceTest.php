<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_answer_connects_the_feed_wallet_and_creators_results(): void
    {
        $owner = User::factory()->create(['program' => 'BSIT', 'year_level' => 2, 'status' => 'active']);
        $student = User::factory()->create(['program' => 'BSIT', 'year_level' => 3, 'status' => 'active']);
        $professor = Professor::create(['name' => 'Test professor']);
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

        $this->actingAs($student);
        $this->get(route('surveys.index'))->assertOk()->assertSee($survey->title);
        $this->get(route('surveys.show', $survey))->assertOk()->assertSee('answers_json');
        $this->post(route('responses.store', $survey), ['answers_json' => json_encode(['visit' => 'Afternoons'])])
            ->assertRedirect(route('surveys.index'));
        $this->actingAs($student->fresh());
        $this->get(route('surveys.index'))->assertOk()->assertDontSee($survey->title);
        $this->get(route('inbox.wallet'))->assertOk()->assertSee($professor->name);
        $this->post(route('wallet.redeem'), ['professor_id' => $professor->id, 'points' => 1])->assertRedirect();
        $this->assertSame(0, $student->fresh()->wallet_balance);
        $this->get(route('settings.edit'))->assertOk();

        $this->actingAs($owner);
        $this->get(route('surveys.index'))->assertOk()->assertDontSee($survey->title);
        $this->get(route('inbox.my-surveys'))->assertOk()->assertSee($survey->title);
        $this->get(route('surveys.results', $survey))->assertOk()->assertSee('Afternoons');
        $this->get(route('surveys.edit', $survey))->assertOk()->assertSee('schema_json');
        $this->get(route('surveys.create'))->assertOk()->assertSee('schema_json');
    }
}
