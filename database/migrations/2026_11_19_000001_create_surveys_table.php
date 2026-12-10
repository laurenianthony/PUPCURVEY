<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the table for storing survey records.
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            // Link each survey to its creator and delete surveys if the creator is removed.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            // Store the target audience and question schema as JSONB columns.
            $table->jsonb('target_programs');
            $table->jsonb('target_year_levels');
            $table->jsonb('schema');
            $table->unsignedInteger('target_respondents')->nullable();
            $table->timestamp('deadline_at')->nullable();
            // Track whether the survey is manually closed or limits responses.
            $table->boolean('is_closed')->default(false);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('collect_respondent_info')->default(false);
            // Default status requires admin review before it goes live.
            $table->string('status')->default('pending_review');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop the surveys table.
        Schema::dropIfExists('surveys');
    }
};
