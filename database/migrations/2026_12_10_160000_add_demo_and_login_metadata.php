<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add login tracking and demo flags to the users table.
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_login_at')->nullable();
            $table->boolean('is_demo')->default(false);
        });

        // Add a demo flag to the surveys table to separate sample data from real records.
        Schema::table('surveys', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false);
        });
    }

    public function down(): void
    {
        // Remove the demo flag from the surveys table.
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });

        // Remove the login timestamp and demo flag from the users table.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_login_at', 'is_demo']);
        });
    }
};
