
@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Create Invoice</h2>
            <p class="text-muted mb-0">Create a new invoice for a patient.</p>
        </div>

        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Invoices
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            <div class="col-lg-8">

                {{-- Invoice Information --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Invoice Information</h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Patient <span class="text-danger">*</span>
                            </label>

                            <select name="patient_id" class="form-select" required>
                                <option value="">Select Patient</option>

                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}"
                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->full_name }}
                                        @if($patient->patient_number)
                                            — {{ $patient->patient_number }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Issue Date <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="issue_date"
                                    class="form-control"
                                    value="{{ old('issue_date', now()->format('Y-m-d')) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Due Date (Optional)</label>

                                <input
                                    type="date"
                                    name="due_date"
                                    class="form-control"
                                    value="{{ old('due_date') }}"
                                >
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Invoice Amounts --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Invoice Amounts</h5>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Subtotal <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="subtotal"
                                    id="subtotal"
                                    class="form-control amount-input"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('subtotal', '0.00') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Discount</label>

                                <input
                                    type="number"
                                    name="discount"
                                    id="discount"
                                    class="form-control amount-input"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('discount', '0.00') }}"
                                >
                            </div>

                        </div>

                        <div class="rounded p-3 mt-4" style="background:#f8f6f0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Invoice Total</span>

                                <h4 class="fw-bold mb-0" style="color:#b18a45;">
                                    <span id="estimatedTotal">0.00</span>
                                </h4>
                            </div>

                            <small class="text-muted">
                                Total = Subtotal - Discount
                            </small>
                        </div>

                    </div>
                </div>

                {{-- Payment Plan --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Payment Plan</h5>
                    </div>

                    <div class="card-body">

                        <label class="form-label fw-semibold mb-3">
                            Choose Payment Type
                        </label>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="payment-option w-100">
                                    <input
                                        type="radio"
                                        name="payment_type"
                                        value="full"
                                        {{ old('payment_type', 'full') === 'full' ? 'checked' : '' }}
                                    >

                                    <span class="payment-option-content">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <strong>Full Payment</strong>
                                        <small>Pay the invoice in one payment.</small>
                                    </span>
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="payment-option w-100">
                                    <input
                                        type="radio"
                                        name="payment_type"
                                        value="installments"
                                        {{ old('payment_type') === 'installments' ? 'checked' : '' }}
                                    >

                                    <span class="payment-option-content">
                                        <i class="fas fa-calendar-check"></i>
                                        <strong>Installments</strong>
                                        <small>Divide the invoice into multiple payments.</small>
                                    </span>
                                </label>
                            </div>

                        </div>

                        {{-- Full Payment Method --}}
                        <div id="fullPaymentSection" class="mt-4">
                            <label class="form-label fw-semibold">
                                Payment Method <span class="text-danger">*</span>
                            </label>

                            <select name="payment_method" id="payment_method" class="form-select">
                                <option value="">Select Payment Method</option>

                                <option value="cash"
                                    {{ old('payment_method') === 'cash' ? 'selected' : '' }}>
                                    Cash
                                </option>

                                <option value="card"
                                    {{ old('payment_method') === 'card' ? 'selected' : '' }}>
                                    Card
                                </option>

                                <option value="bank_transfer"
                                    {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                    Bank Transfer
                                </option>

                                <option value="cliq"
                                    {{ old('payment_method') === 'cliq' ? 'selected' : '' }}>
                                    CliQ
                                </option>
                            </select>

                            <small class="text-muted">
                                The full invoice amount will be paid using this method.
                            </small>
                        </div>

                        {{-- Installments Section --}}
                        <div id="installmentsSection" class="mt-4" style="display:none;">

                            <label class="form-label fw-semibold">
                                Number of Installments <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="installments_count"
                                id="installments_count"
                                class="form-control"
                                min="2"
                                max="120"
                                value="{{ old('installments_count') }}"
                                placeholder="Enter number of installments"
                            >

                            <small class="text-muted">
                                You can record each installment later with its own payment method.
                            </small>

                            <div class="installment-preview mt-3">
                                <div class="d-flex justify-content-between">
                                    <span>Total Invoice</span>
                                    <strong id="installmentTotal">0.00</strong>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <span>Estimated Amount Per Installment</span>
                                    <strong id="installmentAmount">0.00</strong>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Notes --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Additional Notes</h5>
                    </div>

                    <div class="card-body">
                        <textarea
                            name="notes"
                            class="form-control"
                            rows="4"
                            placeholder="Write any additional invoice notes..."
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>

            </div>

            {{-- Save Invoice --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Save Invoice</h5>

                        <p class="text-muted">
                            Review the patient, invoice amount and payment plan before saving.
                        </p>

                        <div class="summary-box mb-3">
                            <small class="text-muted">Invoice Total</small>
                            <h3 class="fw-bold mb-0" style="color:#b18a45;">
                                <span id="summaryTotal">0.00</span>
                            </h3>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save me-1"></i> Create Invoice
                        </button>

                        <a href="{{ route('invoices.index') }}" class="btn btn-light w-100">
                            Cancel
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .payment-option {
        display: block;
        cursor: pointer;
        position: relative;
    }

    .payment-option input {
        position: absolute;
        opacity: 0;
    }

    .payment-option-content {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 18px;
        border: 1px solid #e5e1d8;
        border-radius: 12px;
        background: #fff;
        height: 100%;
        transition: .2s ease;
    }

    .payment-option-content i {
        font-size: 23px;
        color: #b18a45;
    }

    .payment-option-content strong {
        color: #17243a;
    }

    .payment-option-content small {
        color: #7b8490;
    }

    .payment-option input:checked + .payment-option-content {
        border: 2px solid #b18a45;
        background: #fbf9f4;
    }

    .installment-preview,
    .summary-box {
        background: #f8f6f0;
        border-radius: 10px;
        padding: 15px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const subtotal = document.getElementById('subtotal');
    const discount = document.getElementById('discount');

    const estimatedTotal = document.getElementById('estimatedTotal');
    const summaryTotal = document.getElementById('summaryTotal');

    const installmentTotal = document.getElementById('installmentTotal');
    const installmentAmount = document.getElementById('installmentAmount');

    const fullPaymentSection = document.getElementById('fullPaymentSection');
    const installmentsSection = document.getElementById('installmentsSection');

    const paymentMethod = document.getElementById('payment_method');
    const installmentsCount = document.getElementById('installments_count');

    const paymentTypeInputs = document.querySelectorAll(
        'input[name="payment_type"]'
    );

    function getTotal() {
        const sub = parseFloat(subtotal.value) || 0;
        const dis = parseFloat(discount.value) || 0;

        return Math.max(0, sub - dis);
    }

    function calculateTotal() {
        const total = getTotal();

        estimatedTotal.textContent = total.toFixed(2);
        summaryTotal.textContent = total.toFixed(2);
        installmentTotal.textContent = total.toFixed(2);

        calculateInstallmentAmount();
    }

    function calculateInstallmentAmount() {
        const total = getTotal();
        const count = parseInt(installmentsCount.value) || 0;

        if (count >= 2) {
            installmentAmount.textContent = (total / count).toFixed(2);
        } else {
            installmentAmount.textContent = '0.00';
        }
    }

    function updatePaymentType() {
        const selected = document.querySelector(
            'input[name="payment_type"]:checked'
        );

        const type = selected ? selected.value : 'full';

        if (type === 'installments') {
            fullPaymentSection.style.display = 'none';
            installmentsSection.style.display = 'block';

            paymentMethod.required = false;
            paymentMethod.value = '';

            installmentsCount.required = true;
        } else {
            fullPaymentSection.style.display = 'block';
            installmentsSection.style.display = 'none';

            paymentMethod.required = true;
            installmentsCount.required = false;
            installmentsCount.value = '';
        }

        calculateInstallmentAmount();
    }

    [subtotal, discount].forEach(function (input) {
        input.addEventListener('input', calculateTotal);
    });

    installmentsCount.addEventListener('input', calculateInstallmentAmount);

    paymentTypeInputs.forEach(function (input) {
        input.addEventListener('change', updatePaymentType);
    });

    calculateTotal();
    updatePaymentType();
});
</script>
@endpush
