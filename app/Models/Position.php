<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'device_id',
        'lat',
        'lng',
        'speed',
        'device_time',
    ];

    public $timestamps = false;
}
