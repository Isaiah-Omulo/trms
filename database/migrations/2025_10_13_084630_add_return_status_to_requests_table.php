<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->enum('return_status', ['not_processed', 'yes', 'no'])
                  ->default('not_processed')
                  ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn('return_status');
        });
    }
};
