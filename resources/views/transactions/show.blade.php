@extends('layouts.app')

@section('title', 'Transaction Details - Parking Management System')
@section('breadcrumb', 'View Transaction')
@section('page-title', 'Transaction Record Details')

@section('content')
<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Transaction Record #{{ $transaction->id }}</h6>
      </div>
      <div class="card-body">
        <table class="table">
          <tbody>
            <tr>
              <th>Vehicle Plate</th>
              <td><strong>{{ $transaction->vehicle_plate }}</strong></td>
            </tr>
            <tr>
              <th>Location</th>
              <td>{{ $transaction->location }}</td>
            </tr>
            <tr>
              <th>Entry Time</th>
              <td>{{ \Carbon\Carbon::parse($transaction->entry_time)->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
              <th>Exit Time</th>
              <td>
                @if($transaction->exit_time)
                  {{ \Carbon\Carbon::parse($transaction->exit_time)->format('d/m/Y H:i:s') }}
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
            </tr>
            <tr>
              <th>Amount</th>
              <td>
                @if($transaction->amount)
                  Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
            </tr>
            <tr>
              <th>Status</th>
              <td>
                @if($transaction->status == 'active')
                  <span class="badge bg-success">Active</span>
                @elseif($transaction->status == 'completed')
                  <span class="badge bg-secondary">Completed</span>
                @else
                  <span class="badge bg-warning">Unknown</span>
                @endif
              </td>
            </tr>
            <tr>
              <th>Created At</th>
              <td>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
              <th>Updated At</th>
              <td>{{ $transaction->updated_at->format('d/m/Y H:i:s') }}</td>
            </tr>
          </tbody>
        </table>

        <div class="d-flex gap-2 mt-4">
          <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning">
            <i class="fas fa-pencil-alt"></i> Edit
          </a>
          <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
              <i class="fas fa-trash"></i> Delete
            </button>
          </form>
          <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection