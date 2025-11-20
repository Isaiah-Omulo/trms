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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            // Links this specific asset to a type in the catalog (e.g., this is a "Projector").
            $table->foreignId('service_catalog_id')
                  ->constrained('service_catalogs')
                  ->onDelete('cascade');

            $table->string('asset_tag')->unique()->comment('A unique identifier like a serial number or PROJ-001');

            // The specific, granular status for this physical item.
            $table->enum('status', ['Available', 'In Use', 'Damaged', 'Lost', 'Under Maintenance'])
                  ->default('Available');

            $table->text('notes')->nullable()->comment('For damage reports, purchase date, etc.');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
