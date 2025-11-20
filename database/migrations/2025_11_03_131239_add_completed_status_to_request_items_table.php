<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('request_items', function (Blueprint $table) {
            // Modify the 'status' column to add 'Completed' to the ENUM list
            $table->enum('status', [
                'Pending',
                'Provided',
                'Not Available',
                'Rejected',
                'Returned',
                'Completed' // <-- New value added here
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('request_items', function (Blueprint $table) {
            // Revert the 'status' column to its original state without 'Completed'
            $table->enum('status', [
                'Pending',
                'Provided',
                'Not Available',
                'Rejected',
                'Returned'
            ])->change();
        });
    }
};