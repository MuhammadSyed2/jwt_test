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
        Schema::create('table5_infos', function (Blueprint $table) {
            $table->id();
            // $table->string('csv_pk_value')->unique(); // original csv pk
            $table->uuid('row_identifier')->index();
            // 5th 50 columns
            $table->string('column_gs')->nullable();
            $table->string('column_gt')->nullable();
            $table->string('column_gu')->nullable();
            $table->string('column_gv')->nullable();
            $table->string('column_gw')->nullable();
            $table->string('column_gx')->nullable();
            $table->string('column_gy')->nullable();
            $table->string('column_gz')->nullable();
            $table->string('column_ha')->nullable();
            $table->string('column_hb')->nullable();
            $table->string('column_hc')->nullable();
            $table->string('column_hd')->nullable();
            $table->string('column_he')->nullable();
            $table->string('column_hf')->nullable();
            $table->string('column_hg')->nullable();
            $table->string('column_hh')->nullable();
            $table->string('column_hi')->nullable();
            $table->string('column_hj')->nullable();
            $table->string('column_hk')->nullable();
            $table->string('column_hl')->nullable();
            $table->string('column_hm')->nullable();
            $table->string('column_hn')->nullable();
            $table->string('column_ho')->nullable();
            $table->string('column_hp')->nullable();
            $table->string('column_hq')->nullable();
            $table->string('column_hr')->nullable();
            $table->string('column_hs')->nullable();
            $table->string('column_ht')->nullable();
            $table->string('column_hu')->nullable();
            $table->string('column_hv')->nullable();
            $table->string('column_hw')->nullable();
            $table->string('column_hx')->nullable();
            $table->string('column_hy')->nullable();
            $table->string('column_hz')->nullable();
            $table->string('column_ia')->nullable();
            $table->string('column_ib')->nullable();
            $table->string('column_ic')->nullable();
            $table->string('column_id')->nullable();
            $table->string('column_ie')->nullable();
            $table->string('column_if')->nullable();
            $table->string('column_ig')->nullable();
            $table->string('column_ih')->nullable();
            $table->string('column_ii')->nullable();
            $table->string('column_ij')->nullable();
            $table->string('column_ik')->nullable();
            $table->string('column_il')->nullable();
            $table->string('column_im')->nullable();
            $table->string('column_in')->nullable();
            $table->string('column_io')->nullable();
            $table->string('column_ip')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table5_infos');
    }
};
