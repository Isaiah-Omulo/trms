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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('module')->index(); // e.g. 'requests', 'returns', 'services'
            $table->string('action'); // e.g. 'approve', 'create', 'view', 'items_approve'
            $table->string('permission_key')->unique(); // e.g. 'requests.approve'
            $table->string('description')->nullable(); // e.g. 'Allows user to approve requests'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
