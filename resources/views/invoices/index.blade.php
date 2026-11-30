@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Invoices</h2>
                <p class="text-muted mb-0">Manage clinic invoices and payments.</p>
            </div>

            <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Create Invoice
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('invoices.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Invoice number or patient name..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Payment Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="partially_paid"
                                    {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-search me-1"></i> Search
                            </button>

                            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice #</th>
                                <th>Patient</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $invoice->invoice_number }}
                                    </td>

                                    <td>
                                        {{ $invoice->patient?->full_name ?? 'Patient unavailable' }}
                                    </td>

                                    <td>
                                        {{ $invoice->issue_date?->format('Y-m-d') }}
                                    </td>

                                    <td>
                                        {{ $invoice->due_date?->format('Y-m-d') ?? '—' }}
                                    </td>

                                    <td>
                                        {{ number_format((float) $invoice->total, 2) }}
                                    </td>

                                    <td class="text-success">
                                        {{ number_format((float) $invoice->paid_amount, 2) }}
                                    </td>

                                    <td class="fw-bold">
                                        {{ number_format((float) $invoice->balance, 2) }}
                                    </td>

                                    <td>
                                        @php
                                            $statusClasses = [
                                                'unpaid' => 'bg-danger',
                                                'partially_paid' => 'bg-warning text-dark',
                                                'paid' => 'bg-success',
                                                'cancelled' => 'bg-secondary',
                                            ];

                                            $statusLabels = [
                                                'unpaid' => 'Unpaid',
                                                'partially_paid' => 'Partially Paid',
                                                'paid' => 'Paid',
                                                'cancelled' => 'Cancelled',
                                            ];
                                        @endphp

                                        <span class="badge {{ $statusClasses[$invoice->status] ?? 'bg-secondary' }}">
                                            {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">

                                            <a href="{{ route('invoices.show', $invoice) }}"
                                                class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            @if ((float) $invoice->paid_amount == 0 && $invoice->status !== 'cancelled' && !$invoice->isSubmittedToTax())
                                                <a href="{{ route('invoices.edit', $invoice) }}"
                                                    class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif

                                            @if ($invoice->payments->isEmpty() && !$invoice->isSubmittedToTax())
                                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this invoice?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fas fa-file-invoice fa-2x mb-3 d-block"></i>
                                        No invoices found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $invoices->links() }} </div>

            </div>
        </div>

    </div>
@endsection
