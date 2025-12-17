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
        Schema::create('table2_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 2nd 50 columns
            $table->string('column_ay')->nullable();
            $table->string('column_az')->nullable();
            $table->string('column_ba')->nullable();
            $table->string('column_bb')->nullable();
            $table->string('column_bc')->nullable();
            $table->string('column_bd')->nullable();
            $table->string('column_be')->nullable();
            $table->string('column_bf')->nullable();
            $table->string('column_bg')->nullable();
            $table->string('column_bh')->nullable();
            $table->string('column_bi')->nullable();
            $table->string('column_bj')->nullable();
            $table->string('column_bk')->nullable();
            $table->string('column_bl')->nullable();
            $table->string('column_bm')->nullable();
            $table->string('column_bn')->nullable();
            $table->string('column_bo')->nullable();
            $table->string('column_bp')->nullable();
            $table->string('column_bq')->nullable();
            $table->string('column_br')->nullable();
            $table->string('column_bs')->nullable();
            $table->string('column_bt')->nullable();
            $table->string('column_bu')->nullable();
            $table->string('column_bv')->nullable();
            $table->string('column_bw')->nullable();
            $table->string('column_bx')->nullable();
            $table->string('column_by')->nullable();
            $table->string('column_bz')->nullable();
            $table->string('column_ca')->nullable();
            $table->string('column_cb')->nullable();
            $table->string('column_cc')->nullable();
            $table->string('column_cd')->nullable();
            $table->string('column_ce')->nullable();
            $table->string('column_cf')->nullable();
            $table->string('column_cg')->nullable();
            $table->string('column_ch')->nullable();
            $table->string('column_ci')->nullable();
            $table->string('column_cj')->nullable();
            $table->string('column_ck')->nullable();
            $table->string('column_cl')->nullable();
            $table->string('column_cm')->nullable();
            $table->string('column_cn')->nullable();
            $table->string('column_co')->nullable();
            $table->string('column_cp')->nullable();
            $table->string('column_cq')->nullable();
            $table->string('column_cr')->nullable();
            $table->string('column_cs')->nullable();
            $table->string('column_ct')->nullable();
            $table->string('column_cu')->nullable();
            $table->string('column_cv')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table2_infos');
    }
};
