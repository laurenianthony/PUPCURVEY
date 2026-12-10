<?php

namespace App\Filament\Resources\ProfessorResource\Pages;

use App\Filament\Resources\ProfessorResource;
use App\Models\Professor;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateProfessor extends CreateRecord
{
    // Bind this page to the ProfessorResource class.
    protected static string $resource = ProfessorResource::class;

    // Override the default record creation to simultaneously create a user account.
    protected function handleRecordCreation(array $data): Model
    {
        // Wrap the user and professor creation in a database transaction to ensure both succeed or fail together.
        return DB::transaction(function () use ($data): Professor {
            // Generate the associated user account for login credentials.
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['account_email'],
                'password' => $data['account_password'],
                'role' => 'professor',
                'status' => 'active',
                'wallet_balance' => 0,
            ]);

            // Remove temporary account fields before creating the professor record.
            unset($data['account_email'], $data['account_password'], $data['account_password_confirmation']);

            // Create the professor record and link it to the generated user account.
            return Professor::create([...$data, 'user_id' => $user->id]);
        });
    }
}
