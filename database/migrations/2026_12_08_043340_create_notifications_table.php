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
        // Create the table for storing user and admin database notifications.
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            // Create polymorphic columns to link the notification to its recipient.
            $table->morphs('notifiable');
            // Store the notification payload as JSON text.
            $table->text('data');
            // Track whether the notification has been read.
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the notifications table.
        Schema::dropIfExists('notifications');
    }
};
