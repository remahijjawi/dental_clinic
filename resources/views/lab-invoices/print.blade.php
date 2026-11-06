
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->invoice_number }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f2f3f5;
            font-family: Arial, sans-serif;
            color: #263449;
            padding: 30px 15px;
        }

        .print-container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 45px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 3px solid #c6a45c;
        }

        .brand-name {
            color: #172b4d;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .brand-subtitle {
            color: #a68a50;
            font-size: 12px;
            letter-spacing: 2px;
        }

        .invoice-title {
            color: #172b4d;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .invoice-number {
            color: #b18d47;
            font-weight: 700;
            font-size: 14px;
        }

        .section-title {
            color: #172b4d;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 17px;
            padding-bottom: 9px;
            border-bottom: 1px solid #e9edf2;
        }

        .info-section {
            margin-top: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px 25px;
        }

        .info-item small {
            display: block;
            color: #8993a4;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-item strong {
            color: #344158;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .invoice-table th {
            background: #172b4d;
            color: white;
            padding: 13px;
            font-size: 12px;
            text-align: start;
        }

        .invoice-table td {
            padding: 13px;
            border-bottom: 1px solid #e9edf2;
            font-size: 12px;
            color: #46536a;
        }

        .summary-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .summary-box {
            width: 330px;
            max-width: 100%;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .summary-row.total {
            color: #172b4d;
            font-size: 16px;
            font-weight: 800;
            border-bottom: 2px solid #c6a45c;
        }

        .summary-row.paid strong {
            color: #26834d;
        }

        .summary-row.balance strong {
            color: #c04a50;
        }

        .status-label {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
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

        .notes-box {
            background: #faf9f6;
            border: 1px solid #eee8da;
            border-radius: 8px;
            padding: 15px;
            font-size: 12px;
            color: #596579;
            line-height: 1.8;
            white-space: pre-line;
        }

        .invoice-footer {
            text-align: center;
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #e9edf2;
            color: #8993a4;
            font-size: 11px;
        }

        .print-actions {
            max-width: 900px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .print-actions button,
        .print-actions a {
            border: none;
            border-radius: 7px;
            padding: 10px 17px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .print-button {
            background: #172b4d;
            color: white;
        }

        .back-button {
            background: #e5e8ed;
            color: #344158;
        }

        @media (max-width: 600px) {
            .print-container {
                padding: 22px;
            }

            .invoice-header {
                flex-direction: column;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white;
                padding: 0;
            }

            .print-container {
                max-width: 100%;
                padding: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .print-actions {
                display: none !important;
            }

            .invoice-table th {
                background: #172b4d !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .status-label {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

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
@endphp

<div class="print-actions">
    <a href="{{ route('lab-invoices.show', $invoice->id) }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        {{ $isArabic ? 'رجوع' : 'Back' }}
    </a>

    <button onclick="window.print()" class="print-button">
        <i class="fas fa-print"></i>
        {{ $isArabic ? 'طباعة' : 'Print' }}
    </button>
</div>

<div class="print-container">

    {{-- Header --}}
    <div class="invoice-header">

        <div>
            <div class="brand-name">DENTAL ELITE</div>
            <div class="brand-subtitle">
                {{ $isArabic ? 'نظام إدارة عيادات الأسنان' : 'DENTAL CLINIC MANAGEMENT SYSTEM' }}
            </div>
        </div>

        <div>
            <div class="invoice-title">
                {{ $isArabic ? 'فاتورة مختبر' : 'LABORATORY INVOICE' }}
            </div>

            <div class="invoice-number">
                {{ $invoice->invoice_number }}
            </div>

            <div class="mt-2">
                <span class="status-label {{ $statusClasses[$invoice->status] ?? 'status-unpaid' }}">
                    {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                </span>
            </div>
        </div>

    </div>

    {{-- Invoice Details --}}
    <div class="info-section">

        <h5 class="section-title">
            {{ $isArabic ? 'معلومات الفاتورة' : 'Invoice Information' }}
        </h5>

        <div class="info-grid">

            <div class="info-item">
                <small>{{ $isArabic ? 'رقم الفاتورة' : 'Invoice Number' }}</small>
                <strong>{{ $invoice->invoice_number }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'تاريخ الإصدار' : 'Issue Date' }}</small>
                <strong>{{ $invoice->issue_date?->format('Y-m-d') ?? '—' }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'تاريخ الاستحقاق' : 'Due Date' }}</small>
                <strong>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'نوع الدفع' : 'Payment Type' }}</small>
                <strong>
                    {{ $invoice->payment_type == 'installments'
                        ? ($isArabic ? 'أقساط' : 'Installments')
                        : ($isArabic ? 'دفع كامل' : 'Full Payment') }}
                </strong>
            </div>

        </div>
    </div>

    {{-- Patient and Laboratory --}}
    <div class="info-section">

        <h5 class="section-title">
            {{ $isArabic ? 'معلومات المريض والمختبر' : 'Patient & Laboratory Information' }}
        </h5>

        <div class="info-grid">

            <div class="info-item">
                <small>{{ $isArabic ? 'اسم المريض' : 'Patient Name' }}</small>
                <strong>{{ $invoice->labOrder->patient->name ?? '—' }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'اسم المختبر' : 'Laboratory Name' }}</small>
                <strong>{{ $invoice->labOrder->laboratory->name ?? '—' }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</small>
                <strong>{{ $invoice->labOrder->order_number ?? '—' }}</strong>
            </div>

            <div class="info-item">
                <small>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</small>
                <strong>{{ $invoice->labOrder->work_type ?? '—' }}</strong>
            </div>

        </div>
    </div>

    {{-- Order Table --}}
    <div class="info-section">

        <h5 class="section-title">
            {{ $isArabic ? 'تفاصيل الطلب' : 'Order Details' }}
        </h5>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</th>
                    <th>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</th>
                    <th>{{ $isArabic ? 'تاريخ الطلب' : 'Order Date' }}</th>
                    <th>{{ $isArabic ? 'السعر' : 'Price' }}</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>{{ $invoice->labOrder->order_number ?? '—' }}</td>
                    <td>{{ $invoice->labOrder->work_type ?? '—' }}</td>
                    <td>{{ $invoice->labOrder->order_date?->format('Y-m-d') ?? '—' }}</td>
                    <td>{{ number_format((float) $invoice->subtotal, 2) }}</td>
                </tr>
            </tbody>
        </table>

    </div>

    {{-- Financial Summary --}}
    <div class="summary-wrapper">

        <div class="summary-box">

            <div class="summary-row">
                <span>{{ $isArabic ? 'المجموع' : 'Subtotal' }}</span>
                <strong>{{ number_format((float) $invoice->subtotal, 2) }}</strong>
            </div>

            <div class="summary-row">
                <span>{{ $isArabic ? 'الخصم' : 'Discount' }}</span>
                <strong>{{ number_format((float) $invoice->discount, 2) }}</strong>
            </div>

            <div class="summary-row total">
                <span>{{ $isArabic ? 'الإجمالي' : 'Total' }}</span>
                <strong>{{ number_format((float) $invoice->total, 2) }}</strong>
            </div>

            <div class="summary-row paid">
                <span>{{ $isArabic ? 'المبلغ المدفوع' : 'Paid Amount' }}</span>
                <strong>{{ number_format((float) $invoice->paid_amount, 2) }}</strong>
            </div>

            <div class="summary-row balance">
                <span>{{ $isArabic ? 'المبلغ المتبقي' : 'Balance' }}</span>
                <strong>{{ number_format((float) $invoice->balance, 2) }}</strong>
            </div>

        </div>

    </div>

    {{-- Payments --}}
    <div class="info-section">

        <h5 class="section-title">
            {{ $isArabic ? 'سجل الدفعات' : 'Payment History' }}
        </h5>

        <table class="invoice-table">

            <thead>
                <tr>
                    <th>{{ $isArabic ? 'رقم الدفعة' : 'Payment Number' }}</th>
                    <th>{{ $isArabic ? 'التاريخ' : 'Date' }}</th>
                    <th>{{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}</th>
                    <th>{{ $isArabic ? 'المبلغ' : 'Amount' }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_number }}</td>
                        <td>{{ $payment->payment_date?->format('Y-m-d') ?? '—' }}</td>
                        <td>{{ $paymentMethods[$payment->payment_method] ?? $payment->payment_method }}</td>
                        <td>{{ number_format((float) $payment->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            {{ $isArabic ? 'لا توجد دفعات مسجلة.' : 'No payments recorded.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    {{-- Notes --}}
    @if($invoice->notes)
        <div class="info-section">
            <h5 class="section-title">
                {{ $isArabic ? 'ملاحظات' : 'Notes' }}
            </h5>

            <div class="notes-box">{{ $invoice->notes }}</div>
        </div>
    @endif

    <div class="invoice-footer">
        {{ $isArabic
            ? 'شكراً لتعاملكم معنا'
            : 'Thank you for your business.' }}
        <br>
        DENTAL ELITE
    </div>

</div>

</body>
</html>
