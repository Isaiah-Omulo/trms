<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // In the new migration file
    public function up()
    {
        Schema::table('request_items', function (Blueprint $table) {
            // Add 'Returned' to the list of possible values
            $table->enum('status', ['Pending', 'Provided', 'Not Available', 'Rejected', 'Returned'])->default('Pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_items', function (Blueprint $table) {
            //
        });
    }
};
