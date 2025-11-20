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
        // Define the full list of ENUM values, including the new one
        $newStatusList = "'Pending', 'Approved', 'Partial Approval', 'Scheduled', 'Completed', 'Rejected'";

        // Use a raw DB statement to modify the column
        DB::statement("ALTER TABLE requests MODIFY COLUMN status ENUM({$newStatusList}) NOT NULL DEFAULT 'Pending'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Define the original list of ENUM values, without the new one
        $oldStatusList = "'Pending', 'Approved', 'Scheduled', 'Completed', 'Rejected'";

        // Revert the column to its original state
        DB::statement("ALTER TABLE requests MODIFY COLUMN status ENUM({$oldStatusList}) NOT NULL DEFAULT 'Pending'");
    }
    
};
