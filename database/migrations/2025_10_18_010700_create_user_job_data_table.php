<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_job_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unique('user_id');

            $table->enum('employment_status', ['working', 'open_to_work', 'not_working'])->nullable();
            $table->enum('employment_type', ['full_time', 'freelance', 'part_time', 'contract', 'volunteer', 'internship'])->nullable();
            $table->string('job_title')->nullable();
            $table->string('address')->nullable();

            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_job_data');
    }
};
