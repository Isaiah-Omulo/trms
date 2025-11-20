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
        Schema::table('requests', function (Blueprint $table) {
            // To store the main category (Student, Dean, Other, etc.)
            $table->string('applying_as')->after('user_id')->nullable();

            // To store the custom value if 'Other' is selected
            $table->string('applying_as_other')->after('applying_as')->nullable();

            // To store the path to the uploaded supporting document for students
            $table->string('supporting_document_path')->after('applying_as_other')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['applying_as', 'applying_as_other', 'supporting_document_path']);
        });
    }

};
