<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_education_college', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unique('user_id');

            $table->string('name')->nullable();
            $table->string('faculty')->nullable();
            $table->string('study_program')->nullable();
            $table->unsignedSmallInteger('year_entered')->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->enum('status', ['enrolled', 'leave', 'graduated', 'dropped'])->nullable();

            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_education_college');
    }
};
