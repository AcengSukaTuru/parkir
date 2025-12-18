@extends('layouts.dashboard')

@section('title', 'Vehicle Types - Parking Management System')
@section('breadcrumb', 'Vehicle Types')
@section('page-title', 'Vehicle Types')

@section('content')
<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Pages / Vehicle Type</li>
      </ol>
      <h6 class="font-weight-bolder mb-0">Vehicle Type</h6>
    </nav>
    <div class="d-flex align-items-center">
      <a href="{{ route('vehicle_types.create') }}" class="btn btn-sm btn-primary mb-0 me-3" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); border: none;">
        + ADD VEHICLE TYPE
      </a>
      <a href="#" class="text-sm font-weight-bold text-secondary">
        <i class="fa fa-user me-sm-1"></i>
        <span class="d-sm-inline d-none">Sign Out</span>
      </a>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-body px-0 pt-0 pb-2">
      <div class="table-responsive p-0">
        <table class="table align-items-center mb-0">
          <thead>
            <tr>
              <th>No.</th>
              <th>Vehicle Type</th>
              <th class="text-center">First Hour</th>
              <th class="text-center">Next Hour</th>
              <th class="text-center">Max / Day</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($vehicleTypes as $index => $vehicleType)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $vehicleType->vehicle_type }}</td>
                <td class="text-center">
                  Rp {{ number_format($vehicleType->first_hour_charges, 0, ',', '.') }}
                </td>
                <td class="text-center">
                  Rp {{ number_format($vehicleType->next_hourly_charges, 0, ',', '.') }}
                </td>
                <td class="text-center">
                  Rp {{ number_format($vehicleType->max_cost_per_day, 0, ',', '.') }}
                </td>
                <td class="text-center">
                  <a href="{{ route('vehicle_types.edit', $vehicleType->id) }}"
                     class="btn btn-sm btn-outline-primary">Edit</a>

                  <form action="{{ route('vehicle_types.destroy', $vehicleType->id) }}"
                        method="POST"
                        style="display:inline-block;"
                        onsubmit="return confirm('Delete this vehicle type?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  No vehicle types found
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
