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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            // Name of the schedule
            $table->string('title');
            // Longer text about the schedule
            $table->text('description');
            // When it starts and ends
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            // Status code: A (Active), C (Completed), H (On hold) or X (Cancelled)
            $table->string('status');
            // The user who owns the schedule
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
