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
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn([
                'clock_in_range_start',
                'clock_in_range_end',
                'clock_out_range_start',
                'clock_out_range_end',
            ]);
            $table->time('open_gate_at')->after('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('open_gate_at');
            $table->time('clock_in_range_start')->after('clock_in');
            $table->time('clock_in_range_end')->after('clock_in_range_start');
            $table->time('clock_out_range_start')->after('clock_out');
            $table->time('clock_out_range_end')->after('clock_out_range_start');
        });
    }
};
