
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice - {{ $invoice->invoice_number }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #172536;
            --gold: #B99A62;
            --ivory: #F7F6F2;
        }

        body {
            background: #eeeeee;
            font-family: Arial, sans-serif;
            color: #273548;
        }

        .invoice-paper {
            max-width: 900px;
            margin: 35px auto;
            background: white;
            padding: 55px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .invoice-header {
            border-bottom: 3px solid var(--gold);
            padding-bottom: 25px;
            margin-bottom: 35px;
        }

        .clinic-name {
            color: var(--navy);
            font-size: 27px;
            font-weight: bold;
        }

        .gold-text {
            color: var(--gold);
        }

        .invoice-title {
            color: var(--navy);
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .section-title {
            color: var(--navy);
            font-weight: bold;
            border-bottom: 1px solid #e8e3d9;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .table thead th {
            background: var(--navy);
            color: white;
            padding: 13px;
        }

        .table td {
            padding: 13px;
        }

        .summary {
            max-width: 350px;
            margin-left: auto;
        }

        .grand-total {
            background: var(--ivory);
            border-left: 4px solid var(--gold);
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
        }

        .invoice-footer {
            border-top: 1px solid #e8e3d9;
            margin-top: 50px;
            padding-top: 20px;
            text-align: center;
            color: #777;
            font-size: 12px;
        }

        .print-button {
            background: var(--navy);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
        }

        .print-button:hover {
            background: var(--gold);
            color: white;
        }

        @media print {
            body {
                background: white;
            }

            .invoice-paper {
                margin: 0;
                padding: 20px;
                max-width: 100%;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }

            .table thead th {
                background: var(--navy) !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .grand-total {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            @page {
                size: A4;
                margin: 12mm;
            }
        }
    </style>
</head>

<body>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="print-button">
            Print Invoice
        </button>

        <a href="{{ route('invoices.show', $invoice) }}"
           class="btn btn-outline-secondary ms-2">
            Back to Invoice
        </a>
    </div>

    <div class="invoice-paper">

        {{-- Header --}}
        <div class="invoice-header d-flex justify-content-between align-items-start">

            <div>
                @if($clinic->logo)
                    <img
                        src="{{ asset('storage/' . $clinic->logo) }}"
                        alt="Clinic Logo"
                        style="max-width:150px; max-height:90px; object-fit:contain;"
                        class="mb-3 d-block"
                    >
                @endif

                <div class="clinic-name">
                    {{ $clinic->name }}
                </div>

                <div class="text-muted small mt-2">
                    @if($clinic->address)
                        <div>{{ $clinic->address }}</div>
                    @endif

                    @if($clinic->phone)
                        <div>Phone: {{ $clinic->phone }}</div>
                    @endif

                    @if($clinic->email)
                        <div>Email: {{ $clinic->email }}</div>
                    @endif
                </div>
            </div>

            <div class="text-end">
                <div class="invoice-title">INVOICE</div>

                <div class="gold-text fw-bold mt-2">
                    {{ $invoice->invoice_number }}
                </div>

                <div class="small text-muted mt-2">
                    Issue Date:
                    {{ $invoice->issue_date?->format('Y-m-d') }}
                </div>

                <div class="small text-muted">
                    Due Date:
                    {{ $invoice->due_date?->format('Y-m-d') ?? '—' }}
                </div>
            </div>

        </div>

        {{-- Patient Information --}}
        <div class="row mb-5">

            <div class="col-md-6">
                <h6 class="section-title">BILL TO</h6>

                <h5 class="fw-bold">
                    {{ $invoice->patient?->full_name ?? 'Patient unavailable' }}
                </h5>

                <div class="text-muted small">
                    @if($invoice->patient?->patient_number)
                        <div>Patient Number: {{ $invoice->patient->patient_number }}</div>
                    @endif

                    @if($invoice->patient?->phone)
                        <div>Phone: {{ $invoice->patient->phone }}</div>
                    @endif

                    @if($invoice->patient?->email)
                        <div>Email: {{ $invoice->patient->email }}</div>
                    @endif
                </div>
            </div>

            <div class="col-md-6 text-md-end mt-4 mt-md-0">
                <h6 class="section-title">PAYMENT STATUS</h6>

                @php
                    $statusLabels = [
                        'unpaid' => 'UNPAID',
                        'partially_paid' => 'PARTIALLY PAID',
                        'paid' => 'PAID',
                        'cancelled' => 'CANCELLED',
                    ];
                @endphp

                <span class="badge bg-dark fs-6">
                    {{ $statusLabels[$invoice->status] ?? strtoupper($invoice->status) }}
                </span>
            </div>

        </div>

        {{-- Invoice Summary --}}
        <h6 class="section-title">INVOICE SUMMARY</h6>

        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Dental Services</td>
                        <td class="text-end">
                            {{ number_format((float) $invoice->subtotal, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <td>Discount</td>
                        <td class="text-end">
                            {{ number_format((float) $invoice->discount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="summary">

            <div class="d-flex justify-content-between mb-3">
                <span>Total</span>
                <strong>{{ number_format((float) $invoice->total, 2) }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3 text-success">
                <span>Paid Amount</span>
                <strong>{{ number_format((float) $invoice->paid_amount, 2) }}</strong>
            </div>

            <div class="grand-total d-flex justify-content-between">
                <span>Balance</span>
                <span>{{ number_format((float) $invoice->balance, 2) }}</span>
            </div>

        </div>

        {{-- Payment History --}}
        <div class="mt-5">

            <h6 class="section-title">PAYMENT HISTORY</h6>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Payment Number</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_number }}</td>

                                <td>
                                    {{ $payment->payment_date?->format('Y-m-d') }}
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format((float) $payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No payments recorded.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        @if($invoice->notes)
            <div class="mt-4">
                <h6 class="section-title">NOTES</h6>
                <p class="text-muted">{{ $invoice->notes }}</p>
            </div>
        @endif

        {{-- Jordan e-invoice QR (JoFotara) --}}
        @if($invoice->jofotara_qr)
            <div class="mt-4 text-center">
                <div id="jofotaraQr" class="d-inline-block" data-qr="{{ $invoice->jofotara_qr }}"></div>
                <p class="small text-muted mt-1 mb-0">الفوترة الوطنية - Jordan e-Invoice</p>
            </div>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
            <script>
                (function() {
                    var box = document.getElementById('jofotaraQr');
                    if (box && window.QRCode) {
                        new QRCode(box, {
                            text: box.dataset.qr,
                            width: 140,
                            height: 140,
                            correctLevel: QRCode.CorrectLevel.L
                        });
                    }
                })();
            </script>
        @endif

        {{-- Footer --}}
        <div class="invoice-footer">
            <strong class="gold-text">Thank you for choosing {{ $clinic->name }}</strong>
            <p class="mb-0 mt-2">
                Generated by Dental Elite Management System
            </p>
        </div>

    </div>

</body>
</html>
