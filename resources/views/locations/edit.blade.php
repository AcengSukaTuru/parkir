@extends('layouts.app')

@section('title', 'Edit Location - Parking Management System')
@section('breadcrumb', 'Edit Location')
@section('page-title', 'Edit Location')

@section('content')
<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Edit Location</h6>
      </div>
      <div class="card-body">
        <form action="{{ route('locations.update', $location->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="location_name" class="form-label">Location Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('location_name') is-invalid @enderror" id="location_name" name="location_name" value="{{ old('location_name', $location->location_name) }}" required>
            @error('location_name')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_motorcycle" class="form-label">Max Motorcycle <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_motorcycle') is-invalid @enderror" id="max_motorcycle" name="max_motorcycle" placeholder="0" min="0" value="{{ old('max_motorcycle', $location->max_motorcycle) }}" required>
                @error('max_motorcycle')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_car" class="form-label">Max Car <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_car') is-invalid @enderror" id="max_car" name="max_car" placeholder="0" min="0" value="{{ old('max_car', $location->max_car) }}" required>
                @error('max_car')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="max_truck_bus_other" class="form-label">Max Truck/Bus/Other <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('max_truck_bus_other') is-invalid @enderror" id="max_truck_bus_other" name="max_truck_bus_other" placeholder="0" min="0" value="{{ old('max_truck_bus_other', $location->max_truck_bus_other) }}" required>
                @error('max_truck_bus_other')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Location</button>
            <a href="{{ route('locations.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
