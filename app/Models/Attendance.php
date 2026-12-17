<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{

    protected $fillable = [
        'name',
        'identity_number',
        'institution',
        'purpose',
        'visit_date',
        'check_in_time',
        'check_out_time',
    ];

}
