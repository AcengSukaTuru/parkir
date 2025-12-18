@extends('layouts.app')

@section('title', 'Locations - Parking Management System')
@section('breadcrumb', 'Locations')
@section('page-title', 'Location Records')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center">
          <h6>Location Data Table</h6>
          <a href="{{ route('locations.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-2"></i>ADD NEW LOCATION
          </a>
        </div>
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
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ACTION</th>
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
                <td class="align-middle text-center">
                  <div class="btn-group" role="group">
                    <a href="{{ route('locations.show', $location) }}" class="btn btn-info btn-sm" title="View">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('locations.edit', $location) }}" class="btn btn-warning btn-sm" title="Edit">
                      <i class="fas fa-pencil-alt"></i>
                    </a>
                    <form action="{{ route('locations.destroy', $location) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure?')">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">No location records found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
<script>
  document.addEventListener('DOMContentLoaded', function() {
    alert('{{ session('success') }}');
  });
</script>
@endif
@endsection