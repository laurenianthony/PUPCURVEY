<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Handle PostgreSQL-specific schema changes for the role column.
        if (DB::getDriverName() === 'pgsql') {
            // Drop any existing check constraint on the role column.
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');

            // Check if the role column is currently defined as a custom enum type.
            $roleColumn = DB::selectOne(<<<'SQL'
                SELECT data_type
                FROM information_schema.columns
                WHERE table_schema = current_schema()
                  AND table_name = 'users'
                  AND column_name = 'role'
            SQL);

            // Convert the enum type back to a standard string column to support new roles.
            if ($roleColumn?->data_type === 'USER-DEFINED') {
                DB::statement('ALTER TABLE users ALTER COLUMN role DROP DEFAULT');
                DB::statement('ALTER TABLE users ALTER COLUMN role TYPE varchar(255) USING role::text');
                DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'user'");
            }
        }

        // Make specific user profile fields nullable to accommodate non-student accounts.
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable()->change();
            $table->string('program')->nullable()->change();
            $table->unsignedTinyInteger('year_level')->nullable()->change();
        });

        // Link professor records to a user account, nullifying the reference if the user is deleted.
        Schema::table('professors', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });

        // Add a timestamp to track when a wallet redemption was verified.
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->timestamp('verified_at')->nullable();
        });
    }

    public function down(): void
    {
        // Remove the foreign key linking professors to users.
        Schema::table('professors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        // Remove the verification timestamp from wallet transactions.
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn('verified_at');
        });

        // Keep the widened nullable user profile fields to avoid data loss for
        // professor accounts created while this migration was active.
    }
};
