@extends('layouts.app')

@section('title', 'Transactions - Parking Management System')
@section('breadcrumb', 'Transactions')
@section('page-title', 'Transaction Records')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center">
          <h6>Transaction Data Table</h6>
          <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-2"></i>ADD NEW TRANSACTION
          </a>
        </div>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">VEHICLE PLATE</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">LOCATION</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ENTRY TIME</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">EXIT TIME</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">AMOUNT</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">STATUS</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ACTION</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transactions as $transaction)
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">{{ $transaction->id }}</h6>
                    </div>
                  </div>
                </td>
                <td>
                  <p class="text-xs font-weight-bold mb-0">{{ $transaction->vehicle_plate }}</p>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">{{ $transaction->location }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">{{ \Carbon\Carbon::parse($transaction->entry_time)->format('d/m/Y H:i') }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">
                    @if($transaction->exit_time)
                      {{ \Carbon\Carbon::parse($transaction->exit_time)->format('d/m/Y H:i') }}
                    @else
                      -
                    @endif
                  </span>
                </td>
                <td class="align-middle text-center text-sm">
                  <span class="text-secondary text-xs font-weight-bold">
                    @if($transaction->amount)
                      Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    @else
                      -
                    @endif
                  </span>
                </td>
                <td class="align-middle text-center text-sm">
                  @if($transaction->status == 'active')
                    <span class="badge bg-success">Active</span>
                  @elseif($transaction->status == 'completed')
                    <span class="badge bg-secondary">Completed</span>
                  @else
                    <span class="badge bg-warning">Unknown</span>
                  @endif
                </td>
                <td class="align-middle text-center">
                  <div class="btn-group" role="group">
                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-info btn-sm" title="View">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning btn-sm" title="Edit">
                      <i class="fas fa-pencil-alt"></i>
                    </a>
                    <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" style="display:inline;">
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
                <td colspan="8" class="text-center">No transaction records found</td>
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
    // You can add toast notification here if you have a toast library
    alert('{{ session('success') }}');
  });
</script>
@endif
@endsection