@extends('layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Pages / Transaction</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Transaction</h6>
        </nav>
        <div class="d-flex align-items-center">
            <!-- Header location selector removed — choose by clicking location cards below -->

            <!-- Vehicle Type Selection -->
            <div class="d-flex me-3" id="vehicle-type-selection">
                @forelse($vehicleTypes ?? [] as $vehicleType)
                <div class="vehicle-type-card me-2" data-vehicle-type="{{ $vehicleType->vehicle_type }}" data-vehicle-type-id="{{ $vehicleType->id }}" style="cursor: pointer; padding: 8px 12px; border: 2px solid #e9ecef; border-radius: 8px; background: white; transition: all 0.3s;">
                    <i class="fas fa-{{ (str_contains(strtolower($vehicleType->vehicle_type),'motor') ? 'motorcycle' : (str_contains(strtolower($vehicleType->vehicle_type),'car') ? 'car' : 'truck')) }} me-1"></i>
                    <span class="vehicle-type-text">{{ $vehicleType->vehicle_type }}</span>
                </div>
                @empty
                <div class="text-muted small me-2">No vehicle types available</div>
                @endforelse
            </div>

            <button id="enter-vehicle-btn" class="btn btn-sm btn-primary mb-0 me-3" style="background: linear-gradient(90deg, #d63384 0%, #a21caf 100%); border: none;" disabled>
                + ENTER VEHICLE
            </button>
            <a href="#" class="text-sm font-weight-bold text-secondary">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign Out</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-dark text-white shadow-lg" style="border-radius: 20px; min-height: 280px; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);">
                <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                    <img src="{{ asset('assets/img/parkir.png') }}" alt="Parking Icon" style="width: 70px;" class="mb-3">
                    <h5 class="text-white mb-0 font-weight-bold" id="current-day">{{ date('l') }}</h5>
                    <p class="text-xs text-secondary mb-3">{{ date('d F Y') }}</p>
                    <h2 class="text-white font-weight-bolder mb-0" id="current-time">{{ date('H : i : s') }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <!-- Location Status Cards -->
            <div class="row">
                @forelse($locations as $location)
                <div class="col-md-6 mb-3">
                    <div class="card border shadow-sm selectable-location" data-location="{{ $location->location_name }}" style="border-radius: 15px; cursor: pointer; transition: all .2s;">
                        <div class="card-body text-center">
                            <h6 class="card-title fw-bold">{{ $location->location_name }}</h6>

                            <!-- Initial capacities (small, top) -->
                            <div class="row text-secondary small mb-2">
                                <div class="col-4">
                                    <i class="fas fa-motorcycle"></i>
                                    <p class="mb-0">{{ $location->max_motorcycle }}</p>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-car"></i>
                                    <p class="mb-0">{{ $location->max_car }}</p>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-truck"></i>
                                    <p class="mb-0">{{ $location->max_truck_bus_other }}</p>
                                </div>
                            </div>

                            <!-- Current available (larger, bottom) -->
                            <div class="row mt-1">
                                <div class="col-4">
                                    <div class="text-primary">
                                        <i class="fas fa-motorcycle fa-lg"></i>
                                        <p class="mb-0 mt-2 fw-bold available-motor">{{ $location->available_motorcycle ?? $location->max_motorcycle }}</p>
                                        <small>Motor</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-success">
                                        <i class="fas fa-car fa-lg"></i>
                                        <p class="mb-0 mt-2 fw-bold available-car">{{ $location->available_car ?? $location->max_car }}</p>
                                        <small>Car</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-warning">
                                        <i class="fas fa-truck fa-lg"></i>
                                        <p class="mb-0 mt-2 fw-bold available-truck">{{ $location->available_truck_bus_other ?? $location->max_truck_bus_other }}</p>
                                        <small>Truck</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center" style="border-radius: 15px;">
                        <i class="fas fa-info-circle fa-2x mb-2"></i>
                        <p>No locations available. Please add locations first.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4 col-md-12 mb-4">
            <div class="card shadow-sm" style="border-radius: 20px; min-height: 280px;">
                <div class="card-header pb-0 bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bolder">Tickets</h6>
                    <a href="#" class="btn btn-outline-primary btn-sm px-3" style="border-color: #d63384; color: #d63384; border-radius: 10px;">VIEW ALL</a>
                </div>
                <div class="card-body">
                    @forelse($transactions->whereIn('status', ['active','completed'])->take(5) as $transaction)
                        <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-light ticket-item" data-ticket="{{ $transaction->vehicle_plate }}" data-plate="{{ $transaction->vehicle_plate }}">
                            <div class="avatar avatar-sm me-3">
                                <i class="fas fa-{{ (str_contains(strtolower($transaction->vehicle_type ?? 'car'),'motor') ? 'motorcycle' : (str_contains(strtolower($transaction->vehicle_type ?? 'car'),'car') ? 'car' : 'truck')) }} text-primary"></i>
                            </div>
                            <div class="flex-fill">
                                <h6 class="mb-0 text-sm">{{ $transaction->vehicle_plate }}</h6>
                                <p class="text-xs text-secondary mb-0">{{ $transaction->vehicle_type ?? 'Unknown' }} • {{ $transaction->location }}</p>
                                <small class="text-muted">{{ $transaction->entry_time ? \Carbon\Carbon::parse($transaction->entry_time)->format('H:i') : 'N/A' }}</small>
                            </div>
                            <div class="text-end d-flex flex-column align-items-end">
                                <a href="{{ route('transactions.pdf', $transaction->id) }}" class="me-2 mb-1" title="Print PDF" target="_blank">
                                    <i class="fas fa-file-pdf fa-lg text-secondary"></i>
                                </a>
                                @if(!empty($transaction->amount))
                                    <div class="text-sm text-dark">Rp {{ number_format($transaction->amount,0,',','.') }}</div>
                                @else
                                    <div class="text-sm text-secondary">-</div>
                                @endif
                            </div>
                        </div>
                    @empty
                    <div class="text-center text-secondary py-5">
                        <p class="text-sm">No active tickets</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="card shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">
                            <span style="color: #d63384 !important; font-weight: bold;">Transaction</span>
                            <span class="text-secondary opacity-7 font-weight-light">Input Form</span>
                        </h5>
                        <button class="btn btn-dark mb-0 px-4" style="background-color: #1c2331; border-radius: 8px;">
                            <i class="fas fa-plus me-2"></i> EXIT VEHICLE
                        </button>
                    </div>

                    <form action="#" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label text-xs font-weight-bold text-secondary">Ticket Number</label>
                                    <input type="text" name="ticket_number" class="form-control" style="border: 2px solid #f8bbd0; border-radius: 12px; height: 120px; font-size: 1.5rem;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label text-xs font-weight-bold text-secondary">Police Number</label>
                                    <input type="text" name="plate_number" class="form-control" style="border: 1px solid #e9ecef; border-radius: 12px; height: 120px; font-size: 1.5rem;">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('current-time').textContent = `${hours} : ${minutes} : ${seconds}`;
    }
    setInterval(updateClock, 1000);

    // Location and Vehicle type selection functionality
    document.addEventListener('DOMContentLoaded', function() {
        let selectedLocation = null;
        let selectedVehicleType = null;
        let selectedVehicleTypeId = null;

        // Handle location card clicks (select by clicking the main location cards)
        document.querySelectorAll('.selectable-location').forEach(card => {
            card.addEventListener('click', function() {
                // Reset visuals on all location cards
                document.querySelectorAll('.selectable-location').forEach(c => {
                    c.style.borderColor = '#e9ecef';
                    c.style.background = 'white';
                    c.style.transform = 'none';
                });

                // Highlight clicked card
                this.style.borderColor = '#007bff';
                this.style.background = '#f8f9fa';
                this.style.transform = 'translateY(-4px)';

                // Store selected location
                selectedLocation = this.dataset.location;

                // Show enter vehicle button if both are selected
                showEnterButtonIfReady();
            });
        });

        // Handle vehicle type card clicks
        document.querySelectorAll('.vehicle-type-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all vehicle type cards
                document.querySelectorAll('.vehicle-type-card').forEach(c => {
                    c.style.borderColor = '#e9ecef';
                    c.style.background = 'white';
                    c.querySelector('.vehicle-type-text').style.opacity = '1';
                });

                // Add selected class to clicked card
                this.style.borderColor = '#d63384';
                this.style.background = '#f8f9fa';
                this.querySelector('.vehicle-type-text').style.opacity = '0.6';

                // Store selected vehicle type
                selectedVehicleType = this.dataset.vehicleType;
                selectedVehicleTypeId = this.dataset.vehicleTypeId;

                // Show enter vehicle button if both are selected
                showEnterButtonIfReady();
            });
        });

        // Function to show enter button when both selections are made
        function showEnterButtonIfReady() {
            const btn = document.getElementById('enter-vehicle-btn');
            if (!btn) return;
            // Enable button only when both selections are made; otherwise keep it disabled
            if (selectedLocation && selectedVehicleType) {
                btn.disabled = false;
            } else {
                btn.disabled = true;
            }
        }

        // Handle enter vehicle button click
        const enterBtn = document.getElementById('enter-vehicle-btn');
        if (enterBtn) {
            enterBtn.addEventListener('click', function(e) {
                e.preventDefault();

                if (!selectedLocation || !selectedVehicleType) {
                    // Shouldn't happen because button is disabled, but guard anyway
                    alert('Please select both location and vehicle type first');
                    return;
                }

                // Create a simple form to submit the transaction
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("transactions.store") }}';

            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            // Add vehicle type
            const vehicleTypeInput = document.createElement('input');
            vehicleTypeInput.type = 'hidden';
            vehicleTypeInput.name = 'vehicle_type';
            vehicleTypeInput.value = selectedVehicleType;
            form.appendChild(vehicleTypeInput);

            // Add vehicle type ID
            const vehicleTypeIdInput = document.createElement('input');
            vehicleTypeIdInput.type = 'hidden';
            vehicleTypeIdInput.name = 'vehicle_type_id';
            vehicleTypeIdInput.value = selectedVehicleTypeId;
            form.appendChild(vehicleTypeIdInput);

            // Add selected location
            const locationInput = document.createElement('input');
            locationInput.type = 'hidden';
            locationInput.name = 'location';
            locationInput.value = selectedLocation;
            form.appendChild(locationInput);

            // Add entry time
            const entryTimeInput = document.createElement('input');
            entryTimeInput.type = 'hidden';
            entryTimeInput.name = 'entry_time';
            entryTimeInput.value = new Date().toISOString().slice(0, 16);
            form.appendChild(entryTimeInput);

            // Add status
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = 'active';
            form.appendChild(statusInput);

                // Submit the form
                document.body.appendChild(form);
                form.submit();
            });
        }

        // When clicking a ticket item, populate the exit input fields
        document.querySelectorAll('.ticket-item').forEach(item => {
            item.addEventListener('click', function(e) {
                const ticket = this.dataset.ticket;
                const plate = this.dataset.plate;

                const ticketInput = document.querySelector('input[name="ticket_number"]');
                const plateInput = document.querySelector('input[name="plate_number"]');

                if (ticketInput) ticketInput.value = ticket;
                if (plateInput) plateInput.value = '';
            });
        });

        // Wire the EXIT VEHICLE button to submit to exit route
        document.querySelectorAll('.btn-dark').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = document.querySelector('form[action="#"]');
                if (!form) return;
                form.action = '{{ route("transactions.exit") }}';
                form.method = 'POST';
                // ensure CSRF exists
                if (!form.querySelector('input[name="_token"]')) {
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);
                }
                form.submit();
            });
        });
    });

        // Show Bootstrap modal with total after exit (if set in session)
        @if(session('total'))
        window.addEventListener('DOMContentLoaded', function() {
                const total = {{ session('total') }};
                const el = document.getElementById('totalModal');
                if (el) {
                        const val = document.getElementById('modal-total-value');
                        if (val) val.textContent = 'Rp ' + total.toLocaleString('id-ID');
                        if (typeof bootstrap !== 'undefined') {
                                const m = new bootstrap.Modal(el);
                                m.show();
                        } else {
                                alert('Total Bayar : Rp ' + total.toLocaleString('id-ID'));
                        }
                }
        });
        @endif
</script>

<!-- Modal: Total Bayar -->
<div class="modal fade" id="totalModal" tabindex="-1" aria-labelledby="totalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="totalModalLabel">Total Bayar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <h2 id="modal-total-value" class="fw-bold">Rp 0</h2>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection
