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
        Schema::create('table3_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 3rd 50 columns
            $table->string('column_cw')->nullable();
            $table->string('column_cx')->nullable();
            $table->string('column_cy')->nullable();
            $table->string('column_cz')->nullable();
            $table->string('column_da')->nullable();
            $table->string('column_db')->nullable();
            $table->string('column_dc')->nullable();
            $table->string('column_dd')->nullable();
            $table->string('column_de')->nullable();
            $table->string('column_df')->nullable();
            $table->string('column_dg')->nullable();
            $table->string('column_dh')->nullable();
            $table->string('column_di')->nullable();
            $table->string('column_dj')->nullable();
            $table->string('column_dk')->nullable();
            $table->string('column_dl')->nullable();
            $table->string('column_dm')->nullable();
            $table->string('column_dn')->nullable();
            $table->string('column_do')->nullable();
            $table->string('column_dp')->nullable();
            $table->string('column_dq')->nullable();
            $table->string('column_dr')->nullable();
            $table->string('column_ds')->nullable();
            $table->string('column_dt')->nullable();
            $table->string('column_du')->nullable();
            $table->string('column_dv')->nullable();
            $table->string('column_dw')->nullable();
            $table->string('column_dx')->nullable();
            $table->string('column_dy')->nullable();
            $table->string('column_dz')->nullable();
            $table->string('column_ea')->nullable();
            $table->string('column_eb')->nullable();
            $table->string('column_ec')->nullable();
            $table->string('column_ed')->nullable();
            $table->string('column_ee')->nullable();
            $table->string('column_ef')->nullable();
            $table->string('column_eg')->nullable();
            $table->string('column_eh')->nullable();
            $table->string('column_ei')->nullable();
            $table->string('column_ej')->nullable();
            $table->string('column_ek')->nullable();
            $table->string('column_el')->nullable();
            $table->string('column_em')->nullable();
            $table->string('column_en')->nullable();
            $table->string('column_eo')->nullable();
            $table->string('column_ep')->nullable();
            $table->string('column_eq')->nullable();
            $table->string('column_er')->nullable();
            $table->string('column_es')->nullable();
            $table->string('column_et')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table3_infos');
    }
};
