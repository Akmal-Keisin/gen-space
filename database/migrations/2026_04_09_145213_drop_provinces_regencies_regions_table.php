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
            $table->dropForeign(['province_id']);
            $table->dropColumn('province_id');

            $table->dropForeign(['regency_id']);
            $table->dropColumn('regency_id');

            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');

            $table->dropForeign(['village_id']);
            $table->dropColumn('village_id');

            $table->dropForeign(['group_id']);
            $table->dropColumn('group_id');
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');
        });

        Schema::dropIfExists('regions');
        Schema::dropIfExists('regencies');
        Schema::dropIfExists('provinces');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();
            $table->string('province');
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('regencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('province_id')->constrained('provinces')->onDelete('cascade');
            $table->string('regency');
            $table->enum('type', ['Kota', 'Kabupaten']);
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regency_id')->constrained('regencies')->onDelete('cascade');
            $table->string('name');
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->foreignId('region_id')->constrained('regions')->onDelete('cascade');
        });

        Schema::table('user_foreigner_data', function (Blueprint $table) {
            $table->foreignId('province_id')->nullable()->constrained('provinces')->nullOnDelete();
            $table->foreignId('regency_id')->nullable()->constrained('regencies')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('village_id')->nullable()->constrained('villages')->nullOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
        });
    }
};
