<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the table for storing survey responses.
        Schema::create('responses', function (Blueprint $table) {
            $table->id();
            // Link the response to its survey and user, cascading deletes to prevent orphaned records.
            $table->foreignId('survey_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Store the submitted answers as a JSONB column.
            $table->jsonb('answers');
            $table->timestamps();
            // Enforce that each user can only submit one response per survey.
            $table->unique(['survey_id', 'user_id']);
        });
    }

    public function down(): void
    {
        // Drop the responses table.
        Schema::dropIfExists('responses');
    }
};
