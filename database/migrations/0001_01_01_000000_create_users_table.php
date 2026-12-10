<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create the main users table.
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Unique student ID, nullable for admins and professors.
            $table->string('student_id')->nullable()->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('program');
            $table->unsignedTinyInteger('year_level')->nullable();
            // Role defaults to a standard user.
            $table->string('role')->default('user');
            // Status defaults to pending until admin approval.
            $table->string('status')->default('pending');
            $table->integer('wallet_balance')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        // Create the table for storing password reset tokens.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Create the table for storing active user sessions.
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the tables in reverse order of creation.
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
