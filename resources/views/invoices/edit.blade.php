
@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Invoice</h2>
            <p class="text-muted mb-0">
                Invoice: {{ $invoice->invoice_number }}
            </p>
        </div>

        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Invoice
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

    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Invoice Information</h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Patient <span class="text-danger">*</span></label>

                            <select name="patient_id" class="form-select" required>
                                <option value="">Select Patient</option>

                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}"
                                        {{ old('patient_id', $invoice->patient_id) == $patient->id ? 'selected' : '' }}>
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
                                <label class="form-label">Issue Date <span class="text-danger">*</span></label>
                                <input
                                    type="date"
                                    name="issue_date"
                                    class="form-control"
                                    value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Due Date</label>
                                <input
                                    type="date"
                                    name="due_date"
                                    class="form-control"
                                    value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                                >
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Invoice Amounts</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">Subtotal <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    name="subtotal"
                                    id="subtotal"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('subtotal', $invoice->subtotal) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Discount</label>
                                <input
                                    type="number"
                                    name="discount"
                                    id="discount"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('discount', $invoice->discount) }}"
                                >
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tax</label>
                                <input
                                    type="number"
                                    name="tax"
                                    id="tax"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('tax', $invoice->tax) }}"
                                >
                            </div>

                        </div>

                        <div class="rounded p-3 mt-4" style="background:#f8f6f0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Estimated Total</span>
                                <h4 class="fw-bold mb-0" style="color:#b18a45;">
                                    <span id="estimatedTotal">0.00</span>
                                </h4>
                            </div>
                            <small class="text-muted">
                                The final total will be calculated and checked by the server.
                            </small>
                        </div>
                    </div>
                </div>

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
                        >{{ old('notes', $invoice->notes) }}</textarea>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Update Invoice</h5>

                        <p class="text-muted">
                            Review the changes before saving.
                        </p>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>

                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-light w-100">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const subtotal = document.getElementById('subtotal');
    const discount = document.getElementById('discount');
    const tax = document.getElementById('tax');
    const estimatedTotal = document.getElementById('estimatedTotal');

    function calculateTotal() {
        const sub = parseFloat(subtotal.value) || 0;
        const dis = parseFloat(discount.value) || 0;
        const taxValue = parseFloat(tax.value) || 0;

        estimatedTotal.textContent = Math.max(0, sub - dis + taxValue).toFixed(2);
    }

    [subtotal, discount, tax].forEach(function (input) {
        input.addEventListener('input', calculateTotal);
    });

    calculateTotal();
});
</script>
@endpush
