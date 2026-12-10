<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the table for storing professor records.
        Schema::create('professors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Flag indicating whether the professor is currently active for redemptions.
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop the professors table.
        Schema::dropIfExists('professors');
    }
};
