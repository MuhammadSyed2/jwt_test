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
        Schema::create('table6_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 6th 29 columns
            $table->string('column_iq')->nullable();
            $table->string('column_ir')->nullable();
            $table->string('column_is')->nullable();
            $table->string('column_it')->nullable();
            $table->string('column_iu')->nullable();
            $table->string('column_iv')->nullable();
            $table->string('column_iw')->nullable();
            $table->string('column_ix')->nullable();
            $table->string('column_iy')->nullable();
            $table->string('column_iz')->nullable();
            $table->string('column_ja')->nullable();
            $table->string('column_jb')->nullable();
            $table->string('column_jc')->nullable();
            $table->string('column_jd')->nullable();
            $table->string('column_je')->nullable();
            $table->string('column_jf')->nullable();
            $table->string('column_jg')->nullable();
            $table->string('column_jh')->nullable();
            $table->string('column_ji')->nullable();
            $table->string('column_jj')->nullable();
            $table->string('column_jk')->nullable();
            $table->string('column_jl')->nullable();
            $table->string('column_jm')->nullable();
            $table->string('column_jn')->nullable();
            $table->string('column_jo')->nullable();
            $table->string('column_jp')->nullable();
            $table->string('column_jq')->nullable();
            $table->string('column_jr')->nullable();
            $table->string('column_js')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table6_infos');
    }
};
