@extends('layouts.app')

@section('title', 'Edit Transaction - Parking Management System')
@section('breadcrumb', 'Edit Transaction')
@section('page-title', 'Edit Transaction Record')

@section('content')
<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Edit Transaction Record #{{ $transaction->id }}</h6>
      </div>
      <div class="card-body">
        <form action="{{ route('transactions.update', $transaction) }}" method="POST">
          @csrf
          @method('PUT')
          
          <div class="mb-3">
            <label for="vehicle_plate" class="form-label">Vehicle Plate <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('vehicle_plate') is-invalid @enderror" id="vehicle_plate" name="vehicle_plate" placeholder="e.g., AB 1234 CD" value="{{ old('vehicle_plate', $transaction->vehicle_plate) }}" required>
            @error('vehicle_plate')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
            <select class="form-control @error('location') is-invalid @enderror" id="location" name="location" required>
              <option value="">Select location</option>
              @foreach(\App\Models\Location::all() as $locationOption)
                <option value="{{ $locationOption->location_name }}" {{ old('location', $transaction->location) == $locationOption->location_name ? 'selected' : '' }}>
                  {{ $locationOption->location_name }}
                </option>
              @endforeach
            </select>
            @error('location')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="entry_time" class="form-label">Entry Time <span class="text-danger">*</span></label>
                <input type="datetime-local" class="form-control @error('entry_time') is-invalid @enderror" id="entry_time" name="entry_time" value="{{ old('entry_time', $transaction->entry_time) }}" required>
                @error('entry_time')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="exit_time" class="form-label">Exit Time</label>
                <input type="datetime-local" class="form-control @error('exit_time') is-invalid @enderror" id="exit_time" name="exit_time" value="{{ old('exit_time', $transaction->exit_time) }}">
                @error('exit_time')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="amount" class="form-label">Amount (Rp)</label>
                <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" placeholder="0" step="0.01" value="{{ old('amount', $transaction->amount) }}">
                @error('amount')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                  <option value="">Select status</option>
                  <option value="active" {{ old('status', $transaction->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @error('status')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Transaction</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection