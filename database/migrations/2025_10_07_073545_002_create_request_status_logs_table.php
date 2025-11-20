<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_status_logs', function (Blueprint $table) {
            $table->id();

            // Foreign key to requests
            $table->foreignId('request_id')
                  ->constrained('requests')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Foreign key to users (user who made the change)
            $table->foreignId('changed_by')
                  ->constrained('users')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Status tracking fields
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->string('remarks')->nullable();

            // Automatic timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request_status_logs');
    }
};
