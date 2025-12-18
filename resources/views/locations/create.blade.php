@extends('layouts.app')

@section('title', 'Add Location - Parking Management System')
@section('breadcrumb', 'Add Location')
@section('page-title', 'Add New Location')

@section('content')
<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Add New Location</h6>
      </div>
      <div class="card-body">
        <form action="{{ route('locations.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="location_name" class="form-label">Location Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('location_name') is-invalid @enderror" id="location_name" name="location_name" placeholder="e.g., Parking Zone A" value="{{ old('location_name') }}" required>
            @error('location_name')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_motorcycle" class="form-label">Max Motorcycle <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_motorcycle') is-invalid @enderror" id="max_motorcycle" name="max_motorcycle" placeholder="0" min="0" value="{{ old('max_motorcycle') }}" required>
                @error('max_motorcycle')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_car" class="form-label">Max Car <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_car') is-invalid @enderror" id="max_car" name="max_car" placeholder="0" min="0" value="{{ old('max_car') }}" required>
                @error('max_car')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_truck_bus_other" class="form-label">Max Truck/Bus/Other <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_truck_bus_other') is-invalid @enderror" id="max_truck_bus_other" name="max_truck_bus_other" placeholder="0" min="0" value="{{ old('max_truck_bus_other') }}" required>
                @error('max_truck_bus_other')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Location</button>
            <a href="{{ route('pages.location') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection