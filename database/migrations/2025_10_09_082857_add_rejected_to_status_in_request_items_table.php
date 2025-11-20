<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("ALTER TABLE request_items MODIFY COLUMN status ENUM('Pending', 'Provided', 'Not Available', 'Rejected')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE request_items MODIFY COLUMN status ENUM('Pending', 'Provided', 'Not Available')");
    }
};
