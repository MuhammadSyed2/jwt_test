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
        Schema::create('table1_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 1st 50 columns
            $table->string('column_a')->nullable();
            $table->string('column_b')->nullable();
            $table->string('column_c')->nullable();
            $table->string('column_d')->nullable();
            $table->string('column_e')->nullable();
            $table->string('column_f')->nullable();
            $table->string('column_g')->nullable();
            $table->string('column_h')->nullable();
            $table->string('column_i')->nullable();
            $table->string('column_j')->nullable();
            $table->string('column_k')->nullable();
            $table->string('column_l')->nullable();
            $table->string('column_m')->nullable();
            $table->string('column_n')->nullable();
            $table->string('column_o')->nullable();
            $table->string('column_p')->nullable();
            $table->string('column_q')->nullable();
            $table->string('column_r')->nullable();
            $table->string('column_s')->nullable();
            $table->string('column_t')->nullable();
            $table->string('column_u')->nullable();
            $table->string('column_v')->nullable();
            $table->string('column_w')->nullable();
            $table->string('column_x')->nullable();
            $table->string('column_y')->nullable();
            $table->string('column_z')->nullable();
            $table->string('column_aa')->nullable();
            $table->string('column_ab')->nullable();
            $table->string('column_ac')->nullable();
            $table->string('column_ad')->nullable();
            $table->string('column_ae')->nullable();
            $table->string('column_af')->nullable();
            $table->string('column_ag')->nullable();
            $table->string('column_ah')->nullable();
            $table->string('column_ai')->nullable();
            $table->string('column_aj')->nullable();
            $table->string('column_ak')->nullable();
            $table->string('column_al')->nullable();
            $table->string('column_am')->nullable();
            $table->string('column_an')->nullable();
            $table->string('column_ao')->nullable();
            $table->string('column_ap')->nullable();
            $table->string('column_aq')->nullable();
            $table->string('column_ar')->nullable();
            $table->string('column_as')->nullable();
            $table->string('column_at')->nullable();
            $table->string('column_au')->nullable();
            $table->string('column_av')->nullable();
            $table->string('column_aw')->nullable();
            $table->string('column_ax')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table1_infos');
    }
};
