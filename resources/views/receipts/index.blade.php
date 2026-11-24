
@extends('layouts.app')

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';

    $baseFilters = request()->except('page');

    $typeLabels = [
        'all' => $isArabic ? 'الكل' : 'All',
        'manual' => $isArabic ? 'السندات اليدوية' : 'Manual Receipts',
        'payment' => $isArabic ? 'دفعات الفواتير' : 'Invoice Payments',
    ];

    $periodLabels = [
        'month' => $isArabic ? 'شهري' : 'Monthly',
        'year' => $isArabic ? 'سنوي' : 'Yearly',
        'custom' => $isArabic ? 'فترة مخصصة' : 'Custom Range',
    ];
@endphp

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                {{ $isArabic ? 'سندات القبض' : 'Receipt Vouchers' }}
            </h2>

            <p class="text-muted mb-0">
                {{ $isArabic ? 'إدارة ومتابعة جميع المقبوضات' : 'Manage and track all collected payments' }}
            </p>
        </div>

        <a href="{{ route('receipts.create') }}"
           class="btn px-4 py-2"
           style="background:#17243a;color:white;border-radius:9px;font-weight:600;">

            <i class="fas fa-plus me-1"></i>
            {{ $isArabic ? 'إضافة سند قبض' : 'Add Receipt Voucher' }}
        </a>
    </div>

    {{-- Type Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex flex-wrap gap-2">

                @foreach($typeLabels as $key => $label)

                    <a href="{{ route('receipts.index', array_merge($baseFilters, ['type' => $key])) }}"
                       class="btn {{ $type === $key ? 'btn-primary' : 'btn-outline-secondary' }}">

                        {{ $label }}

                    </a>

                @endforeach

            </div>

        </div>
    </div>

    {{-- Period Filters --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                {{ $isArabic ? 'الفترة والإحصائيات' : 'Period & Statistics Filters' }}
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('receipts.index') }}" method="GET">

                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="search" value="{{ request('search') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            {{ $isArabic ? 'نوع الإحصائيات' : 'Statistics Period' }}
                        </label>

                        <select name="period" id="periodSelect" class="form-select">

                            @foreach($periodLabels as $key => $label)

                                <option value="{{ $key }}" {{ $period === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3" id="monthField">

                        <label class="form-label fw-semibold">
                            {{ $isArabic ? 'الشهر' : 'Month' }}
                        </label>

                        <select name="month" class="form-select">

                            @for($i = 1; $i <= 12; $i++)

                                <option value="{{ $i }}" {{ (int)$month === $i ? 'selected' : '' }}>

                                    {{ $isArabic
                                        ? ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'][$i-1]
                                        : date('F', mktime(0,0,0,$i,1)) }}

                                </option>

                            @endfor

                        </select>

                    </div>

                    <div class="col-md-3" id="yearField">

                        <label class="form-label fw-semibold">
                            {{ $isArabic ? 'السنة' : 'Year' }}
                        </label>

                        <select name="year" class="form-select">

                            @for($y = now()->year; $y >= 2020; $y--)

                                <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>

                            @endfor

                        </select>

                    </div>

                    <div class="col-md-3 custom-field">

                        <label class="form-label fw-semibold">
                            {{ $isArabic ? 'من تاريخ' : 'From Date' }}
                        </label>

                        <input type="date"
                               name="from"
                               class="form-control"
                               value="{{ request('from') }}">

                    </div>

                    <div class="col-md-3 custom-field">

                        <label class="form-label fw-semibold">
                            {{ $isArabic ? 'إلى تاريخ' : 'To Date' }}
                        </label>

                        <input type="date"
                               name="to"
                               class="form-control"
                               value="{{ request('to') }}">

                    </div>

                    <div class="col-md-3">

                        <button type="submit" class="btn btn-primary w-100">

                            <i class="fas fa-filter me-1"></i>

                            {{ $isArabic ? 'تطبيق الفلتر' : 'Apply Filter' }}

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        {{ $isArabic ? 'عدد السندات' : 'Total Receipts' }}
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalReceipts) }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        {{ $isArabic ? 'إجمالي المقبوضات' : 'Total Collected' }}
                    </div>

                    <h3 class="fw-bold text-success mb-0">
                        {{ number_format($totalAmount, 2) }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        {{ $isArabic ? 'الفترة المحددة' : 'Selected Period' }}
                    </div>

                    <h6 class="fw-bold mb-0">
                        {{ $startDate->format('Y-m-d') }}
                        <span class="text-muted">—</span>
                        {{ $endDate->format('Y-m-d') }}
                    </h6>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        {{ $isArabic ? 'السندات اليدوية' : 'Manual Receipts' }}
                    </div>

                    <h4 class="fw-bold mb-1">
                        {{ number_format($manualCount) }}
                    </h4>

                    <div class="text-success fw-semibold">
                        {{ number_format($manualTotal, 2) }}
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        {{ $isArabic ? 'دفعات الفواتير' : 'Invoice Payments' }}
                    </div>

                    <h4 class="fw-bold mb-1">
                        {{ number_format($paymentCount) }}
                    </h4>

                    <div class="text-success fw-semibold">
                        {{ number_format($paymentTotal, 2) }}
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Search --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form action="{{ route('receipts.index') }}" method="GET">

                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="from" value="{{ request('from') }}">
                <input type="hidden" name="to" value="{{ request('to') }}">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="{{ $isArabic ? 'ابحث برقم السند أو الفاتورة أو الاسم...' : 'Search by receipt, invoice or name...' }}">

                    </div>

                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary w-100">
                            {{ $isArabic ? 'بحث' : 'Search' }}
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Receipts Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-bold">
                {{ $isArabic ? 'قائمة سندات القبض' : 'Receipt Vouchers List' }}
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>{{ $isArabic ? 'رقم السند' : 'Receipt No.' }}</th>
                            <th>{{ $isArabic ? 'نوع السند' : 'Source' }}</th>
                            <th>{{ $isArabic ? 'الفاتورة / الاسم' : 'Invoice / Name' }}</th>
                            <th>{{ $isArabic ? 'المبلغ' : 'Amount' }}</th>
                            <th>{{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}</th>
                            <th>{{ $isArabic ? 'تاريخ القبض' : 'Receipt Date' }}</th>
                            <th>{{ $isArabic ? 'الإجراءات' : 'Actions' }}</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($receipts as $receipt)

                            @php

                                $isManual = ($receipt->source ?? '') === 'manual';

                                if ($isManual) {

                                    $receiptNumber = $receipt->receipt_number;
                                    $displayName = $receipt->person_name;
                                    $invoiceNumber = '—';
                                    $receiptDate = $receipt->receipt_date;

                                } else {

                                    $patient = $receipt->invoice?->patient;

                                    $patientName =
                                        data_get($patient, 'full_name')
                                        ?? data_get($patient, 'name')
                                        ?? trim(
                                            data_get($patient, 'first_name', '') . ' ' .
                                            data_get($patient, 'last_name', '')
                                        );

                                    $receiptNumber = $receipt->payment_number;
                                    $displayName = $patientName ?: '—';
                                    $invoiceNumber = $receipt->invoice?->invoice_number ?? '—';
                                    $receiptDate = $receipt->payment_date;

                                }

                            @endphp

                            <tr>

                                <td class="fw-bold">
                                    {{ $receiptNumber }}
                                </td>

                                <td>

                                    @if($isManual)

                                        <span class="badge bg-warning text-dark">
                                            {{ $isArabic ? 'سند يدوي' : 'Manual Receipt' }}
                                        </span>

                                    @else

                                        <span class="badge bg-primary">
                                            {{ $isArabic ? 'دفعة فاتورة' : 'Invoice Payment' }}
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if(!$isManual)

                                        <div class="fw-semibold">
                                            {{ $displayName }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $isArabic ? 'فاتورة:' : 'Invoice:' }}
                                            {{ $invoiceNumber }}
                                        </small>

                                    @else

                                        {{ $displayName }}

                                    @endif

                                </td>

                                <td class="fw-bold text-success">
                                    {{ number_format((float)$receipt->amount, 2) }}
                                </td>

                                <td>

                                    @switch($receipt->payment_method)

                                        @case('cash')
                                            {{ $isArabic ? 'نقداً' : 'Cash' }}
                                            @break

                                        @case('card')
                                            {{ $isArabic ? 'بطاقة' : 'Card' }}
                                            @break

                                        @case('bank_transfer')
                                            {{ $isArabic ? 'تحويل بنكي' : 'Bank Transfer' }}
                                            @break

                                        @case('cliq')
                                            CliQ
                                            @break

                                        @default
                                            {{ $receipt->payment_method }}

                                    @endswitch

                                </td>

                                <td>
                                    {{ $receiptDate ? \Carbon\Carbon::parse($receiptDate)->format('Y-m-d') : '—' }}
                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        @if($isManual)

                                            <a href="{{ route('receipts.manual.show', $receipt->id) }}"
                                               class="btn btn-sm btn-outline-primary">

                                                {{ $isArabic ? 'عرض' : 'View' }}

                                            </a>

                                            <a href="{{ route('receipts.manual.print', $receipt->id) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-secondary">

                                                {{ $isArabic ? 'طباعة' : 'Print' }}

                                            </a>

                                        @else

                                            <a href="{{ route('receipts.show', $receipt->id) }}"
                                               class="btn btn-sm btn-outline-primary">

                                                {{ $isArabic ? 'عرض' : 'View' }}

                                            </a>

                                            <a href="{{ route('receipts.print', $receipt->id) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-secondary">

                                                {{ $isArabic ? 'طباعة' : 'Print' }}

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5 text-muted">

                                    {{ $isArabic ? 'لا توجد سندات قبض لهذه الفترة' : 'No receipts found for this period' }}

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($receipts->hasPages())

            <div class="card-footer bg-white">
                {{ $receipts->links() }}
            </div>

        @endif

    </div>

</div>

{{-- Period Filter Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const periodSelect = document.getElementById('periodSelect');

    const monthField = document.getElementById('monthField');
    const yearField = document.getElementById('yearField');

    const customFields = document.querySelectorAll('.custom-field');

    function updatePeriodFields() {

        const selected = periodSelect.value;

        monthField.style.display = selected === 'month' ? '' : 'none';

        yearField.style.display = selected === 'custom' ? 'none' : '';

        customFields.forEach(function (field) {
            field.style.display = selected === 'custom' ? '' : 'none';
        });

    }

    periodSelect.addEventListener('change', updatePeriodFields);

    updatePeriodFields();

});
</script>

@endsection
