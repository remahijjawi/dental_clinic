
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ app()->getLocale() == 'ar' ? 'سند قبض' : 'Receipt Voucher' }}
        - {{ $voucher->receipt_number }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            color: #17243a;
            background: #f4f5f7;
        }

        .receipt-paper {
            max-width: 800px;
            min-height: 500px;
            margin: 20px auto;
            padding: 50px;
            background: white;
            border: 1px solid #e5e5e5;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
            color: #17243a;
        }

        .gold-line {
            width: 100px;
            height: 3px;
            background: #c6a45c;
            margin: 15px auto;
        }

        .receipt-title {
            font-size: 23px;
            font-weight: bold;
            margin-top: 20px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 45px;
        }

        .detail {
            border-bottom: 1px solid #e5e5e5;
            padding-bottom: 15px;
        }

        .detail-label {
            color: #8992a1;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 17px;
            font-weight: bold;
        }

        .amount-box {
            background: #f8f6f0;
            border: 1px solid #eee5d1;
            padding: 30px;
            margin-top: 45px;
            text-align: center;
        }

        .amount-box h2 {
            color: #94742e;
            font-size: 32px;
            margin: 10px 0 0;
        }

        .footer {
            text-align: center;
            margin-top: 70px;
            color: #8992a1;
            font-size: 13px;
        }

        .print-actions {
            text-align: center;
            margin: 20px;
        }

        .print-actions button {
            padding: 12px 30px;
            border: 0;
            background: #17243a;
            color: white;
            border-radius: 7px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt-paper {
                margin: 0 auto;
                border: none;
                min-height: auto;
            }

            .print-actions {
                display: none;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }

        @media(max-width:600px) {
            body {
                padding: 10px;
            }

            .receipt-paper {
                padding: 25px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@php
    $isArabic = app()->getLocale() === 'ar';

    $methodLabels = [
        'cash' => $isArabic ? 'نقداً' : 'Cash',
        'card' => $isArabic ? 'بطاقة' : 'Card',
        'bank_transfer' => $isArabic ? 'تحويل بنكي' : 'Bank Transfer',
        'cliq' => 'CliQ',
    ];

    $paymentMethod = $methodLabels[$voucher->payment_method]
        ?? $voucher->payment_method;
@endphp

<div class="print-actions">
    <button onclick="window.print()">
        {{ $isArabic ? 'طباعة السند' : 'Print Receipt' }}
    </button>
</div>

<div class="receipt-paper">

    <div class="header">

        <h1>Dental Elite</h1>

        <div class="gold-line"></div>

        <div class="receipt-title">
            {{ $isArabic ? 'سند قبض' : 'Receipt Voucher' }}
        </div>

        <p style="color:#94742e;">
            {{ $isArabic ? 'سند يدوي مستقل' : 'Standalone Manual Receipt' }}
        </p>

    </div>

    <div class="details">

        <div class="detail">
            <div class="detail-label">
                {{ $isArabic ? 'رقم السند' : 'Receipt Number' }}
            </div>

            <div class="detail-value">
                {{ $voucher->receipt_number }}
            </div>
        </div>

        <div class="detail">
            <div class="detail-label">
                {{ $isArabic ? 'تاريخ القبض' : 'Receipt Date' }}
            </div>

            <div class="detail-value">
                {{ $voucher->receipt_date?->format('Y-m-d') }}
            </div>
        </div>

        <div class="detail">
            <div class="detail-label">
                {{ $isArabic ? 'اسم الشخص' : 'Person Name' }}
            </div>

            <div class="detail-value">
                {{ $voucher->person_name }}
            </div>
        </div>

        <div class="detail">
            <div class="detail-label">
                {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
            </div>

            <div class="detail-value">
                {{ $paymentMethod }}
            </div>
        </div>

    </div>

    <div class="amount-box">

        <div>
            {{ $isArabic ? 'المبلغ المستلم' : 'Received Amount' }}
        </div>

        <h2>
            {{ number_format((float)$voucher->amount, 2) }}
        </h2>

    </div>

    <div class="footer">
        {{ $isArabic ? 'شكراً لثقتكم بنا' : 'Thank you for your trust' }}
    </div>

</div>

</body>
</html>
