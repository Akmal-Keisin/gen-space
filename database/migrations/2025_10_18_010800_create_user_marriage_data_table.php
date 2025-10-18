<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_marriage_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unique('user_id');

            $table->enum('status', ['ready_to_marry', 'not_ready', 'open_to_guidance'])->nullable();
            $table->text('candidate_criteria')->nullable();
            $table->unsignedTinyInteger('target_marriage_age')->nullable();

            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_marriage_data');
    }
};
