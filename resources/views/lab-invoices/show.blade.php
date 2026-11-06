
@extends('layouts.app')

@section('content')

<style>
    .lab-invoice-details {
        padding: 25px;
        color: #263449;
    }

    .invoice-details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .invoice-details-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .invoice-details-header p {
        color: #8993a4;
        margin: 0;
    }

    .invoice-details-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .invoice-card-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .invoice-profile {
        display: flex;
        align-items: center;
        gap: 17px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 22px;
    }

    .invoice-profile-icon {
        width: 65px;
        height: 65px;
        border-radius: 14px;
        background: #f8f3e8;
        color: #c6a45c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .invoice-profile h3 {
        color: #172b4d;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .invoice-profile small {
        color: #8993a4;
    }

    .invoice-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 22px;
    }

    .invoice-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .invoice-info-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #f8f3e8;
        color: #b18d47;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .invoice-info-item small {
        display: block;
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .invoice-info-item strong {
        color: #344158;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .invoice-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-paid {
        background: #e8f6ee;
        color: #26834d;
    }

    .status-unpaid {
        background: #fcebec;
        color: #c04a50;
    }

    .status-partial {
        background: #fff5df;
        color: #a77b20;
    }

    .status-cancelled {
        background: #eeeafb;
        color: #6652a0;
    }

    .invoice-financial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 15px;
    }

    .financial-box {
        border: 1px solid #edf0f4;
        border-radius: 11px;
        padding: 17px;
        background: #fff;
    }

    .financial-box small {
        display: block;
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .financial-box strong {
        color: #172b4d;
        font-size: 21px;
        font-weight: 700;
    }

    .financial-box.paid strong {
        color: #26834d;
    }

    .financial-box.balance strong {
        color: #c04a50;
    }

    .invoice-progress {
        margin-top: 22px;
    }

    .invoice-progress-label {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #657187;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .invoice-progress-track {
        height: 9px;
        background: #edf0f4;
        border-radius: 20px;
        overflow: hidden;
    }

    .invoice-progress-bar {
        height: 100%;
        background: #c6a45c;
        border-radius: 20px;
    }

    .invoice-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .invoice-table th {
        background: #f7f8fa;
        color: #657187;
        font-size: 12px;
        font-weight: 600;
        padding: 14px;
        text-align: start;
        white-space: nowrap;
    }

    .invoice-table td {
        padding: 14px;
        border-bottom: 1px solid #f0f1f4;
        color: #46536a;
        font-size: 13px;
        vertical-align: middle;
    }

    .invoice-table tr:last-child td {
        border-bottom: none;
    }

    .payment-number {
        color: #172b4d;
        font-weight: 700;
    }

    .payment-amount {
        color: #26834d;
        font-weight: 700;
    }

    .payment-method {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f1f3f6;
        color: #536176;
        font-size: 11px;
        font-weight: 600;
    }

    .payment-form .form-label {
        color: #46536a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .payment-form .form-control,
    .payment-form .form-select {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 13px;
        min-height: 44px;
    }

    .payment-form .form-control:focus,
    .payment-form .form-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .payment-form textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .payment-submit {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .payment-submit:hover {
        background: #243e68;
    }

    .invoice-notes {
        background: #faf9f6;
        border: 1px solid #f0eadc;
        border-radius: 9px;
        padding: 16px;
        color: #596579;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .invoice-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .invoice-print-btn {
        background: #172b4d;
        color: white;
    }

    .invoice-back-btn {
        background: #f1f3f6;
        color: #536176;
    }

    .invoice-action-btn:hover {
        opacity: .85;
    }

    .payment-empty {
        text-align: center;
        padding: 30px 15px;
        color: #8993a4;
    }

    .payment-empty i {
        color: #c6a45c;
        font-size: 30px;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .lab-invoice-details {
            padding: 15px;
        }

        .invoice-details-card {
            padding: 18px;
        }
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';

    $statusLabels = [
        'paid' => $isArabic ? 'مدفوعة' : 'Paid',
        'unpaid' => $isArabic ? 'غير مدفوعة' : 'Unpaid',
        'partially_paid' => $isArabic ? 'مدفوعة جزئياً' : 'Partially Paid',
        'cancelled' => $isArabic ? 'ملغاة' : 'Cancelled',
    ];

    $statusClasses = [
        'paid' => 'status-paid',
        'unpaid' => 'status-unpaid',
        'partially_paid' => 'status-partial',
        'cancelled' => 'status-cancelled',
    ];

    $paymentMethods = [
        'cash' => $isArabic ? 'نقداً' : 'Cash',
        'card' => $isArabic ? 'بطاقة' : 'Card',
        'bank_transfer' => $isArabic ? 'تحويل بنكي' : 'Bank Transfer',
        'cliq' => 'CliQ',
    ];

    $totalInstallments = (int) $invoice->installments_count;
    $paidInstallments = $invoice->payments->count();

    $progress = (float) $invoice->total > 0
        ? min(100, ((float) $invoice->paid_amount / (float) $invoice->total) * 100)
        : 0;
@endphp

<div class="lab-invoice-details">

    {{-- Header --}}
    <div class="invoice-details-header">
        <div>
            <h2>
                <i class="fas fa-file-invoice-dollar me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'تفاصيل فاتورة المختبر' : 'Laboratory Invoice Details' }}
            </h2>

            <p>
                {{ $isArabic
                    ? 'تفاصيل الفاتورة والمدفوعات المرتبطة بها.'
                    : 'Invoice details and its associated payments.' }}
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('lab-invoices.print', $invoice->id) }}"
               target="_blank"
               class="invoice-action-btn invoice-print-btn">
                <i class="fas fa-print"></i>
                {{ $isArabic ? 'طباعة الفاتورة' : 'Print Invoice' }}
            </a>

            <a href="{{ route('lab-invoices.index') }}"
               class="invoice-action-btn invoice-back-btn">
                <i class="fas fa-arrow-left"></i>
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>
        </div>
    </div>

    {{-- Invoice Information --}}
    <div class="invoice-details-card">

        <div class="invoice-profile">
            <div class="invoice-profile-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>

            <div>
                <h3>{{ $invoice->invoice_number }}</h3>

                <small>
                    {{ $isArabic ? 'تاريخ الإصدار:' : 'Issue Date:' }}
                    {{ $invoice->issue_date?->format('Y-m-d') ?? '—' }}
                </small>

                <div class="mt-2">
                    <span class="invoice-status {{ $statusClasses[$invoice->status] ?? 'status-unpaid' }}">
                        {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                    </span>
                </div>
            </div>
        </div>

        <h5 class="invoice-card-title">
            <i class="fas fa-info-circle me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'معلومات الفاتورة والطلب' : 'Invoice & Order Information' }}
        </h5>

        <div class="invoice-details-grid">

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-hashtag"></i></div>
                <div>
                    <small>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</small>
                    <strong>{{ $invoice->labOrder->order_number ?? '—' }}</strong>
                </div>
            </div>

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-user"></i></div>
                <div>
                    <small>{{ $isArabic ? 'المريض' : 'Patient' }}</small>
                    <strong>{{ $invoice->labOrder->patient->name ?? '—' }}</strong>
                </div>
            </div>

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-flask"></i></div>
                <div>
                    <small>{{ $isArabic ? 'المختبر' : 'Laboratory' }}</small>
                    <strong>{{ $invoice->labOrder->laboratory->name ?? '—' }}</strong>
                </div>
            </div>

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-tools"></i></div>
                <div>
                    <small>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</small>
                    <strong>{{ $invoice->labOrder->work_type ?? '—' }}</strong>
                </div>
            </div>

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <small>{{ $isArabic ? 'تاريخ الاستحقاق' : 'Due Date' }}</small>
                    <strong>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</strong>
                </div>
            </div>

            <div class="invoice-info-item">
                <div class="invoice-info-icon"><i class="fas fa-wallet"></i></div>
                <div>
                    <small>{{ $isArabic ? 'نوع الدفع' : 'Payment Type' }}</small>
                    <strong>
                        {{ $invoice->payment_type == 'installments'
                            ? ($isArabic ? 'أقساط' : 'Installments')
                            : ($isArabic ? 'دفع كامل' : 'Full Payment') }}
                    </strong>
                </div>
            </div>

            @if($invoice->payment_type == 'installments')
                <div class="invoice-info-item">
                    <div class="invoice-info-icon"><i class="fas fa-list-ol"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'عدد الأقساط الكلي' : 'Total Installments' }}</small>
                        <strong>{{ $totalInstallments }}</strong>
                    </div>
                </div>

                <div class="invoice-info-item">
                    <div class="invoice-info-icon"><i class="fas fa-check-double"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'الأقساط المسجلة' : 'Recorded Installments' }}</small>
                        <strong>{{ $paidInstallments }} / {{ $totalInstallments }}</strong>
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Financial Summary --}}
    <div class="invoice-details-card">

        <h5 class="invoice-card-title">
            <i class="fas fa-coins me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'الملخص المالي' : 'Financial Summary' }}
        </h5>

        <div class="invoice-financial-grid">

            <div class="financial-box">
                <small>{{ $isArabic ? 'المجموع قبل الخصم' : 'Subtotal' }}</small>
                <strong>{{ number_format((float) $invoice->subtotal, 2) }}</strong>
            </div>

            <div class="financial-box">
                <small>{{ $isArabic ? 'الخصم' : 'Discount' }}</small>
                <strong>{{ number_format((float) $invoice->discount, 2) }}</strong>
            </div>

            <div class="financial-box">
                <small>{{ $isArabic ? 'الإجمالي النهائي' : 'Total' }}</small>
                <strong>{{ number_format((float) $invoice->total, 2) }}</strong>
            </div>

            <div class="financial-box paid">
                <small>{{ $isArabic ? 'المبلغ المدفوع' : 'Paid Amount' }}</small>
                <strong>{{ number_format((float) $invoice->paid_amount, 2) }}</strong>
            </div>

            <div class="financial-box balance">
                <small>{{ $isArabic ? 'المبلغ المتبقي' : 'Remaining Balance' }}</small>
                <strong>{{ number_format((float) $invoice->balance, 2) }}</strong>
            </div>

        </div>

        <div class="invoice-progress">
            <div class="invoice-progress-label">
                <span>{{ $isArabic ? 'نسبة السداد' : 'Payment Progress' }}</span>
                <strong>{{ number_format($progress, 1) }}%</strong>
            </div>

            <div class="invoice-progress-track">
                <div class="invoice-progress-bar"
                     style="width: {{ $progress }}%;">
                </div>
            </div>
        </div>

    </div>

    {{-- Payments History --}}
    <div class="invoice-details-card">

        <h5 class="invoice-card-title">
            <i class="fas fa-history me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'سجل الدفعات' : 'Payment History' }}
        </h5>

        @if($invoice->payments->count())

            <div class="table-responsive">
                <table class="invoice-table">

                    <thead>
                        <tr>
                            <th>{{ $isArabic ? 'رقم الدفعة' : 'Payment Number' }}</th>
                            <th>{{ $isArabic ? 'التاريخ' : 'Date' }}</th>
                            <th>{{ $isArabic ? 'المبلغ' : 'Amount' }}</th>
                            <th>{{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}</th>
                            <th>{{ $isArabic ? 'المرجع' : 'Reference' }}</th>
                            <th>{{ $isArabic ? 'ملاحظات' : 'Notes' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td class="payment-number">
                                    {{ $payment->payment_number }}
                                </td>

                                <td>
                                    {{ $payment->payment_date?->format('Y-m-d') ?? '—' }}
                                </td>

                                <td class="payment-amount">
                                    {{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td>
                                    <span class="payment-method">
                                        {{ $paymentMethods[$payment->payment_method] ?? $payment->payment_method }}
                                    </span>
                                </td>

                                <td>{{ $payment->reference_number ?: '—' }}</td>

                                <td>{{ $payment->notes ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="payment-empty">
                <i class="fas fa-receipt d-block"></i>
                <p class="mb-0">
                    {{ $isArabic ? 'لم يتم تسجيل أي دفعات لهذه الفاتورة.' : 'No payments have been recorded for this invoice.' }}
                </p>
            </div>

        @endif

    </div>

    {{-- Add Payment --}}
    @if($invoice->status != 'paid' && $invoice->status != 'cancelled' && (float) $invoice->balance > 0)

        <div class="invoice-details-card">

            <h5 class="invoice-card-title">
                <i class="fas fa-plus-circle me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'تسجيل دفعة جديدة' : 'Record New Payment' }}
            </h5>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lab-invoices.payments.store', $invoice->id) }}"
                  method="POST"
                  class="payment-form">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            {{ $isArabic ? 'المبلغ' : 'Amount' }}
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               min="0.01"
                               max="{{ $invoice->balance }}"
                               step="0.01"
                               value="{{ old('amount') }}"
                               placeholder="0.00"
                               required>

                        <small class="text-muted">
                            {{ $isArabic ? 'المتبقي: ' : 'Remaining: ' }}
                            {{ number_format((float) $invoice->balance, 2) }}
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            {{ $isArabic ? 'تاريخ الدفع' : 'Payment Date' }}
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="payment_date"
                               class="form-control"
                               value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
                            <span class="text-danger">*</span>
                        </label>

                        <select name="payment_method" class="form-select" required>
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

                    <div class="col-md-6">
                        <label class="form-label">
                            {{ $isArabic ? 'رقم المرجع (اختياري)' : 'Reference Number (Optional)' }}
                        </label>

                        <input type="text"
                               name="reference_number"
                               class="form-control"
                               value="{{ old('reference_number') }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            {{ $isArabic ? 'ملاحظات' : 'Notes' }}
                        </label>

                        <textarea name="notes"
                                  class="form-control"
                                  placeholder="{{ $isArabic ? 'ملاحظات إضافية حول الدفعة...' : 'Additional payment notes...' }}">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="payment-submit">
                            <i class="fas fa-save me-1"></i>
                            {{ $isArabic ? 'حفظ الدفعة' : 'Save Payment' }}
                        </button>
                    </div>

                </div>

            </form>

        </div>

    @elseif($invoice->status == 'paid')

        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            {{ $isArabic ? 'تم سداد هذه الفاتورة بالكامل.' : 'This invoice has been fully paid.' }}
        </div>

    @elseif($invoice->status == 'cancelled')

        <div class="alert alert-secondary">
            {{ $isArabic ? 'هذه الفاتورة ملغاة ولا يمكن تسجيل دفعات عليها.' : 'This invoice is cancelled and cannot receive payments.' }}
        </div>

    @endif

    {{-- Invoice Notes --}}
    @if($invoice->notes)
        <div class="invoice-details-card">
            <h5 class="invoice-card-title">
                <i class="fas fa-sticky-note me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'ملاحظات الفاتورة' : 'Invoice Notes' }}
            </h5>

            <div class="invoice-notes">{{ $invoice->notes }}</div>
        </div>
    @endif

</div>

@endsection
