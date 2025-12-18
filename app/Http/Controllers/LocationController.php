<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::all();
        return view('locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_name' => 'required|string|max:100',
            'max_motorcycle' => 'required|integer|min:0',
            'max_car' => 'required|integer|min:0',
            'max_truck_bus_other' => 'required|integer|min:0',
        ]);

        // Initialize available spots equal to max on creation
        $validated['available_motorcycle'] = $validated['max_motorcycle'];
        $validated['available_car'] = $validated['max_car'];
        $validated['available_truck_bus_other'] = $validated['max_truck_bus_other'];

        Location::create($validated);

        return redirect()->route('pages.location')->with('success', 'Location created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        return view('locations.show', compact('location'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'location_name' => 'required|string|max:100',
            'max_motorcycle' => 'required|integer|min:0',
            'max_car' => 'required|integer|min:0',
            'max_truck_bus_other' => 'required|integer|min:0',
        ]);

        // When updating max capacities, reset available counts to the new max values
        $validated['available_motorcycle'] = $validated['max_motorcycle'];
        $validated['available_car'] = $validated['max_car'];
        $validated['available_truck_bus_other'] = $validated['max_truck_bus_other'];

        $location->update($validated);

        return redirect()->route('pages.location')->with('success', 'Location updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        $location->delete();

        return redirect()->route('pages.location')->with('success', 'Location deleted successfully!');
    }
}
