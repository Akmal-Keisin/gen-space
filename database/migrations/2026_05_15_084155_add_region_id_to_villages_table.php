<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Wipe existing villages to ensure strictly required region_id
        // Using cascade to handle dependent records like groups and users
        DB::statement('TRUNCATE villages CASCADE');

        Schema::table('villages', function (Blueprint $table) {
            $table->foreignId('region_id')->after('id')->constrained('regions')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('villages', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');
        });
    }
};
