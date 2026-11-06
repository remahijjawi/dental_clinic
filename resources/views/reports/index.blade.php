
@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Reports & Analytics</h2>
        <p class="text-muted mb-0">Monitor your clinic's financial and operational performance.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Date Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">From Date</label>
                        <input
                            type="date"
                            name="from_date"
                            class="form-control"
                            value="{{ $fromDate }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">To Date</label>
                        <input
                            type="date"
                            name="to_date"
                            class="form-control"
                            value="{{ $toDate }}"
                        >
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-filter me-1"></i> Apply Filter
                        </button>

                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Financial Statistics --}}
    <h5 class="fw-bold mb-3">Financial Overview</h5>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Revenue</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format((float) $totalRevenue, 2) }}
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background:#f8f1e4;color:#b18a45;">
                            <i class="fas fa-file-invoice-dollar fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Collected</p>
                            <h3 class="fw-bold text-success mb-0">
                                {{ number_format((float) $totalPaid, 2) }}
                            </h3>
                        </div>
                        <div class="rounded p-3 bg-success bg-opacity-10 text-success">
                            <i class="fas fa-money-bill-wave fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Outstanding Balance</p>
                            <h3 class="fw-bold text-danger mb-0">
                                {{ number_format((float) $totalOutstanding, 2) }}
                            </h3>
                        </div>
                        <div class="rounded p-3 bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-wallet fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Invoices</p>
                            <h3 class="fw-bold mb-0">{{ $totalInvoices }}</h3>
                        </div>
                        <div class="rounded p-3 bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-receipt fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Operational Statistics --}}
    <h5 class="fw-bold mb-3">Clinic Overview</h5>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">New Patients</p>
                    <h3 class="fw-bold mb-0">{{ $newPatients }}</h3>
                    <small class="text-muted">During selected period</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Appointments</p>
                    <h3 class="fw-bold mb-0">{{ $totalAppointments }}</h3>
                    <small class="text-muted">During selected period</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Completed Appointments</p>
                    <h3 class="fw-bold text-success mb-0">{{ $completedAppointments }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Cancelled Appointments</p>
                    <h3 class="fw-bold text-danger mb-0">{{ $cancelledAppointments }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Appointment Status --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Appointment Status</h5>
        </div>

        <div class="card-body">
            <div class="row text-center g-3">

                <div class="col-md-4">
                    <div class="p-3 rounded bg-primary bg-opacity-10">
                        <h3 class="fw-bold text-primary mb-1">{{ $scheduledAppointments }}</h3>
                        <span class="text-muted">Scheduled</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded bg-success bg-opacity-10">
                        <h3 class="fw-bold text-success mb-1">{{ $completedAppointments }}</h3>
                        <span class="text-muted">Completed</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded bg-danger bg-opacity-10">
                        <h3 class="fw-bold text-danger mb-1">{{ $cancelledAppointments }}</h3>
                        <span class="text-muted">Cancelled</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Payments Chart --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daily Payments</h5>
            <small class="text-muted">Collected payments during the selected period</small>
        </div>

        <div class="card-body">
            @if(count($paymentLabels) > 0)
                <div style="height:320px;">
                    <canvas id="paymentsChart"></canvas>
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-chart-line fa-2x mb-3"></i>
                    <p class="mb-0">No payment records found for this period.</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartElement = document.getElementById('paymentsChart');

    if (!chartElement) {
        return;
    }

    const labels = @json($paymentLabels);
    const values = @json($paymentValues);

    new Chart(chartElement, {
        type: 'line',

        data: {
            labels: labels,
            datasets: [{
                label: 'Collected Payments',
                data: values,
                borderColor: '#b18a45',
                backgroundColor: 'rgba(177, 138, 69, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 4
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>
@endpush
