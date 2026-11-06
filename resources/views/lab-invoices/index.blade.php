
@extends('layouts.app')

@section('content')

<style>
    .lab-invoices-page {
        padding: 25px;
        color: #263449;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .invoice-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .invoice-header p {
        color: #8993a4;
        margin: 0;
    }

    .invoice-add-btn {
        background: #c6a45c;
        color: white;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 600;
    }

    .invoice-add-btn:hover {
        background: #ad8b45;
        color: white;
    }

    .invoice-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .invoice-stat-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 13px;
        padding: 19px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .invoice-stat-icon {
        color: #c6a45c;
        font-size: 21px;
        margin-bottom: 10px;
    }

    .invoice-stat-card span {
        display: block;
        color: #8993a4;
        font-size: 12px;
    }

    .invoice-stat-card h3 {
        color: #172b4d;
        font-size: 24px;
        font-weight: 700;
        margin: 7px 0 0;
    }

    .invoice-table-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .invoice-filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .invoice-filters .form-control,
    .invoice-filters .form-select {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        min-height: 42px;
        font-size: 13px;
    }

    .invoice-filters .form-control:focus,
    .invoice-filters .form-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .invoice-search-btn {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
    }

    .invoice-reset-btn {
        background: #f1f3f6;
        color: #536176;
        border-radius: 8px;
        padding: 9px 15px;
        text-decoration: none;
    }

    .lab-invoice-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
    }

    .lab-invoice-table th {
        background: #f7f8fa;
        color: #657187;
        font-size: 12px;
        font-weight: 600;
        padding: 14px;
        text-align: start;
        white-space: nowrap;
    }

    .lab-invoice-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f0f1f4;
        color: #46536a;
        font-size: 13px;
        vertical-align: middle;
    }

    .lab-invoice-table tr:last-child td {
        border-bottom: none;
    }

    .invoice-number {
        color: #172b4d;
        font-weight: 700;
    }

    .invoice-order-number {
        color: #657187;
        font-weight: 600;
    }

    .invoice-amount {
        font-weight: 600;
        white-space: nowrap;
    }

    .invoice-balance {
        color: #c04a50;
        font-weight: 700;
        white-space: nowrap;
    }

    .invoice-paid-amount {
        color: #26834d;
        font-weight: 600;
        white-space: nowrap;
    }

    .invoice-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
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

    .invoice-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin: 2px;
    }

    .invoice-view {
        background: #eaf1fb;
        color: #315d98;
    }

    .invoice-print {
        background: #e8f6ee;
        color: #26834d;
    }

    .invoice-delete {
        background: #fcebec;
        color: #c04a50;
    }

    .invoice-empty {
        text-align: center;
        padding: 50px 15px;
        color: #8993a4;
    }

    .invoice-empty i {
        font-size: 40px;
        color: #c6a45c;
        margin-bottom: 15px;
    }

    .invoice-pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .lab-invoices-page {
            padding: 15px;
        }

        .invoice-add-btn {
            width: 100%;
            text-align: center;
        }

        .invoice-filters > * {
            width: 100%;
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

    $totalInvoices = $invoices->total();
    $totalAmount = $invoices->sum('total');
    $totalPaid = $invoices->sum('paid_amount');
    $totalBalance = $invoices->sum('balance');
@endphp

<div class="lab-invoices-page">

    {{-- Header --}}
    <div class="invoice-header">
        <div>
            <h2>
                <i class="fas fa-file-invoice-dollar me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'فواتير المختبر' : 'Laboratory Invoices' }}
            </h2>

            <p>
                {{ $isArabic
                    ? 'إدارة الفواتير والمدفوعات المستقلة الخاصة بالمختبرات.'
                    : 'Manage separate laboratory invoices and payments.' }}
            </p>
        </div>

        <a href="{{ route('lab-invoices.create') }}" class="invoice-add-btn">
            <i class="fas fa-plus me-1"></i>
            {{ $isArabic ? 'إنشاء فاتورة جديدة' : 'Create New Invoice' }}
        </a>
    </div>

    {{-- Statistics --}}
    <div class="invoice-stats">

        <div class="invoice-stat-card">
            <div class="invoice-stat-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <span>{{ $isArabic ? 'إجمالي الفواتير المعروضة' : 'Invoices on This Page' }}</span>
            <h3>{{ $totalInvoices }}</h3>
        </div>

        <div class="invoice-stat-card">
            <div class="invoice-stat-icon">
                <i class="fas fa-coins"></i>
            </div>
            <span>{{ $isArabic ? 'إجمالي قيمة الفواتير المعروضة' : 'Total Invoice Value on This Page' }}</span>
            <h3>{{ number_format((float) $totalAmount, 2) }}</h3>
        </div>

        <div class="invoice-stat-card">
            <div class="invoice-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <span>{{ $isArabic ? 'إجمالي المدفوع المعروض' : 'Total Paid on This Page' }}</span>
            <h3>{{ number_format((float) $totalPaid, 2) }}</h3>
        </div>

        <div class="invoice-stat-card">
            <div class="invoice-stat-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <span>{{ $isArabic ? 'إجمالي المتبقي المعروض' : 'Total Balance on This Page' }}</span>
            <h3>{{ number_format((float) $totalBalance, 2) }}</h3>
        </div>

    </div>

    <div class="invoice-table-card">

        {{-- Search and Filters --}}
        <form action="{{ route('lab-invoices.index') }}"
              method="GET"
              class="invoice-filters">

            <input type="text"
                   name="search"
                   class="form-control"
                   style="flex:2; min-width:200px;"
                   value="{{ request('search') }}"
                   placeholder="{{ $isArabic ? 'ابحثي برقم الفاتورة أو الطلب...' : 'Search invoice or order number...' }}">

            <select name="status" class="form-select" style="flex:1; min-width:150px;">
                <option value="">{{ $isArabic ? 'كل الحالات' : 'All Statuses' }}</option>

                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
                    {{ $isArabic ? 'مدفوعة' : 'Paid' }}
                </option>

                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>
                    {{ $isArabic ? 'غير مدفوعة' : 'Unpaid' }}
                </option>

                <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>
                    {{ $isArabic ? 'مدفوعة جزئياً' : 'Partially Paid' }}
                </option>

                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                    {{ $isArabic ? 'ملغاة' : 'Cancelled' }}
                </option>
            </select>

            <button type="submit" class="invoice-search-btn">
                <i class="fas fa-search me-1"></i>
                {{ $isArabic ? 'بحث' : 'Search' }}
            </button>

            <a href="{{ route('lab-invoices.index') }}" class="invoice-reset-btn">
                <i class="fas fa-redo me-1"></i>
                {{ $isArabic ? 'إعادة ضبط' : 'Reset' }}
            </a>

        </form>

        {{-- Invoices Table --}}
        @if($invoices->count())

            <div class="table-responsive">
                <table class="lab-invoice-table">

                    <thead>
                        <tr>
                            <th>{{ $isArabic ? 'رقم الفاتورة' : 'Invoice Number' }}</th>
                            <th>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</th>
                            <th>{{ $isArabic ? 'المريض' : 'Patient' }}</th>
                            <th>{{ $isArabic ? 'المختبر' : 'Laboratory' }}</th>
                            <th>{{ $isArabic ? 'التاريخ' : 'Issue Date' }}</th>
                            <th>{{ $isArabic ? 'الإجمالي' : 'Total' }}</th>
                            <th>{{ $isArabic ? 'المدفوع' : 'Paid' }}</th>
                            <th>{{ $isArabic ? 'المتبقي' : 'Balance' }}</th>
                            <th>{{ $isArabic ? 'الحالة' : 'Status' }}</th>
                            <th>{{ $isArabic ? 'الإجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr>

                                <td>
                                    <span class="invoice-number">
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>

                                <td>
                                    <span class="invoice-order-number">
                                        {{ $invoice->labOrder->order_number ?? '—' }}
                                    </span>
                                </td>

                                <td>{{ $invoice->labOrder->patient->name ?? '—' }}</td>

                                <td>{{ $invoice->labOrder->laboratory->name ?? '—' }}</td>

                                <td>{{ $invoice->issue_date?->format('Y-m-d') ?? '—' }}</td>

                                <td class="invoice-amount">
                                    {{ number_format((float) $invoice->total, 2) }}
                                </td>

                                <td class="invoice-paid-amount">
                                    {{ number_format((float) $invoice->paid_amount, 2) }}
                                </td>

                                <td class="invoice-balance">
                                    {{ number_format((float) $invoice->balance, 2) }}
                                </td>

                                <td>
                                    <span class="invoice-status {{ $statusClasses[$invoice->status] ?? 'status-unpaid' }}">
                                        {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('lab-invoices.show', $invoice->id) }}"
                                       class="invoice-action invoice-view"
                                       title="{{ $isArabic ? 'عرض' : 'View' }}">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('lab-invoices.print', $invoice->id) }}"
                                       class="invoice-action invoice-print"
                                       title="{{ $isArabic ? 'طباعة' : 'Print' }}"
                                       target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    <form action="{{ route('lab-invoices.destroy', $invoice->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('{{ $isArabic ? 'هل أنت متأكد من حذف هذه الفاتورة؟' : 'Are you sure you want to delete this invoice?' }}')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="invoice-action invoice-delete"
                                                title="{{ $isArabic ? 'حذف' : 'Delete' }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="invoice-pagination">
                {{ $invoices->appends(request()->query())->links() }}
            </div>

        @else

            <div class="invoice-empty">
                <i class="fas fa-file-invoice-dollar d-block"></i>

                <h5>
                    {{ $isArabic ? 'لا توجد فواتير مختبر حتى الآن' : 'No Laboratory Invoices Yet' }}
                </h5>

                <p>
                    {{ $isArabic
                        ? 'يمكنك إنشاء فاتورة مستقلة مرتبطة بأحد طلبات المختبر.'
                        : 'Create a separate invoice linked to a laboratory order.' }}
                </p>

                <a href="{{ route('lab-invoices.create') }}" class="invoice-add-btn d-inline-block mt-2">
                    <i class="fas fa-plus me-1"></i>
                    {{ $isArabic ? 'إنشاء فاتورة' : 'Create Invoice' }}
                </a>
            </div>

        @endif

    </div>

</div>

@endsection
