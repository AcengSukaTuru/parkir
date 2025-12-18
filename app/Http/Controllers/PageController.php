<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Location;
use App\Models\VehicleType;

class PageController extends Controller
{
    public function location()
    {
        $locations = Location::all();
        return view('pages.location', compact('locations'));
    }

    public function transaction()
    {
        $transactions = Transaction::latest()->get();
        $locations = Location::all();
        $vehicleTypes = VehicleType::all();
        return view('pages.transaction', compact('transactions', 'locations', 'vehicleTypes'));
    }

    public function vehicleType()
    {
        $vehicleTypes = VehicleType::all();
        return view('pages.vehicle_type', compact('vehicleTypes'));
    }
}
