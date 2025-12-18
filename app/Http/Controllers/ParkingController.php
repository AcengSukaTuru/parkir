<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parking;

class ParkingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parkings = Parking::all();
        return view('parkings.index', compact('parkings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('parkings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:20',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'exit_time' => 'nullable|date_format:Y-m-d\TH:i',
            'fee' => 'nullable|numeric|min:0',
            'spot_number' => 'nullable|string|max:10',
            'status' => 'required|in:active,completed',
        ]);

        Parking::create($validated);

        return redirect()->route('parkings.index')->with('success', 'Parking record created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Parking $parking)
    {
        return view('parkings.show', compact('parking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parking $parking)
    {
        return view('parkings.edit', compact('parking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Parking $parking)
    {
        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:20',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'exit_time' => 'nullable|date_format:Y-m-d\TH:i',
            'fee' => 'nullable|numeric|min:0',
            'spot_number' => 'nullable|string|max:10',
            'status' => 'required|in:active,completed',
        ]);

        $parking->update($validated);

        return redirect()->route('parkings.index')->with('success', 'Parking record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parking $parking)
    {
        $parking->delete();

        return redirect()->route('parkings.index')->with('success', 'Parking record deleted successfully!');
    }
}
