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
        Schema::create('returns', function (Blueprint $table) {
            $table->id();

            // Foreign key to requests table
            $table->foreignId('request_id')
                  ->constrained('requests')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Foreign key to users (the person who returned)
            $table->foreignId('returned_by')
                  ->constrained('users')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Foreign key to users (the person who verified)
            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            // Date of return
            $table->date('return_date')->nullable();

            // Status (Pending, Verified, Rejected, etc.)
            $table->string('status')->default('Pending');

            // Optional remarks
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
