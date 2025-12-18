@extends('layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <!-- Header with gradient -->
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2" style="border-radius: 15px;">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 d-flex align-items-center">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h6 class="text-white text-capitalize mb-0">Add New Vehicle Type</h6>
                                </div>
                                <div class="col-6 text-end">
                                    <a href="{{ route('pages.vehicle_type') }}" class="btn btn-sm btn-outline-light mb-0">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Vehicle Types
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="card-body px-4 pt-4">
                    <form action="{{ route('vehicle_types.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_type" class="form-control-label">Vehicle Type Name</label>
                                    <input type="text" class="form-control" id="vehicle_type" name="vehicle_type"
                                           value="{{ old('vehicle_type') }}" placeholder="e.g., Car, Motorcycle, Truck" required>
                                    @error('vehicle_type')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_hour_charges" class="form-control-label">First Hour Charges (Rp)</label>
                                    <input type="number" class="form-control" id="first_hour_charges" name="first_hour_charges"
                                           value="{{ old('first_hour_charges') }}" step="0.01" min="0" placeholder="0.00" required>
                                    @error('first_hour_charges')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="next_hourly_charges" class="form-control-label">Next Hourly Charges (Rp)</label>
                                    <input type="number" class="form-control" id="next_hourly_charges" name="next_hourly_charges"
                                           value="{{ old('next_hourly_charges') }}" step="0.01" min="0" placeholder="0.00" required>
                                    @error('next_hourly_charges')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max_cost_per_day" class="form-control-label">Maximum Cost Per Day (Rp)</label>
                                    <input type="number" class="form-control" id="max_cost_per_day" name="max_cost_per_day"
                                           value="{{ old('max_cost_per_day') }}" step="0.01" min="0" placeholder="0.00" required>
                                    @error('max_cost_per_day')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end mt-4">
                                    <a href="{{ route('pages.vehicle_type') }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); border: none;">
                                        <i class="fas fa-save me-2"></i>Create Vehicle Type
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