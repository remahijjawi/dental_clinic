
@extends('layouts.app')

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';
    $patient = $payment->invoice?->patient;

    $patientName =
        data_get($patient, 'full_name')
        ?? data_get($patient, 'name')
        ?? trim(
            (data_get($patient, 'first_name', '') . ' ' .
            data_get($patient, 'last_name', ''))
        );
@endphp

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                {{ $isArabic ? 'تفاصيل سند القبض' : 'Receipt Voucher Details' }}
            </h2>

            <p class="text-muted mb-0">
                {{ $payment->payment_number }}
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('receipts.index') }}" class="btn btn-outline-secondary">
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>

            <a
                href="{{ route('receipts.print', $payment->id) }}"
                target="_blank"
                class="btn btn-primary"
            >
                {{ $isArabic ? 'طباعة السند' : 'Print Receipt' }}
            </a>

        </div>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="text-center mb-4">

                <h3 class="fw-bold">
                    {{ $isArabic ? 'سند قبض' : 'Receipt Voucher' }}
                </h3>

                <div class="text-muted">
                    Dental Elite
                </div>

                <div class="mt-2 fw-bold text-primary">
                    {{ $payment->payment_number }}
                </div>

            </div>

            <hr>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'اسم المريض' : 'Patient Name' }}
                    </div>

                    <div class="fw-bold">
                        {{ $patientName ?: '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'رقم الفاتورة' : 'Invoice Number' }}
                    </div>

                    <div class="fw-bold">
                        {{ $payment->invoice?->invoice_number ?? '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'تاريخ القبض' : 'Payment Date' }}
                    </div>

                    <div class="fw-bold">
                        {{ $payment->payment_date?->format('Y-m-d') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
                    </div>

                    <div class="fw-bold">
                        @switch($payment->payment_method)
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
                                {{ $payment->payment_method }}
                        @endswitch
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'رقم المرجع' : 'Reference Number' }}
                    </div>

                    <div class="fw-bold">
                        {{ $payment->reference_number ?: '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'المبلغ المقبوض' : 'Received Amount' }}
                    </div>

                    <div class="fw-bold text-success fs-4">
                        {{ number_format((float) $payment->amount, 2) }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="text-muted mb-1">
                        {{ $isArabic ? 'ملاحظات' : 'Notes' }}
                    </div>

                    <div class="fw-bold">
                        {{ $payment->notes ?: '—' }}
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div class="text-center text-muted">
                {{ $isArabic ? 'شكراً لزيارتكم' : 'Thank you for your visit' }}
            </div>

        </div>

    </div>

</div>

@endsection
