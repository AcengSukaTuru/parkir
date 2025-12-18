<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LocationController;

Route::get('/', function () {
    return redirect()->route('pages.location');
});

// Page Routes
Route::name('pages.')->group(function () {
    Route::get('/location', [PageController::class, 'location'])->name('location');
    Route::get('/transaction', [PageController::class, 'transaction'])->name('transaction');
    Route::get('/vehicle-type', [PageController::class, 'vehicleType'])->name('vehicle_type');
});

Route::resource('parkings', ParkingController::class);
Route::resource('transactions', TransactionController::class);
Route::get('transactions/{transaction}/pdf', [TransactionController::class, 'pdf'])->name('transactions.pdf');
Route::post('transactions/exit', [TransactionController::class, 'exit'])->name('transactions.exit');
Route::resource('locations', LocationController::class);
Route::resource('vehicle_types', \App\Http\Controllers\VehicleTypeController::class);
