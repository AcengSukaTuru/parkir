<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Transaction;
use App\Models\VehicleType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('transactions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if this is a quick vehicle entry from dashboard
        if ($request->has('vehicle_type')) {
            $validated = $request->validate([
                'vehicle_type' => 'required|string|max:50',
                'vehicle_type_id' => 'required|integer|exists:vehicle_types,id',
                'location' => 'required|string|max:50',
                'entry_time' => 'required|date_format:Y-m-d\TH:i',
                'status' => 'required|in:active,completed',
            ]);

            // Find the location and check if spots are available
            $location = Location::where('location_name', $validated['location'])->first();
            if (!$location) {
                return redirect()->back()->with('error', 'Location not found');
            }

            // Determine which counter to decrement based on vehicle type
            $vehicleTypeLower = strtolower($validated['vehicle_type']);

            // Use substring matching to be resilient to different labels (e.g. "Motor", "Motorcycle", "Motorbike")
            if (str_contains($vehicleTypeLower, 'motor')) {
                if (($location->available_motorcycle ?? $location->max_motorcycle) <= 0) {
                    return redirect()->back()->with('error', 'No motorcycle parking spots available in ' . $validated['location']);
                }
                $location->decrement('available_motorcycle');
            } elseif (str_contains($vehicleTypeLower, 'car')) {
                if (($location->available_car ?? $location->max_car) <= 0) {
                    return redirect()->back()->with('error', 'No car parking spots available in ' . $validated['location']);
                }
                $location->decrement('available_car');
            } elseif (str_contains($vehicleTypeLower, 'truck') || str_contains($vehicleTypeLower, 'bus')) {
                if (($location->available_truck_bus_other ?? $location->max_truck_bus_other) <= 0) {
                    return redirect()->back()->with('error', 'No truck/bus parking spots available in ' . $validated['location']);
                }
                $location->decrement('available_truck_bus_other');
            } else {
                // Fallback: try to match by id or assume car
                if (($location->available_car ?? $location->max_car) <= 0) {
                    return redirect()->back()->with('error', 'No parking spots available in ' . $validated['location']);
                }
                $location->decrement('available_car');
            }

            // Generate a ticket number
            $ticketNumber = 'TICKET-' . date('Ymd') . '-' . str_pad(Transaction::count() + 1, 4, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'vehicle_plate' => $ticketNumber, // Use ticket number as vehicle plate for quick entry
                'location' => $validated['location'],
                'entry_time' => $validated['entry_time'],
                'status' => $validated['status'],
                'vehicle_type' => $validated['vehicle_type'],
                'vehicle_type_id' => $validated['vehicle_type_id'],
            ]);

            // Load related data for the ticket
            $locationName = $transaction->location;

            // Do not stream PDF here — return to transaction page and show ticket in active list
            return redirect()->route('pages.transaction')->with('success', 'Vehicle entered, ticket created: ' . $ticketNumber);
        }

        // Full form validation for create page
        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:20',
            'location' => 'required|string|max:50',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'exit_time' => 'nullable|date_format:Y-m-d\TH:i',
            'amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,completed',
        ]);

        Transaction::create($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaction record created successfully!');
    }

    /**
     * Generate PDF for a transaction (only when requested from ticket list)
     */
    public function pdf(Transaction $transaction)
    {
        $locationName = $transaction->location;

        $pdf = Pdf::loadView('transactions.ticket', [
            'transaction' => $transaction,
            'locationName' => $locationName,
        ]);

        return $pdf->stream('ticket-' . ($transaction->vehicle_plate ?? $transaction->id) . '.pdf');
    }

    /**
     * Handle exit vehicle and calculate fee
     */
    public function exit(Request $request)
    {
        $data = $request->validate([
            'ticket_number' => 'required|string',
            'plate_number' => 'nullable|string',
        ]);

        // Find active transaction by ticket number
        $transaction = Transaction::where('vehicle_plate', $data['ticket_number'])->where('status', 'active')->first();
        if (!$transaction) {
            return redirect()->route('pages.transaction')->with('error', 'Active ticket not found');
        }

        $entry = Carbon::parse($transaction->entry_time);
        $exit = Carbon::now();

        $minutes = max(1, $exit->diffInMinutes($entry));
        $hours = (int) ceil($minutes / 60);

        // get vehicle type rates
        $vehicleType = VehicleType::find($transaction->vehicle_type_id);
        if (!$vehicleType) {
            return redirect()->route('pages.transaction')->with('error', 'Vehicle type rates not found');
        }

        $first = $vehicleType->first_hour_charges ?? 0;
        $next = $vehicleType->next_hourly_charges ?? 0;
        $maxPerDay = $vehicleType->max_cost_per_day ?? 0;

        if ($hours <= 24) {
            $total = $first + ($hours - 1 > 0 ? ($next * ($hours - 1)) : 0);
            if ($total > $maxPerDay && $maxPerDay > 0) {
                $total = $maxPerDay;
            }
        } else {
            $days = floor($hours / 24);
            $perDay = $maxPerDay * 0.6;
            $total = $days * $perDay;
        }

        // Update transaction
        $transaction->exit_time = $exit->toDateTimeString();
        $transaction->amount = $total;
        $transaction->status = 'completed';
        $transaction->vehicle_plate = $data['ticket_number'];
        if (!empty($data['plate_number'])) {
            // optionally store real plate number
            $transaction->vehicle_plate = $data['plate_number'];
        }
        $transaction->save();

        // restore availability
        $location = Location::where('location_name', $transaction->location)->first();
        if ($location) {
            $vt = strtolower($transaction->vehicle_type ?? '');
            if (str_contains($vt, 'motor')) {
                $location->increment('available_motorcycle');
            } elseif (str_contains($vt, 'car')) {
                $location->increment('available_car');
            } else {
                $location->increment('available_truck_bus_other');
            }
        }

        return redirect()->route('pages.transaction')->with('total', $total)->with('success', 'Vehicle exited. Total: ' . number_format($total,0,',','.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'vehicle_plate' => 'required|string|max:20',
            'location' => 'required|string|max:50',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'exit_time' => 'nullable|date_format:Y-m-d\TH:i',
            'amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,completed',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaction record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaction record deleted successfully!');
    }
}
