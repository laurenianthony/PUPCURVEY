<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent running demo data seeders in production environments.
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DatabaseSeeder contains demo data and may only run in local or testing environments.');
        }

        // Execute the seeders in the required order to maintain relational integrity.
        $this->call([
            AdminSeeder::class,
            MockDataSeeder::class,
        ]);
    }
}
