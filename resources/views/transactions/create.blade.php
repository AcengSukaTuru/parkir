@extends('layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Pages / Transactions / Add</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Add New Transaction</h6>
        </nav>
        <div class="d-flex align-items-center">
            <a href="{{ route('pages.transaction') }}" class="btn btn-sm btn-outline-dark mb-0 me-3">
                <i class="fas fa-arrow-left me-2"></i>Back to Transactions
            </a>
            <a href="#" class="text-sm font-weight-bold text-secondary">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign Out</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <!-- Header with gradient -->
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2" style="border-radius: 15px;">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 d-flex align-items-center">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h6 class="text-white text-capitalize mb-0">Add New Transaction</h6>
                                </div>
                                <div class="col-6 text-end">
                                    <a href="{{ route('pages.transaction') }}" class="btn btn-sm btn-outline-light mb-0">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Transactions
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="card-body px-4 pt-4">
                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_plate" class="form-control-label">Vehicle Plate Number</label>
                                    <input type="text" class="form-control" id="vehicle_plate" name="vehicle_plate"
                                           value="{{ old('vehicle_plate') }}" placeholder="e.g., AB 1234 CD" required>
                                    @error('vehicle_plate')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location" class="form-control-label">Parking Location</label>
                                    <select class="form-control" id="location" name="location" required>
                                        <option value="">Select location</option>
                                        @foreach(\App\Models\Location::all() as $locationOption)
                                            <option value="{{ $locationOption->location_name }}" {{ old('location') == $locationOption->location_name ? 'selected' : '' }}>
                                                {{ $locationOption->location_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('location')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="entry_time" class="form-control-label">Entry Time</label>
                                    <input type="datetime-local" class="form-control" id="entry_time" name="entry_time"
                                           value="{{ old('entry_time', now()->format('Y-m-d\TH:i')) }}" required>
                                    @error('entry_time')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exit_time" class="form-control-label">Exit Time</label>
                                    <input type="datetime-local" class="form-control" id="exit_time" name="exit_time"
                                           value="{{ old('exit_time') }}">
                                    @error('exit_time')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount" class="form-control-label">Parking Fee (Rp)</label>
                                    <input type="number" class="form-control" id="amount" name="amount"
                                           value="{{ old('amount') }}" placeholder="0" step="0.01">
                                    @error('amount')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-control-label">Transaction Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="">Select status</option>
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (Vehicle Parked)</option>
                                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed (Vehicle Exited)</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end mt-4">
                                    <a href="{{ route('pages.transaction') }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); border: none;">
                                        <i class="fas fa-save me-2"></i>Create Transaction
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection