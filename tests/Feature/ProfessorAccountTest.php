<?php

namespace Tests\Feature;

use App\Filament\Resources\ProfessorResource\Pages\CreateProfessor;
use App\Models\Professor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfessorAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_administrator_can_create_a_linked_professor_login_account(): void
    {
        // Create an administrator to perform the action.
        $admin = User::factory()->create([
            'role' => 'admin',
            'program' => 'ADMIN',
            'status' => 'active',
        ]);

        // Set the active Filament panel for the test.
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        // Authenticate as the admin user.
        $this->actingAs($admin);

        // Simulate filling out and submitting the professor creation form.
        Livewire::test(CreateProfessor::class)
            ->fillForm([
                'name' => 'Professor Test',
                'is_active' => true,
                'account_email' => 'professor@example.test',
                'account_password' => 'PUPCurvey-professor-2026!',
                'account_password_confirmation' => 'PUPCurvey-professor-2026!',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        // Retrieve the newly created user and professor records.
        $professorUser = User::where('email', 'professor@example.test')->firstOrFail();
        $professor = Professor::where('user_id', $professorUser->id)->firstOrFail();

        // Assert the user account has the correct role and status.
        $this->assertSame('professor', $professorUser->role);
        $this->assertSame('active', $professorUser->status);

        // Assert the professor record is linked correctly.
        $this->assertSame('Professor Test', $professor->name);

        // Authenticate as the new professor and verify dashboard access.
        $this->actingAs($professorUser)
            ->get(route('professor.dashboard'))
            ->assertOk()
            ->assertViewHas('professor', $professor);
    }

    public function test_professor_login_fields_reject_duplicate_email_and_mismatched_passwords(): void
    {
        // Create an administrator to perform the action.
        $admin = User::factory()->create([
            'role' => 'admin',
            'program' => 'ADMIN',
            'status' => 'active',
        ]);

        // Create an existing user to trigger the duplicate email validation.
        User::factory()->create(['email' => 'existing-professor@example.test']);

        // Set the active Filament panel and authenticate as the admin.
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($admin);

        // Simulate submitting the form with invalid data.
        Livewire::test(CreateProfessor::class)
            ->fillForm([
                'name' => 'Professor Invalid',
                'is_active' => true,
                'account_email' => 'existing-professor@example.test',
                'account_password' => 'PUPCurvey-professor-2026!',
                'account_password_confirmation' => 'a-different-password',
            ])
            ->call('create')
            ->assertHasFormErrors(['account_email', 'account_password']);

        // Assert that no professor record was created.
        $this->assertDatabaseMissing('professors', ['name' => 'Professor Invalid']);
    }
}
