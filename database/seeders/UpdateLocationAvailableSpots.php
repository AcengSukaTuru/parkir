<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateLocationAvailableSpots extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::all()->each(function ($location) {
            $location->update([
                'available_motorcycle' => $location->max_motorcycle,
                'available_car' => $location->max_car,
                'available_truck_bus_other' => $location->max_truck_bus_other,
            ]);
        });
    }
}
