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
            $table->string('name');
            $table->date('date');
            $table->time('clock_in');
            $table->time('clock_in_range_start');
            $table->time('clock_in_range_end');
            $table->time('clock_out');
            $table->time('clock_out_range_start');
            $table->time('clock_out_range_end');
            $table->jsonb('user_categories');
            $table->timestampsTz();
            $table->softDeletesTz();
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
