<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');

            $roleColumn = DB::selectOne(<<<'SQL'
                SELECT data_type
                FROM information_schema.columns
                WHERE table_schema = current_schema()
                  AND table_name = 'users'
                  AND column_name = 'role'
            SQL);

            if ($roleColumn?->data_type === 'USER-DEFINED') {
                DB::statement('ALTER TABLE users ALTER COLUMN role DROP DEFAULT');
                DB::statement('ALTER TABLE users ALTER COLUMN role TYPE varchar(255) USING role::text');
                DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'user'");
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable()->change();
            $table->string('program')->nullable()->change();
            $table->unsignedTinyInteger('year_level')->nullable()->change();
        });

        Schema::table('professors', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->timestamp('verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('professors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn('verified_at');
        });

        // Keep the widened nullable user profile fields to avoid data loss for
        // professor accounts created while this migration was active.
    }
};
