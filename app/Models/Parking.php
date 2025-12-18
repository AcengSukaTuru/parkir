<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $fillable = [
        'vehicle_plate',
        'entry_time',
        'exit_time',
        'fee',
        'spot_number',
        'status',
    ];
}
