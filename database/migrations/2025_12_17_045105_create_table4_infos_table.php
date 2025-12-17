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
        Schema::create('table4_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 4th 50 columns
            $table->string('column_eu')->nullable();
            $table->string('column_ev')->nullable();
            $table->string('column_ew')->nullable();
            $table->string('column_ex')->nullable();
            $table->string('column_ey')->nullable();
            $table->string('column_ez')->nullable();
            $table->string('column_fa')->nullable();
            $table->string('column_fb')->nullable();
            $table->string('column_fc')->nullable();
            $table->string('column_fd')->nullable();
            $table->string('column_fe')->nullable();
            $table->string('column_ff')->nullable();
            $table->string('column_fg')->nullable();
            $table->string('column_fh')->nullable();
            $table->string('column_fi')->nullable();
            $table->string('column_fj')->nullable();
            $table->string('column_fk')->nullable();
            $table->string('column_fl')->nullable();
            $table->string('column_fm')->nullable();
            $table->string('column_fn')->nullable();
            $table->string('column_fo')->nullable();
            $table->string('column_fp')->nullable();
            $table->string('column_fq')->nullable();
            $table->string('column_fr')->nullable();
            $table->string('column_fs')->nullable();
            $table->string('column_ft')->nullable();
            $table->string('column_fu')->nullable();
            $table->string('column_fv')->nullable();
            $table->string('column_fw')->nullable();
            $table->string('column_fx')->nullable();
            $table->string('column_fy')->nullable();
            $table->string('column_fz')->nullable();
            $table->string('column_ga')->nullable();
            $table->string('column_gb')->nullable();
            $table->string('column_gc')->nullable();
            $table->string('column_gd')->nullable();
            $table->string('column_ge')->nullable();
            $table->string('column_gf')->nullable();
            $table->string('column_gg')->nullable();
            $table->string('column_gh')->nullable();
            $table->string('column_gi')->nullable();
            $table->string('column_gj')->nullable();
            $table->string('column_gk')->nullable();
            $table->string('column_gl')->nullable();
            $table->string('column_gm')->nullable();
            $table->string('column_gn')->nullable();
            $table->string('column_go')->nullable();
            $table->string('column_gp')->nullable();
            $table->string('column_gq')->nullable();
            $table->string('column_gr')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table4_infos');
    }
};
