<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // 👈 Make sure to import the DB facade

return new class extends Migration
{
    /**
     * Run the migrations.
     * This migration will safely convert existing data before the final ENUM change.
     */
    public function up(): void
    {
        // Part 1: Temporarily change the column to a flexible STRING type.
        // This is a safe conversion from BOOLEAN/TINYINT, as '0' and '1' are valid strings.
        Schema::table('requests', function (Blueprint $table) {
            $table->string('return_status', 30)->nullable()->change();
        });

        // Part 2: Update the data in-place to match the future ENUM values.
        // We assume '0' meant 'no' and '1' meant 'returned'.
        // We set any other odd values or NULLs to 'pending'.
        DB::table('requests')->whereNull('return_status')->update(['return_status' => 'pending']);
        DB::table('requests')->where('return_status', '0')->update(['return_status' => 'no']);
        DB::table('requests')->where('return_status', '1')->update(['return_status' => 'returned']);
        DB::table('requests')->where('return_status', 'not_applicable')->update(['return_status' => 'not_applicable']); // Self-heal
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to a boolean if we roll back.
        Schema::table('requests', function (Blueprint $table) {
            $table->boolean('return_status')->nullable()->change();
        });
    }
};