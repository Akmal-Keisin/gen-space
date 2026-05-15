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
        Schema::table('users', function (Blueprint $table) {
            // Ensure the column exists and add foreign key constraint to groups with cascade on delete
            if (! Schema::hasColumn('users', 'group_id')) {
                $table->foreignId('group_id')->nullable()->index();
            }
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the foreign key if exists
            try {
                $table->dropForeign(['group_id']);
            } catch (Throwable $e) {
                // ignore if it doesn't exist
            }
        });
    }
};
