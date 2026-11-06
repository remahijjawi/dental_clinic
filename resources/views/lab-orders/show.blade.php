
@extends('layouts.app')

@section('content')

<style>
    .lab-order-details {
        padding: 25px;
        color: #263449;
    }

    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .details-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .details-header p {
        color: #8993a4;
        margin: 0;
    }

    .details-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .details-card-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .order-profile {
        display: flex;
        align-items: center;
        gap: 17px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 22px;
    }

    .order-profile-icon {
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

    .order-profile h3 {
        color: #172b4d;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .order-number-label {
        color: #8993a4;
        font-size: 12px;
    }

    .order-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-new {
        background: #eaf1fb;
        color: #315d98;
    }

    .status-in-progress {
        background: #fff5df;
        color: #a77b20;
    }

    .status-ready {
        background: #e8f6ee;
        color: #26834d;
    }

    .status-received {
        background: #eeeafb;
        color: #6652a0;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 22px;
    }

    .details-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .details-item-icon {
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

    .details-item small {
        display: block;
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .details-item strong {
        color: #344158;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .details-item a {
        color: #315d98;
        text-decoration: none;
    }

    .details-notes {
        background: #faf9f6;
        border: 1px solid #f0eadc;
        border-radius: 9px;
        padding: 16px;
        color: #596579;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .invoice-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .invoice-paid {
        background: #e8f6ee;
        color: #26834d;
    }

    .invoice-unpaid {
        background: #fcebec;
        color: #c04a50;
    }

    .invoice-partial {
        background: #fff5df;
        color: #a77b20;
    }

    .details-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .details-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
    }

    .btn-edit {
        background: #fff5df;
        color: #a77b20;
    }

    .btn-back {
        background: #f1f3f6;
        color: #536176;
    }

    .btn-invoice {
        background: #172b4d;
        color: white;
    }

    .btn-new-invoice {
        background: #c6a45c;
        color: white;
    }

    .details-btn:hover {
        opacity: .85;
    }

    @media (max-width: 768px) {
        .lab-order-details { padding: 15px; }
        .details-card { padding: 18px; }
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';

    $statusLabels = [
        'new' => $isArabic ? 'جديد' : 'New',
        'in_progress' => $isArabic ? 'قيد التنفيذ' : 'In Progress',
        'ready' => $isArabic ? 'جاهز' : 'Ready',
        'received' => $isArabic ? 'تم الاستلام' : 'Received',
    ];

    $statusClasses = [
        'new' => 'status-new',
        'in_progress' => 'status-in-progress',
        'ready' => 'status-ready',
        'received' => 'status-received',
    ];

    $invoiceStatusLabels = [
        'paid' => $isArabic ? 'مدفوعة' : 'Paid',
        'unpaid' => $isArabic ? 'غير مدفوعة' : 'Unpaid',
        'partially_paid' => $isArabic ? 'مدفوعة جزئياً' : 'Partially Paid',
        'cancelled' => $isArabic ? 'ملغاة' : 'Cancelled',
    ];

    $invoiceStatusClasses = [
        'paid' => 'invoice-paid',
        'unpaid' => 'invoice-unpaid',
        'partially_paid' => 'invoice-partial',
        'cancelled' => 'invoice-unpaid',
    ];
@endphp

<div class="lab-order-details">

    {{-- Header --}}
    <div class="details-header">
        <div>
            <h2>
                <i class="fas fa-file-medical me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'تفاصيل طلب المختبر' : 'Laboratory Order Details' }}
            </h2>

            <p>
                {{ $isArabic
                    ? 'معلومات الطلب والمريض والمختبر والفاتورة المرتبطة.'
                    : 'Order, patient, laboratory and invoice information.' }}
            </p>
        </div>

        <div class="details-actions">
            <a href="{{ route('lab-orders.edit', $order->id) }}" class="details-btn btn-edit">
                <i class="fas fa-edit"></i>
                {{ $isArabic ? 'تعديل الطلب' : 'Edit Order' }}
            </a>

            <a href="{{ route('lab-orders.index') }}" class="details-btn btn-back">
                <i class="fas fa-arrow-left"></i>
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>
        </div>
    </div>

    {{-- Order Overview --}}
    <div class="details-card">

        <div class="order-profile">
            <div class="order-profile-icon">
                <i class="fas fa-file-medical"></i>
            </div>

            <div>
                <h3>{{ $order->work_type }}</h3>

                <div class="order-number-label">
                    {{ $isArabic ? 'رقم الطلب:' : 'Order Number:' }}
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="mt-2">
                    <span class="order-status {{ $statusClasses[$order->status] ?? 'status-new' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
            </div>
        </div>

        <h5 class="details-card-title">
            <i class="fas fa-info-circle me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'معلومات الطلب' : 'Order Information' }}
        </h5>

        <div class="details-grid">

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-user"></i></div>
                <div>
                    <small>{{ $isArabic ? 'المريض' : 'Patient' }}</small>
                    <strong>{{ $order->patient->name ?? '—' }}</strong>
                </div>
            </div>

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-flask"></i></div>
                <div>
                    <small>{{ $isArabic ? 'المختبر' : 'Laboratory' }}</small>
                    <strong>
                        @if($order->laboratory)
                            <a href="{{ route('laboratories.show', $order->laboratory->id) }}">
                                {{ $order->laboratory->name }}
                            </a>
                        @else
                            —
                        @endif
                    </strong>
                </div>
            </div>

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-tools"></i></div>
                <div>
                    <small>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</small>
                    <strong>{{ $order->work_type }}</strong>
                </div>
            </div>

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-coins"></i></div>
                <div>
                    <small>{{ $isArabic ? 'السعر' : 'Price' }}</small>
                    <strong>{{ number_format((float) $order->price, 2) }}</strong>
                </div>
            </div>

        </div>

    </div>

    {{-- Dates --}}
    <div class="details-card">

        <h5 class="details-card-title">
            <i class="fas fa-calendar-alt me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'تواريخ الطلب' : 'Order Timeline' }}
        </h5>

        <div class="details-grid">

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-calendar-plus"></i></div>
                <div>
                    <small>{{ $isArabic ? 'تاريخ الطلب' : 'Order Date' }}</small>
                    <strong>{{ $order->order_date?->format('Y-m-d') ?? '—' }}</strong>
                </div>
            </div>

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <small>{{ $isArabic ? 'موعد التسليم المتوقع' : 'Expected Delivery Date' }}</small>
                    <strong>{{ $order->expected_delivery_date?->format('Y-m-d') ?? '—' }}</strong>
                </div>
            </div>

            <div class="details-item">
                <div class="details-item-icon"><i class="fas fa-box-open"></i></div>
                <div>
                    <small>{{ $isArabic ? 'تاريخ الاستلام' : 'Received Date' }}</small>
                    <strong>{{ $order->received_date?->format('Y-m-d') ?? '—' }}</strong>
                </div>
            </div>

        </div>

    </div>

    {{-- Notes --}}
    @if($order->notes)
        <div class="details-card">
            <h5 class="details-card-title">
                <i class="fas fa-sticky-note me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'ملاحظات الطلب' : 'Order Notes' }}
            </h5>

            <div class="details-notes">{{ $order->notes }}</div>
        </div>
    @endif

    {{-- Separate Laboratory Invoice --}}
    <div class="details-card">

        <h5 class="details-card-title">
            <i class="fas fa-file-invoice-dollar me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'فاتورة المختبر' : 'Laboratory Invoice' }}
        </h5>

        @if($order->labInvoice)

            <div class="details-grid">

                <div class="details-item">
                    <div class="details-item-icon"><i class="fas fa-hashtag"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'رقم الفاتورة' : 'Invoice Number' }}</small>
                        <strong>{{ $order->labInvoice->invoice_number }}</strong>
                    </div>
                </div>

                <div class="details-item">
                    <div class="details-item-icon"><i class="fas fa-calendar"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'تاريخ الفاتورة' : 'Invoice Date' }}</small>
                        <strong>{{ $order->labInvoice->issue_date?->format('Y-m-d') ?? '—' }}</strong>
                    </div>
                </div>

                <div class="details-item">
                    <div class="details-item-icon"><i class="fas fa-money-bill-wave"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'إجمالي الفاتورة' : 'Invoice Total' }}</small>
                        <strong>{{ number_format((float) $order->labInvoice->total, 2) }}</strong>
                    </div>
                </div>

                <div class="details-item">
                    <div class="details-item-icon"><i class="fas fa-wallet"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'المبلغ المتبقي' : 'Remaining Balance' }}</small>
                        <strong>{{ number_format((float) $order->labInvoice->balance, 2) }}</strong>
                    </div>
                </div>

                <div class="details-item">
                    <div class="details-item-icon"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <small>{{ $isArabic ? 'حالة الفاتورة' : 'Invoice Status' }}</small>
                        <strong>
                            <span class="invoice-status {{ $invoiceStatusClasses[$order->labInvoice->status] ?? 'invoice-unpaid' }}">
                                {{ $invoiceStatusLabels[$order->labInvoice->status] ?? $order->labInvoice->status }}
                            </span>
                        </strong>
                    </div>
                </div>

            </div>

            <div class="mt-4">
                <a href="{{ route('lab-invoices.show', $order->labInvoice->id) }}"
                   class="details-btn btn-invoice">
                    <i class="fas fa-eye"></i>
                    {{ $isArabic ? 'عرض الفاتورة' : 'View Invoice' }}
                </a>
            </div>

        @else

            <p class="text-muted mb-3">
                {{ $isArabic
                    ? 'لا توجد فاتورة مرتبطة بهذا الطلب حتى الآن.'
                    : 'No invoice has been created for this order yet.' }}
            </p>

            @if(in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                <a href="{{ route('lab-invoices.create', ['lab_order_id' => $order->id]) }}"
                   class="details-btn btn-new-invoice">
                    <i class="fas fa-plus"></i>
                    {{ $isArabic ? 'إنشاء فاتورة مختبر' : 'Create Laboratory Invoice' }}
                </a>
            @endif

        @endif

    </div>

</div>

@endsection
