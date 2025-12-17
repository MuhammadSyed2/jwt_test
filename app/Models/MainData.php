<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainData extends Model
{
    //
    protected $fillable = [
        'row_identifier',
        'table1_info_id',
        'table2_info_id',
        'table3_info_id',
        'table4_info_id',
        'table5_info_id',
        'table6_info_id'
    ];

    protected $guarded = [];
}
