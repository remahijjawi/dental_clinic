
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ app()->getLocale() === 'ar' ? 'سند قبض' : 'Receipt Voucher' }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
            color: #1e293b;
            font-family: Arial, Tahoma, sans-serif;
        }

        .receipt {
            max-width: 800px;
            margin: auto;
            padding: 45px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #c49a45;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }

        .brand {
            color: #14283f;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #c49a45;
            margin-top: 8px;
            font-size: 18px;
            font-weight: bold;
        }

        .receipt-number {
            margin-top: 20px;
            color: #14283f;
            font-weight: bold;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .field {
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            color: #14283f;
            overflow-wrap: anywhere;
        }

        .amount {
            margin-top: 30px;
            padding: 25px;
            text-align: center;
            background: #f8f5ec;
            border: 1px solid #c49a45;
            border-radius: 10px;
        }

        .amount-label {
            color: #64748b;
            margin-bottom: 10px;
        }

        .amount-value {
            font-size: 30px;
            color: #16834a;
            font-weight: bold;
        }

        .notes {
            margin-top: 25px;
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            min-height: 70px;
        }

        .footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #64748b;
        }

        .actions {
            max-width: 800px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        button {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #14283f;
            color: white;
            font-size: 15px;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .receipt {
                max-width: none;
                border: none;
                border-radius: 0;
                padding: 25px;
            }

            .actions {
                display: none;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }

        @media (max-width: 600px) {
            .details {
                grid-template-columns: 1fr;
            }

            .receipt {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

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

    $paymentMethod = match ($payment->payment_method) {
        'cash' => $isArabic ? 'نقداً' : 'Cash',
        'card' => $isArabic ? 'بطاقة' : 'Card',
        'bank_transfer' => $isArabic ? 'تحويل بنكي' : 'Bank Transfer',
        'cliq' => 'CliQ',
        default => $payment->payment_method,
    };
@endphp

<div class="receipt">

    <div class="header">

        <div class="brand">Dental Elite</div>

        <div class="subtitle">
            {{ $isArabic ? 'سند قبض' : 'RECEIPT VOUCHER' }}
        </div>

        <div class="receipt-number">
            {{ $isArabic ? 'رقم السند:' : 'Receipt No:' }}
            {{ $payment->payment_number }}
        </div>

    </div>


    <div class="details">

        <div class="field">
            <div class="label">
                {{ $isArabic ? 'اسم المريض' : 'Patient Name' }}
            </div>

            <div class="value">
                {{ $patientName ?: '—' }}
            </div>
        </div>

        <div class="field">
            <div class="label">
                {{ $isArabic ? 'رقم الفاتورة' : 'Invoice Number' }}
            </div>

            <div class="value">
                {{ $payment->invoice?->invoice_number ?? '—' }}
            </div>
        </div>

        <div class="field">
            <div class="label">
                {{ $isArabic ? 'تاريخ القبض' : 'Payment Date' }}
            </div>

            <div class="value">
                {{ $payment->payment_date?->format('Y-m-d') ?? '—' }}
            </div>
        </div>

        <div class="field">
            <div class="label">
                {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
            </div>

            <div class="value">
                {{ $paymentMethod }}
            </div>
        </div>

        <div class="field">
            <div class="label">
                {{ $isArabic ? 'رقم المرجع' : 'Reference Number' }}
            </div>

            <div class="value">
                {{ $payment->reference_number ?: '—' }}
            </div>
        </div>

    </div>


    <div class="amount">

        <div class="amount-label">
            {{ $isArabic ? 'المبلغ المقبوض' : 'Received Amount' }}
        </div>

        <div class="amount-value">
            {{ number_format((float) $payment->amount, 2) }}
        </div>

    </div>


    <div class="notes">

        <div class="label">
            {{ $isArabic ? 'ملاحظات' : 'Notes' }}
        </div>

        <div class="value">
            {{ $payment->notes ?: '—' }}
        </div>

    </div>


    <div class="footer">
        {{ $isArabic ? 'شكراً لثقتكم بنا' : 'Thank you for choosing us' }}
        <br><br>
        Dental Elite
    </div>

</div>


<div class="actions">
    <button onclick="window.print()">
        {{ $isArabic ? 'طباعة السند' : 'Print Receipt' }}
    </button>

    <button onclick="window.close()">
        {{ $isArabic ? 'إغلاق' : 'Close' }}
    </button>
</div>

</body>
</html>
