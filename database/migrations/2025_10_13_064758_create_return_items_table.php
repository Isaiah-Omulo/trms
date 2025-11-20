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
        Schema::create('return_items', function (Blueprint $table) {
            $table->id();

            // Foreign key to returns table
            $table->foreignId('return_id')
                  ->constrained('returns')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Foreign key to request_items table
            $table->foreignId('request_item_id')
                  ->constrained('request_items')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Asset condition upon return
            $table->string('condition')->default('Good');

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
        Schema::dropIfExists('return_items');
    }
};
