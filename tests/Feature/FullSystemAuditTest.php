<?php

namespace Tests\Feature;

use App\Models\Professor;
use App\Models\Response;
use App\Models\Survey;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Notifications\PointsEarnedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FullSystemAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_based_get_routes_render_without_server_errors(): void
    {
        [$admin, $professorUser, $professor, $student, $pendingStudent, $survey, $answerableSurvey] = $this->makeAuditData();

        foreach ([
            'users' => ['last_login_at', 'is_demo'],
            'professors' => ['user_id'],
            'wallet_transactions' => ['verified_at'],
        ] as $table => $columns) {
            foreach ($columns as $column) {
                $this->assertTrue(Schema::hasColumn($table, $column), "Missing {$table}.{$column}");
            }
        }
        $this->assertTrue(Schema::hasTable('notifications'));

        foreach ([
            '/',
            '/login',
            '/register',
            '/forgot-password',
            '/reset-password/audit-token',
            '/admin/login',
            '/admin/password-reset/request',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->actingAs($admin);
        foreach ([
            '/admin',
            '/admin/users',
            '/admin/users/'.$student->id.'/edit',
            '/admin/pending-users',
            '/admin/professors',
            '/admin/professors/create',
            '/admin/professors/'.$professor->id.'/edit',
            '/admin/survey-reviews',
            '/admin/wallet-transactions',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->actingAs($professorUser);
        foreach ([
            route('professor.dashboard'),
            route('professor.surveys.index'),
            route('professor.surveys.show', $answerableSurvey),
            route('notifications.index'),
            route('settings.edit'),
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->actingAs($student);
        $this->get(route('dashboard'))->assertRedirect(route('surveys.index'));
        foreach ([
            route('surveys.index'),
            route('inbox.my-surveys'),
            route('inbox.wallet'),
            route('notifications.index'),
            route('settings.edit'),
            route('surveys.show', $answerableSurvey),
            route('surveys.results', $survey),
            route('surveys.export-csv', $survey),
            route('surveys.create'),
            route('surveys.edit', $survey),
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->actingAs($pendingStudent)
            ->get(route('verification.pending'))
            ->assertOk();
    }

    public function test_login_and_core_post_patch_delete_actions_complete_without_server_errors(): void
    {
        [$admin, $professorUser, $professor, $student, , $survey, $answerableSurvey] = $this->makeAuditData();

        foreach ([$admin, $professorUser, $student] as $user) {
            $this->post(route('login'), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect();
            $this->assertAuthenticatedAs($user);
            $this->post(route('logout'))->assertRedirect();
        }

        $this->actingAs($student);

        $this->post(route('responses.store', $answerableSurvey), [
            'answers_json' => json_encode(['q1' => 'Yes']),
        ])->assertRedirect(route('surveys.index'));

        $this->post(route('surveys.store'), [
            'title' => 'HTTP audit submission',
            'description' => 'Smoke test survey.',
            'target_programs' => ['BSIT'],
            'target_year_levels' => ['3'],
            'schema_json' => json_encode(['sections' => []]),
            'target_respondents' => null,
            'deadline_at' => null,
            'shuffle_questions' => '0',
            'collect_respondent_info' => '0',
        ])->assertRedirect(route('inbox.my-surveys'));

        $this->patch(route('surveys.update', $survey), [
            'title' => $survey->title,
            'description' => 'Updated from the audit.',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'schema_json' => json_encode($survey->schema),
            'target_respondents' => null,
            'deadline_at' => null,
            'shuffle_questions' => '0',
            'collect_respondent_info' => '0',
        ])->assertRedirect(route('inbox.my-surveys'));

        $this->patch(route('surveys.toggle-close', $survey))->assertRedirect();

        $this->post(route('wallet.redeem'), [
            'professor_id' => $professor->id,
            'points' => 1,
        ])->assertRedirect();

        $redemption = WalletTransaction::query()
            ->where('user_id', $student->id)
            ->where('professor_id', $professor->id)
            ->where('type', 'prof_redemption')
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($professorUser)
            ->post(route('professor.redemptions.verify', $redemption))
            ->assertRedirect();
        $this->assertNotNull($redemption->fresh()->verified_at);

        $notification = $student->unreadNotifications()->firstOrFail();
        $this->actingAs($student)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);

        $this->post(route('notifications.read-all'))->assertRedirect();

        $this->delete(route('surveys.destroy', $survey))->assertForbidden();

        $deletableSurvey = $this->makeSurvey($student, 'Survey safe to delete');
        $this->delete(route('surveys.destroy', $deletableSurvey))
            ->assertRedirect(route('inbox.my-surveys'));
        $this->assertDatabaseMissing('surveys', ['id' => $deletableSurvey->id]);

        $this->assertDatabaseHas('responses', [
            'survey_id' => $answerableSurvey->id,
            'user_id' => $student->id,
        ]);
    }

    /** @return array{User, User, Professor, User, User, Survey, Survey} */
    private function makeAuditData(): array
    {
        $admin = User::factory()->create([
            'name' => 'Audit Super Admin',
            'email' => 'audit-admin@example.test',
            'password' => 'password',
            'program' => 'ADMIN',
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $professorUser = User::factory()->create([
            'name' => 'Audit Professor',
            'email' => 'audit-professor@example.test',
            'password' => 'password',
            'program' => null,
            'year_level' => null,
            'role' => 'professor',
            'status' => 'active',
        ]);
        $professor = Professor::create([
            'user_id' => $professorUser->id,
            'name' => $professorUser->name,
            'is_active' => true,
        ]);

        $student = User::factory()->create([
            'name' => 'Audit Student',
            'email' => 'audit-student@example.test',
            'password' => 'password',
            'program' => 'BSIT',
            'year_level' => 3,
            'role' => 'user',
            'status' => 'active',
            'wallet_balance' => 8,
        ]);
        $pendingStudent = User::factory()->create([
            'name' => 'Audit Pending Student',
            'email' => 'audit-pending@example.test',
            'password' => 'password',
            'program' => 'BSIT',
            'year_level' => 1,
            'role' => 'user',
            'status' => 'pending',
        ]);

        $survey = $this->makeSurvey($student, 'Student owned survey');
        $respondent = User::factory()->create([
            'program' => 'BTLED',
            'year_level' => 2,
            'role' => 'user',
            'status' => 'active',
        ]);
        Response::create([
            'survey_id' => $survey->id,
            'user_id' => $respondent->id,
            'answers' => ['q1' => 'No'],
        ]);

        WalletTransaction::create([
            'user_id' => $student->id,
            'professor_id' => $professor->id,
            'type' => 'prof_redemption',
            'amount' => -1,
            'description' => 'Smoke test redemption',
        ]);

        $student->notify(new PointsEarnedNotification($survey->title));

        $surveyOwner = User::factory()->create([
            'program' => 'BTLED',
            'year_level' => 2,
            'role' => 'user',
            'status' => 'active',
        ]);
        $answerableSurvey = $this->makeSurvey($surveyOwner, 'Survey for student response');

        return [$admin, $professorUser, $professor, $student, $pendingStudent, $survey, $answerableSurvey];
    }

    private function makeSurvey(User $owner, string $title): Survey
    {
        return Survey::create([
            'user_id' => $owner->id,
            'title' => $title,
            'description' => 'Survey used by the full system smoke test.',
            'target_programs' => ['ALL'],
            'target_year_levels' => ['ALL'],
            'schema' => [
                'sections' => [[
                    'id' => 'section-1',
                    'title' => 'Questions',
                    'questions' => [[
                        'id' => 'q1',
                        'type' => 'multiple_choice',
                        'label' => 'Audit question?',
                        'required' => true,
                        'options' => ['Yes', 'No'],
                    ]],
                ]],
            ],
            'status' => 'approved',
            'is_closed' => false,
            'is_demo' => false,
        ]);
    }
}
