@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
    <div class="container-fluid py-4">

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

            $paymentCount = $invoice->payments->count();

            $remainingInstallments =
                $invoice->payment_type === 'installments'
                    ? max(0, (int) $invoice->installments_count - $paymentCount)
                    : 0;

            $paymentTypeLabel = $invoice->payment_type === 'installments' ? 'Installments' : 'Full Payment';
        @endphp

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Invoice Details</h2>
                <p class="text-muted mb-0">{{ $invoice->invoice_number }}</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>

                <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-dark">
                    <i class="fas fa-print me-1"></i> Print Invoice
                </a>

                @if ($invoice->payments->isEmpty() && $invoice->status !== 'cancelled' && !$invoice->isSubmittedToTax())
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                @endif
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">

            {{-- Invoice Details --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                            <div>
                                <h4 class="fw-bold mb-1">Invoice</h4>
                                <span class="text-muted">{{ $invoice->invoice_number }}</span>
                            </div>

                            <span class="badge fs-6 {{ $statusClasses[$invoice->status] ?? 'bg-secondary' }}">
                                {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                            </span>
                        </div>

                        {{-- Patient and Dates --}}
                        <div class="row g-4 mb-4">

                            <div class="col-md-6">
                                <small class="text-muted d-block">Patient</small>
                                <strong>
                                    {{ $invoice->patient?->full_name ?? 'Patient unavailable' }}
                                </strong>

                                @if ($invoice->patient?->patient_number)
                                    <div class="text-muted small">
                                        {{ $invoice->patient->patient_number }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <small class="text-muted d-block">Issue Date</small>
                                <strong>{{ $invoice->issue_date?->format('Y-m-d') }}</strong>
                            </div>

                            <div class="col-md-3">
                                <small class="text-muted d-block">Due Date</small>
                                <strong>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</strong>
                            </div>

                        </div>

                        <hr>

                        {{-- Payment Plan --}}
                        <h5 class="fw-bold mb-3">Payment Plan</h5>

                        <div class="payment-plan-box mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Payment Type</span>
                                <span
                                    class="badge {{ $invoice->payment_type === 'installments' ? 'bg-info text-dark' : 'bg-dark' }}">
                                    {{ $paymentTypeLabel }}
                                </span>
                            </div>

                            @if ($invoice->payment_type === 'installments')
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Total Installments</small>
                                        <h4 class="fw-bold mb-0">
                                            {{ $invoice->installments_count ?? 0 }}
                                        </h4>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Recorded Payments</small>
                                        <h4 class="fw-bold mb-0 text-success">
                                            {{ $paymentCount }}
                                        </h4>
                                    </div>

                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Remaining Installments</small>
                                        <h4
                                            class="fw-bold mb-0 {{ $remainingInstallments > 0 ? 'text-danger' : 'text-success' }}">
                                            {{ $remainingInstallments }}
                                        </h4>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted mb-0">
                                    This invoice is set to be paid in one full payment.
                                </p>
                            @endif
                        </div>

                        <hr>

                        {{-- Amount Summary --}}
                        <h5 class="fw-bold mb-3">Amount Summary</h5>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>{{ number_format((float) $invoice->subtotal, 2) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Discount</span>
                            <span>{{ number_format((float) $invoice->discount, 2) }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <strong>Total</strong>
                            <strong>{{ number_format((float) $invoice->total, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2 text-success">
                            <strong>Paid Amount</strong>
                            <strong>{{ number_format((float) $invoice->paid_amount, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between fs-5">
                            <strong>Remaining Balance</strong>
                            <strong style="color:#b18a45;">
                                {{ number_format((float) $invoice->balance, 2) }}
                            </strong>
                        </div>

                        {{-- Notes --}}
                        @if ($invoice->notes)
                            <hr>
                            <h6 class="fw-bold">Notes</h6>
                            <p class="text-muted mb-0">{{ $invoice->notes }}</p>
                        @endif

                    </div>
                </div>

                {{-- Payment History --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Payment History</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>Payment #</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($invoice->payments as $payment)
                                        <tr>
                                            <td>{{ $payment->payment_number }}</td>

                                            <td>
                                                {{ $payment->payment_date?->format('Y-m-d') }}
                                            </td>

                                            <td>
                                                {{ strtoupper($payment->payment_method) === 'CLIQ'
                                                    ? 'CliQ'
                                                    : ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                            </td>

                                            <td>
                                                {{ $payment->reference_number ?? '—' }}
                                            </td>

                                            <td class="fw-bold text-success">
                                                {{ number_format((float) $payment->amount, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No payments recorded yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>

            </div>

            {{-- Payment Section --}}
            <div class="col-lg-4">

                {{-- Jordan Tax (JoFotara) --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0">
                                <i class="fas fa-landmark me-1"></i>
                                {{ app()->getLocale() == 'ar' ? 'الفوترة الوطنية (ضريبة الدخل)' : 'Jordan Tax (JoFotara)' }}
                            </h6>

                            @if ($invoice->isSubmittedToTax())
                                <span class="badge bg-success">{{ app()->getLocale() == 'ar' ? 'مُرحّلة' : 'Submitted' }}</span>
                            @elseif ($invoice->jofotara_status === 'failed')
                                <span class="badge bg-danger">{{ app()->getLocale() == 'ar' ? 'فشل الترحيل' : 'Failed' }}</span>
                            @else
                                <span class="badge bg-secondary">{{ app()->getLocale() == 'ar' ? 'غير مُرحّلة' : 'Not submitted' }}</span>
                            @endif
                        </div>

                        @if ($invoice->isSubmittedToTax())
                            <p class="text-muted small mb-2">
                                {{ $invoice->jofotara_submitted_at?->format('Y-m-d h:i A') }}
                            </p>

                            @if ($invoice->jofotara_qr)
                                <div id="jofotaraQr" class="d-flex justify-content-center my-2"
                                    data-qr="{{ $invoice->jofotara_qr }}"></div>
                            @endif
                        @else
                            @if ($invoice->jofotara_status === 'failed' && $invoice->jofotara_error)
                                <div class="alert alert-danger small py-2 mb-2">{{ $invoice->jofotara_error }}</div>
                            @endif

                            <p class="text-muted small">
                                {{ app()->getLocale() == 'ar'
                                    ? 'بعد الترحيل لا يمكن تعديل الفاتورة أو حذفها.'
                                    : 'Once submitted, the invoice can no longer be edited or deleted.' }}
                            </p>

                            @if ($invoice->status !== 'cancelled')
                                <form action="{{ route('invoices.submit-tax', $invoice) }}" method="POST"
                                    onsubmit="if (!confirm('{{ app()->getLocale() == 'ar' ? 'ترحيل الفاتورة إلى دائرة ضريبة الدخل؟' : 'Submit this invoice to the Jordan tax system?' }}')) return false; this.querySelector('button').disabled = true; return true;">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-paper-plane me-1"></i>
                                        {{ app()->getLocale() == 'ar' ? 'ترحيل للضريبة' : 'Submit to Tax' }}
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>

                @if (!in_array($invoice->status, ['paid', 'cancelled']) && (float) $invoice->balance > 0)

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">
                                {{ $invoice->payment_type === 'installments' ? 'Record an Installment' : 'Record a Payment' }}
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="rounded p-3 mb-3" style="background:#f8f6f0;">
                                <small class="text-muted d-block">Remaining Balance</small>

                                <h3 class="fw-bold mb-0" style="color:#b18a45;">
                                    {{ number_format((float) $invoice->balance, 2) }}
                                </h3>
                            </div>

                            @if ($invoice->payment_type === 'installments')
                                <div class="alert alert-info">
                                    <small>
                                        Remaining installments:
                                        <strong>{{ $remainingInstallments }}</strong>
                                    </small>
                                </div>
                            @endif

                            <form action="{{ route('invoices.payments.store', $invoice) }}" method="POST">
                                @csrf

                                {{-- Amount --}}
                                <div class="mb-3">
                                    <label class="form-label">
                                        Payment Amount <span class="text-danger">*</span>
                                    </label>

                                    <input type="number" name="amount" class="form-control" min="0.01"
                                        max="{{ $invoice->balance }}" step="0.01" value="{{ old('amount') }}" required>
                                </div>

                                {{-- Payment Date --}}
                                <div class="mb-3">
                                    <label class="form-label">
                                        Payment Date <span class="text-danger">*</span>
                                    </label>

                                    <input type="date" name="payment_date" class="form-control"
                                        value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                                </div>

                                {{-- Payment Method --}}
                                <div class="mb-3">
                                    <label class="form-label">
                                        Payment Method <span class="text-danger">*</span>
                                    </label>

                                    <select name="payment_method" class="form-select" required>
                                        <option value="">Select Method</option>

                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                            Cash
                                        </option>

                                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                                            Card
                                        </option>

                                        <option value="bank_transfer"
                                            {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                            Bank Transfer
                                        </option>

                                        <option value="cliq" {{ old('payment_method') == 'cliq' ? 'selected' : '' }}>
                                            CliQ
                                        </option>
                                    </select>
                                </div>

                                {{-- Reference Number --}}
                                <div class="mb-3">
                                    <label class="form-label">Reference Number</label>

                                    <input type="text" name="reference_number" class="form-control"
                                        value="{{ old('reference_number') }}" placeholder="Optional">
                                </div>

                                {{-- Notes --}}
                                <div class="mb-3">
                                    <label class="form-label">Notes</label>

                                    <textarea name="notes" class="form-control" rows="3" placeholder="Optional payment notes...">{{ old('notes') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-money-bill-wave me-1"></i>
                                    {{ $invoice->payment_type === 'installments' ? 'Save Installment' : 'Save Payment' }}
                                </button>

                            </form>

                        </div>
                    </div>

                @endif

                {{-- Delete Invoice --}}
                @if ($invoice->payments->isEmpty() && !$invoice->isSubmittedToTax())
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2">Delete Invoice</h6>

                            <p class="text-muted small">
                                You can delete this invoice while it has no recorded payments.
                            </p>

                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this invoice?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-trash me-1"></i>
                                    Delete Invoice
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .payment-plan-box {
            background: #f8f6f0;
            border-radius: 12px;
            padding: 18px;
        }
    </style>
@endpush

@if ($invoice->jofotara_qr)
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const box = document.getElementById('jofotaraQr');
                if (box && window.QRCode) {
                    new QRCode(box, {
                        text: box.dataset.qr,
                        width: 160,
                        height: 160,
                        correctLevel: QRCode.CorrectLevel.L
                    });
                }
            });
        </script>
    @endpush
@endif
