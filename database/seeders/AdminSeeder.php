<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Restrict this seeder to local and testing environments to prevent accidental production use.
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('AdminSeeder is restricted to local and testing environments.');
        }

        // Generate a secure random password without symbols.
        $password = Str::password(28, symbols: false);

        // Create the demo admin account if it does not already exist.
        $admin = User::firstOrCreate(
            ['email' => 'admin@pupcurvey.test'],
            [
                'name' => 'PUPCurvey Demo Admin',
                'student_id' => null,
                'password' => $password,
                'program' => 'ADMIN',
                'year_level' => null,
                'role' => 'super_admin',
                'status' => 'active',
                'wallet_balance' => 0,
                'is_demo' => true,
            ],
        );

        // Prevent overwriting an existing non-demo account with the reserved demo email.
        if (! $admin->is_demo || $admin->role !== 'super_admin') {
            throw new RuntimeException('The demo administrator email is already assigned to a non-demo account.');
        }

        // Print the generated credentials to the console when running outside of unit tests.
        if ($admin->wasRecentlyCreated && $this->command && ! app()->runningUnitTests()) {
            $this->command->getOutput()->writeln([
                '<info>Demo administrator account created</info>',
                'Email: admin@pupcurvey.test',
                'Initial password: ' . $password,
                '',
            ]);
        }
    }
}
