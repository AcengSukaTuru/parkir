@extends('layouts.app')

@section('title', 'Edit Vehicle Type - Parking Management System')
@section('breadcrumb', 'Edit Vehicle Type')
@section('page-title', 'Edit Vehicle Type')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Edit Vehicle Type</h6>
                    <a href="{{ route('pages.vehicle_type') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Back to Vehicle Types
                    </a>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('vehicle_types.update', $vehicleType->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vehicle Type Name</label>
                                            <input type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type', $vehicleType->vehicle_type) }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">First Hour Charges (Rp)</label>
                                            <input type="number" name="first_hour_charges" class="form-control" value="{{ old('first_hour_charges', $vehicleType->first_hour_charges) }}" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Next Hourly Charges (Rp)</label>
                                            <input type="number" name="next_hourly_charges" class="form-control" value="{{ old('next_hourly_charges', $vehicleType->next_hourly_charges) }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Maximum Cost Per Day (Rp)</label>
                                            <input type="number" name="max_cost_per_day" class="form-control" value="{{ old('max_cost_per_day', $vehicleType->max_cost_per_day) }}" required>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="{{ route('pages.vehicle_type') }}" class="btn btn-secondary me-2">Cancel</a>
                                        <button type="submit" class="btn" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); color:#fff;">Update Vehicle Type</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
