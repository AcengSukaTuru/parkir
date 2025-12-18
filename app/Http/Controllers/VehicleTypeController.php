<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicleTypes = VehicleType::all();
        return view('pages.vehicle_type', compact('vehicleTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required|string|max:255',
            'first_hour_charges' => 'required|numeric|min:0',
            'next_hourly_charges' => 'required|numeric|min:0',
            'max_cost_per_day' => 'required|numeric|min:0',
        ]);

        VehicleType::create($request->all());

        return redirect()->route('vehicle_types.index')->with('success', 'Vehicle type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);
        return view('vehicle_types.edit', compact('vehicleType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'vehicle_type' => 'required|string|max:255',
            'first_hour_charges' => 'required|numeric|min:0',
            'next_hourly_charges' => 'required|numeric|min:0',
            'max_cost_per_day' => 'required|numeric|min:0',
        ]);

        $vehicleType = VehicleType::findOrFail($id);
        $vehicleType->update($request->all());

        return redirect()->route('vehicle_types.index')->with('success', 'Vehicle type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);
        $vehicleType->delete();

        return redirect()->route('vehicle_types.index')->with('success', 'Vehicle type deleted successfully.');
    }
}
