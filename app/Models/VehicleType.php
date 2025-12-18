<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    protected $fillable = [
        'vehicle_type',
        'first_hour_charges',
        'next_hourly_charges',
        'max_cost_per_day'
    ];
}
