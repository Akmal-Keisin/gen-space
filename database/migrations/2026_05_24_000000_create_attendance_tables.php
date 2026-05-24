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
        // Drop the old simple attendances table if it exists
        Schema::dropIfExists('attendances');

        // Create the new Attendance session table
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->unique()->constrained('schedules')->onDelete('cascade');
            $table->jsonb('schedule_snapshot');
            $table->date('date');
            $table->timestamps();
        });

        // Create the pre-assigned attendees table
        Schema::create('attendance_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained('attendances')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, early, on-time, late
            $table->timestampTz('attended_at')->nullable();
            $table->timestampsTz();

            $table->unique(['attendance_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_users');
        Schema::dropIfExists('attendances');
    }
};
