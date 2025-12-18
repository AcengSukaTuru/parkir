<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'vehicle_plate',
        'location',
        'entry_time',
        'exit_time',
        'amount',
        'status',
        'vehicle_type',
        'vehicle_type_id',
    ];
}
