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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();

            // Link the requesting user (department/office)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Unique request code
            $table->string('request_code')->unique();

            // Request details
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('venue');
            $table->date('event_date');  // ✅ Use date for clarity
            $table->time('event_time');

            // Request status
            $table->enum('status', [
                'Pending',
                'Approved',
                'Scheduled',
                'Completed',
                'Rejected',
            ])->default('Pending');

            // Link approver (Head of Section)
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Link supervisor (Head Supervisor)
            $table->foreignId('supervised_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Scheduling & remarks
            $table->dateTime('schedule_date')->nullable();
            $table->text('remarks')->nullable();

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
        Schema::dropIfExists('requests');
    }
};
