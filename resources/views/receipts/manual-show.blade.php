
@extends('layouts.app')

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="container-fluid py-4" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                {{ $isArabic ? 'تفاصيل سند القبض' : 'Receipt Voucher Details' }}
            </h2>

            <p class="text-muted mb-0">
                {{ $isArabic ? 'عرض تفاصيل السند اليدوي' : 'View manual receipt details' }}
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('receipts.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i>
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>

            <a href="{{ route('receipts.manual.print', $voucher->id) }}"
               target="_blank"
               class="btn"
               style="background:#17243a;color:white;">
                <i class="fas fa-print"></i>
                {{ $isArabic ? 'طباعة السند' : 'Print Receipt' }}
            </a>

        </div>

    </div>

    <div class="card border-0 shadow-sm mx-auto" style="max-width:850px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h3 class="fw-bold" style="color:#17243a;">
                    Dental Elite
                </h3>

                <h5 class="mt-3">
                    {{ $isArabic ? 'سند قبض' : 'Receipt Voucher' }}
                </h5>

                <span class="badge mt-2"
                      style="background:#f5edda;color:#94742e;">
                    {{ $isArabic ? 'سند يدوي مستقل' : 'Standalone Manual Receipt' }}
                </span>
            </div>

            <hr>

            <div class="row g-4 mt-2">

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        {{ $isArabic ? 'رقم السند' : 'Receipt Number' }}
                    </div>
                    <div class="fw-bold fs-5">
                        {{ $voucher->receipt_number }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        {{ $isArabic ? 'تاريخ القبض' : 'Receipt Date' }}
                    </div>
                    <div class="fw-bold">
                        {{ $voucher->receipt_date?->format('Y-m-d') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        {{ $isArabic ? 'اسم الشخص' : 'Person Name' }}
                    </div>
                    <div class="fw-bold">
                        {{ $voucher->person_name }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
                    </div>
                    <div class="fw-bold">
                        @switch($voucher->payment_method)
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
                                {{ $voucher->payment_method }}
                        @endswitch
                    </div>
                </div>

            </div>

            <div class="rounded-3 p-4 mt-5 text-center"
                 style="background:#f8f6f0;border:1px solid #eee5d1;">

                <div class="text-muted mb-2">
                    {{ $isArabic ? 'المبلغ المستلم' : 'Received Amount' }}
                </div>

                <h2 class="fw-bold mb-0" style="color:#94742e;">
                    {{ number_format((float)$voucher->amount, 2) }}
                </h2>

            </div>

            <div class="text-center text-muted mt-5 small">
                {{ $isArabic ? 'شكراً لكم' : 'Thank you' }}
            </div>

        </div>
    </div>

</div>

@endsection
