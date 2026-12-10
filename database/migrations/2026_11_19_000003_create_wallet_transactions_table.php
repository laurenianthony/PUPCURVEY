<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the table for storing wallet transactions.
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            // Link the transaction to its user, cascading deletes to remove orphaned records.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Link to a professor if applicable, and nullify the reference if the professor is deleted.
            $table->foreignId('professor_id')->nullable()->constrained()->nullOnDelete();
            // Store the transaction type (e.g., survey_answer, prof_redemption, admin_adjustment).
            $table->string('type');
            // Store the point amount as a positive or negative integer.
            $table->integer('amount');
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop the wallet transactions table.
        Schema::dropIfExists('wallet_transactions');
    }
};
