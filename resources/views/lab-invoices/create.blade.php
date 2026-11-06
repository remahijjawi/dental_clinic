
@extends('layouts.app')

@section('content')

<style>
    .lab-invoice-form-page {
        padding: 25px;
        color: #263449;
    }

    .lab-invoice-header {
        margin-bottom: 25px;
    }

    .lab-invoice-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lab-invoice-header p {
        color: #8993a4;
        margin: 0;
    }

    .lab-invoice-form-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 28px;
        max-width: 1000px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .lab-invoice-section-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        padding-bottom: 13px;
        margin: 10px 0 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .lab-invoice-form-page .form-label {
        color: #46536a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .lab-invoice-form-page .form-control,
    .lab-invoice-form-page .form-select {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 13px;
        min-height: 44px;
    }

    .lab-invoice-form-page .form-control:focus,
    .lab-invoice-form-page .form-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .lab-invoice-form-page textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .lab-invoice-required {
        color: #c04a50;
    }

    .lab-invoice-summary {
        background: #f8f6f0;
        border: 1px solid #eee5d2;
        border-radius: 12px;
        padding: 20px;
        margin-top: 22px;
    }

    .lab-invoice-summary h6 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .lab-summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 9px 0;
        border-bottom: 1px solid #eae4d7;
        color: #657187;
        font-size: 13px;
    }

    .lab-summary-row:last-child {
        border-bottom: none;
    }

    .lab-summary-row strong {
        color: #172b4d;
    }

    .lab-summary-total {
        font-size: 17px;
        font-weight: 700;
        color: #b18d47 !important;
    }

    .lab-invoice-hint {
        color: #8993a4;
        font-size: 11px;
        margin-top: 6px;
    }

    .lab-invoice-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .lab-invoice-btn-primary {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .lab-invoice-btn-primary:hover {
        background: #243e68;
        color: white;
    }

    .lab-invoice-btn-secondary {
        background: #f1f3f6;
        color: #536176;
        border-radius: 8px;
        padding: 11px 22px;
        text-decoration: none;
        font-weight: 600;
    }

    .lab-invoice-btn-secondary:hover {
        background: #e5e8ed;
        color: #263449;
    }

    @media (max-width: 768px) {
        .lab-invoice-form-page { padding: 15px; }
        .lab-invoice-form-card { padding: 18px; }
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';
    $selectedOrderId = old('lab_order_id', request('lab_order_id'));
@endphp

<div class="lab-invoice-form-page">

    <div class="lab-invoice-header">
        <h2>
            <i class="fas fa-file-invoice-dollar me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'إنشاء فاتورة مختبر' : 'Create Laboratory Invoice' }}
        </h2>

        <p>
            {{ $isArabic
                ? 'إنشاء فاتورة مستقلة مرتبطة بطلب مختبر.'
                : 'Create a separate invoice linked to a laboratory order.' }}
        </p>
    </div>

    <div class="lab-invoice-form-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>
                    {{ $isArabic ? 'يرجى تصحيح الأخطاء التالية:' : 'Please correct the following errors:' }}
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lab-invoices.store') }}" method="POST">
            @csrf

            {{-- Order Selection --}}
            <h5 class="lab-invoice-section-title">
                <i class="fas fa-file-medical me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'طلب المختبر' : 'Laboratory Order' }}
            </h5>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">
                        {{ $isArabic ? 'اختيار طلب المختبر' : 'Select Laboratory Order' }}
                        <span class="lab-invoice-required">*</span>
                    </label>

                    <select name="lab_order_id"
                            id="lab_order_id"
                            class="form-select"
                            required>

                        <option value="" data-price="0">
                            {{ $isArabic ? 'اختاري طلب المختبر' : 'Select an Order' }}
                        </option>

                        @foreach($orders as $order)
                            <option value="{{ $order->id }}"
                                    data-price="{{ $order->price }}"
                                {{ $selectedOrderId == $order->id ? 'selected' : '' }}>

                                {{ $order->order_number }}
                                — {{ $order->patient->name ?? '' }}
                                — {{ $order->laboratory->name ?? '' }}
                                — {{ $order->work_type }}

                            </option>
                        @endforeach

                    </select>

                    <div class="lab-invoice-hint">
                        {{ $isArabic
                            ? 'تظهر هنا الطلبات التي لم تصدر لها فاتورة بعد.'
                            : 'Only orders without an existing invoice are listed.' }}
                    </div>
                </div>

            </div>

            {{-- Invoice Dates --}}
            <h5 class="lab-invoice-section-title mt-4">
                <i class="fas fa-calendar-alt me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'معلومات الفاتورة' : 'Invoice Information' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ إصدار الفاتورة' : 'Issue Date' }}
                        <span class="lab-invoice-required">*</span>
                    </label>

                    <input type="date"
                           name="issue_date"
                           class="form-control"
                           value="{{ old('issue_date', now()->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ الاستحقاق (اختياري)' : 'Due Date (Optional)' }}
                    </label>

                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="{{ old('due_date') }}">
                </div>

            </div>

            {{-- Financial Information --}}
            <h5 class="lab-invoice-section-title mt-4">
                <i class="fas fa-coins me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'التفاصيل المالية' : 'Financial Details' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'الخصم' : 'Discount' }}
                    </label>

                    <input type="number"
                           name="discount"
                           id="discount"
                           class="form-control"
                           value="{{ old('discount', '0.00') }}"
                           min="0"
                           step="0.01">

                    <div class="lab-invoice-hint">
                        {{ $isArabic
                            ? 'يتم تحديد الإجمالي تلقائياً من سعر الطلب بعد الخصم.'
                            : 'The total is calculated from the order price after discount.' }}
                    </div>
                </div>

            </div>

            {{-- Payment Type --}}
            <h5 class="lab-invoice-section-title mt-4">
                <i class="fas fa-wallet me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'طريقة الدفع' : 'Payment Type' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'نوع الدفع' : 'Payment Type' }}
                        <span class="lab-invoice-required">*</span>
                    </label>

                    <select name="payment_type"
                            id="payment_type"
                            class="form-select"
                            required>

                        <option value="full" {{ old('payment_type', 'full') == 'full' ? 'selected' : '' }}>
                            {{ $isArabic ? 'دفع كامل' : 'Full Payment' }}
                        </option>

                        <option value="installments" {{ old('payment_type') == 'installments' ? 'selected' : '' }}>
                            {{ $isArabic ? 'أقساط' : 'Installments' }}
                        </option>

                    </select>
                </div>

                <div class="col-md-6" id="payment_method_wrapper">
                    <label class="form-label">
                        {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
                        <span class="lab-invoice-required">*</span>
                    </label>

                    <select name="payment_method"
                            id="payment_method"
                            class="form-select">

                        <option value="">
                            {{ $isArabic ? 'اختاري طريقة الدفع' : 'Select Payment Method' }}
                        </option>

                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                            {{ $isArabic ? 'نقداً' : 'Cash' }}
                        </option>

                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                            {{ $isArabic ? 'بطاقة' : 'Card' }}
                        </option>

                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                            {{ $isArabic ? 'تحويل بنكي' : 'Bank Transfer' }}
                        </option>

                        <option value="cliq" {{ old('payment_method') == 'cliq' ? 'selected' : '' }}>
                            CliQ
                        </option>

                    </select>
                </div>

                <div class="col-md-6" id="installments_wrapper" style="display:none;">
                    <label class="form-label">
                        {{ $isArabic ? 'عدد الأقساط الكلي' : 'Total Number of Installments' }}
                        <span class="lab-invoice-required">*</span>
                    </label>

                    <input type="number"
                           name="installments_count"
                           id="installments_count"
                           class="form-control"
                           min="2"
                           max="120"
                           value="{{ old('installments_count') }}"
                           placeholder="2">

                    <div class="lab-invoice-hint">
                        {{ $isArabic
                            ? 'يتم تسجيل كل دفعة لاحقاً مع اختيار طريقة الدفع الخاصة بها.'
                            : 'Each payment will be recorded later with its own payment method.' }}
                    </div>
                </div>

            </div>

            {{-- Invoice Summary --}}
            <div class="lab-invoice-summary">

                <h6>
                    <i class="fas fa-calculator me-2" style="color:#c6a45c;"></i>
                    {{ $isArabic ? 'ملخص الفاتورة' : 'Invoice Summary' }}
                </h6>

                <div class="lab-summary-row">
                    <span>{{ $isArabic ? 'قيمة الطلب' : 'Order Subtotal' }}</span>
                    <strong id="summary_subtotal">0.00</strong>
                </div>

                <div class="lab-summary-row">
                    <span>{{ $isArabic ? 'الخصم' : 'Discount' }}</span>
                    <strong id="summary_discount">0.00</strong>
                </div>

                <div class="lab-summary-row">
                    <span>{{ $isArabic ? 'الإجمالي النهائي' : 'Final Total' }}</span>
                    <strong class="lab-summary-total" id="summary_total">0.00</strong>
                </div>

            </div>

            {{-- Notes --}}
            <h5 class="lab-invoice-section-title mt-4">
                <i class="fas fa-sticky-note me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'ملاحظات' : 'Notes' }}
            </h5>

            <div class="row g-3">
                <div class="col-12">
                    <textarea name="notes"
                              class="form-control"
                              placeholder="{{ $isArabic ? 'ملاحظات إضافية على الفاتورة...' : 'Additional invoice notes...' }}">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="lab-invoice-actions">

                <a href="{{ route('lab-invoices.index') }}" class="lab-invoice-btn-secondary">
                    {{ $isArabic ? 'إلغاء' : 'Cancel' }}
                </a>

                <button type="submit" class="lab-invoice-btn-primary">
                    <i class="fas fa-save me-1"></i>
                    {{ $isArabic ? 'إنشاء الفاتورة' : 'Create Invoice' }}
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const orderSelect = document.getElementById('lab_order_id');
    const discountInput = document.getElementById('discount');

    const paymentType = document.getElementById('payment_type');
    const paymentMethod = document.getElementById('payment_method');
    const installmentsCount = document.getElementById('installments_count');

    const paymentMethodWrapper = document.getElementById('payment_method_wrapper');
    const installmentsWrapper = document.getElementById('installments_wrapper');

    const subtotalDisplay = document.getElementById('summary_subtotal');
    const discountDisplay = document.getElementById('summary_discount');
    const totalDisplay = document.getElementById('summary_total');

    function updateSummary() {
        const selectedOption = orderSelect.options[orderSelect.selectedIndex];

        const subtotal = Math.max(0, parseFloat(selectedOption.dataset.price) || 0);
        const discount = Math.max(0, parseFloat(discountInput.value) || 0);
        const total = Math.max(0, subtotal - discount);

        subtotalDisplay.textContent = subtotal.toFixed(2);
        discountDisplay.textContent = discount.toFixed(2);
        totalDisplay.textContent = total.toFixed(2);

        discountInput.max = subtotal;
    }

    function updatePaymentFields() {
        const isInstallments = paymentType.value === 'installments';

        paymentMethodWrapper.style.display = isInstallments ? 'none' : 'block';
        installmentsWrapper.style.display = isInstallments ? 'block' : 'none';

        paymentMethod.required = !isInstallments;
        installmentsCount.required = isInstallments;
    }

    orderSelect.addEventListener('change', updateSummary);
    discountInput.addEventListener('input', updateSummary);
    paymentType.addEventListener('change', updatePaymentFields);

    updateSummary();
    updatePaymentFields();
});
</script>

@endsection
