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
        Schema::table('admins', function (Blueprint $table) {
            $table->boolean('is_region_admin')->default(false);
            $table->unsignedBigInteger('manageable_id')->nullable();
            $table->string('manageable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('is_region_admin');
            $table->dropColumn('manageable_id');
            $table->dropColumn('manageable_type');
        });
    }
};
