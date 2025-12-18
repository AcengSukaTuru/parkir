@extends('layouts.dashboard')

@section('title', 'Location - Parking Management System')
@section('breadcrumb', 'Location')
@section('page-title', 'Location')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Pages / Location</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Location</h6>
        </nav>
        <div class="d-flex align-items-center">
            <a href="{{ route('locations.create') }}" class="btn btn-sm btn-primary mb-0 me-3" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); border: none;">
                + ADD LOCATION
            </a>
            <a href="#" class="text-sm font-weight-bold text-secondary">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign Out</span>
            </a>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Location Data Table</h6>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NO.</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">LOCATION NAME</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MAX MOTORCYCLE</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MAX CAR</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MAX TRUCK/BUS/OTHER</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ACTIONS</th>
              </tr>
            </thead>
            <tbody>
              @forelse($locations as $index => $location)
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">{{ $index + 1 }}</h6>
                    </div>
                  </div>
                </td>
                <td>
                  <p class="text-xs font-weight-bold mb-0">{{ $location->location_name }}</p>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">{{ $location->max_motorcycle }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">{{ $location->max_car }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">{{ $location->max_truck_bus_other }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>

                  <form action="{{ route('locations.destroy', $location->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this location?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center">No location records found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

  </div>
</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure Bootstrap modal is properly initialized
    var addLocationModal = new bootstrap.Modal(document.getElementById('addLocationModal'));
    
    // Handle form submission
    document.getElementById('locationForm').addEventListener('submit', function(e) {
        // Don't prevent default, let the form submit normally
        // The modal will close automatically when the page reloads
    });
});
</script>
