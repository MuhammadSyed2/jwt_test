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
        Schema::create('main_data', function (Blueprint $table) {
            $table->id();
            // $table->string('original_csv_pk')->unique(); // This column stores the common identifier from the CSV
            $table->uuid('row_identifier')->unique(); // The primary "glue"

            $table->foreignId('table1_info_id')->constrained('table1_infos')->onDelete('cascade');
            $table->foreignId('table2_info_id')->constrained('table2_infos')->onDelete('cascade');
            $table->foreignId('table3_info_id')->constrained('table3_infos')->onDelete('cascade')->nullable();
            $table->foreignId('table4_info_id')->constrained('table4_infos')->onDelete('cascade')->nullable();
            $table->foreignId('table5_info_id')->constrained('table5_infos')->onDelete('cascade')->nullable();
            $table->foreignId('table6_info_id')->constrained('table6_infos')->onDelete('cascade')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_data');
    }
};
