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
        Schema::table('user_foreigner_data', function (Blueprint $table) {
            $table->string('province')->nullable();
            $table->string('regency')->nullable();
            $table->string('region')->nullable();
            $table->string('village')->nullable();
            $table->string('group')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_foreigner_data', function (Blueprint $table) {
            $table->dropColumn('province');
            $table->dropColumn('regency');
            $table->dropColumn('region');
            $table->dropColumn('village');
            $table->dropColumn('group');
        });
    }
};
