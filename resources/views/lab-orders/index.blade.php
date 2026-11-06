
@extends('layouts.app')

@section('content')

<style>
    .lab-orders-page {
        padding: 25px;
        color: #263449;
    }

    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .orders-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .orders-header p {
        color: #8993a4;
        margin: 0;
    }

    .orders-add-btn {
        background: #c6a45c;
        color: white;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 600;
    }

    .orders-add-btn:hover {
        background: #ad8b45;
        color: white;
    }

    .orders-card {
        background: white;
        border: 1px solid #edf0f4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .orders-filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .orders-filters .form-control,
    .orders-filters .form-select {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        min-height: 42px;
        font-size: 13px;
    }

    .orders-filters .form-control:focus,
    .orders-filters .form-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .orders-search-btn {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
    }

    .orders-reset-btn {
        background: #f1f3f6;
        color: #536176;
        border-radius: 8px;
        padding: 9px 15px;
        text-decoration: none;
    }

    .orders-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
    }

    .orders-table th {
        background: #f7f8fa;
        color: #657187;
        font-size: 12px;
        font-weight: 600;
        padding: 14px;
        text-align: start;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f0f1f4;
        color: #46536a;
        font-size: 13px;
        vertical-align: middle;
    }

    .orders-table tr:last-child td {
        border-bottom: none;
    }

    .order-number {
        color: #172b4d;
        font-weight: 700;
    }

    .order-patient {
        color: #172b4d;
        font-weight: 600;
    }

    .order-status-select {
        min-width: 125px;
        border: 1px solid #e1e5eb;
        border-radius: 7px;
        padding: 7px 9px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        outline: none;
    }

    .order-status-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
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

    .order-action {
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

    .order-view {
        background: #eaf1fb;
        color: #315d98;
    }

    .order-edit {
        background: #fff5df;
        color: #a77b20;
    }

    .order-delete {
        background: #fcebec;
        color: #c04a50;
    }

    .orders-empty {
        text-align: center;
        padding: 50px 15px;
        color: #8993a4;
    }

    .orders-empty i {
        font-size: 40px;
        color: #c6a45c;
        margin-bottom: 15px;
    }

    .orders-pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .lab-orders-page {
            padding: 15px;
        }

        .orders-add-btn {
            width: 100%;
            text-align: center;
        }

        .orders-filters > * {
            width: 100%;
        }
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
@endphp

<div class="lab-orders-page">

    <div class="orders-header">
        <div>
            <h2>
                <i class="fas fa-file-medical me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'طلبات المختبر' : 'Laboratory Orders' }}
            </h2>

            <p>
                {{ $isArabic
                    ? 'متابعة طلبات المختبرات ومواعيد التسليم وحالة الأعمال.'
                    : 'Manage laboratory orders, delivery dates and work status.' }}
            </p>
        </div>

        <a href="{{ route('lab-orders.create') }}" class="orders-add-btn">
            <i class="fas fa-plus me-1"></i>
            {{ $isArabic ? 'إضافة طلب جديد' : 'Add New Order' }}
        </a>
    </div>

    <div class="orders-card">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('lab-orders.index') }}" method="GET" class="orders-filters">

            <input type="text"
                   name="search"
                   class="form-control"
                   style="flex:2; min-width:200px;"
                   value="{{ request('search') }}"
                   placeholder="{{ $isArabic ? 'ابحثي برقم الطلب أو المريض أو المختبر...' : 'Search order, patient or laboratory...' }}">

            <select name="status" class="form-select" style="flex:1; min-width:150px;">
                <option value="">{{ $isArabic ? 'كل الحالات' : 'All Statuses' }}</option>

                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="orders-search-btn">
                <i class="fas fa-search me-1"></i>
                {{ $isArabic ? 'بحث' : 'Search' }}
            </button>

            <a href="{{ route('lab-orders.index') }}" class="orders-reset-btn">
                <i class="fas fa-redo me-1"></i>
                {{ $isArabic ? 'إعادة ضبط' : 'Reset' }}
            </a>

        </form>

        @if($orders->count())

            <div class="table-responsive">
                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</th>
                            <th>{{ $isArabic ? 'المريض' : 'Patient' }}</th>
                            <th>{{ $isArabic ? 'المختبر' : 'Laboratory' }}</th>
                            <th>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</th>
                            <th>{{ $isArabic ? 'تاريخ الطلب' : 'Order Date' }}</th>
                            <th>{{ $isArabic ? 'موعد التسليم' : 'Delivery Date' }}</th>
                            <th>{{ $isArabic ? 'تاريخ الاستلام' : 'Received Date' }}</th>
                            <th>{{ $isArabic ? 'السعر' : 'Price' }}</th>
                            <th>{{ $isArabic ? 'الحالة' : 'Status' }}</th>
                            <th>{{ $isArabic ? 'الإجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)

                            @php
                                $patientName = $order->patient
                                    ? trim(
                                        ($order->patient->first_name ?? '') . ' ' .
                                        ($order->patient->last_name ?? '')
                                    )
                                    : '';
                            @endphp

                            <tr>

                                <td>
                                    <span class="order-number">{{ $order->order_number }}</span>
                                </td>

                                <td>
                                    <span class="order-patient">
                                        {{ $patientName ?: ($order->patient->patient_number ?? '—') }}
                                    </span>
                                </td>

                                <td>{{ $order->laboratory->name ?? '—' }}</td>

                                <td>{{ $order->work_type }}</td>

                                <td>{{ $order->order_date?->format('Y-m-d') ?? '—' }}</td>

                                <td>{{ $order->expected_delivery_date?->format('Y-m-d') ?? '—' }}</td>

                                <td>{{ $order->received_date?->format('Y-m-d') ?? '—' }}</td>

                                <td>{{ number_format((float) $order->price, 2) }}</td>

                                <td>
                                    <form action="{{ route('lab-orders.update-status', $order->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="order-status-select {{ $statusClasses[$order->status] ?? 'status-new' }}"
                                                onchange="this.form.submit()"
                                                aria-label="{{ $isArabic ? 'تغيير حالة الطلب' : 'Change order status' }}">

                                            @foreach($statusLabels as $value => $label)
                                                <option value="{{ $value }}"
                                                    {{ $order->status == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </form>
                                </td>

                                <td>
                                    <a href="{{ route('lab-orders.show', $order->id) }}"
                                       class="order-action order-view"
                                       title="{{ $isArabic ? 'عرض' : 'View' }}">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('lab-orders.edit', $order->id) }}"
                                       class="order-action order-edit"
                                       title="{{ $isArabic ? 'تعديل' : 'Edit' }}">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('lab-orders.destroy', $order->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('{{ $isArabic ? 'هل أنت متأكدة من حذف هذا الطلب؟' : 'Are you sure you want to delete this order?' }}')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="order-action order-delete"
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

            <div class="orders-pagination">
                {{ $orders->appends(request()->query())->links() }}
            </div>

        @else

            <div class="orders-empty">
                <i class="fas fa-file-medical d-block"></i>

                <h5>
                    {{ $isArabic ? 'لا توجد طلبات مختبر حتى الآن' : 'No Laboratory Orders Yet' }}
                </h5>

                <p>
                    {{ $isArabic
                        ? 'ابدئي بإضافة أول طلب مختبر.'
                        : 'Start by creating your first laboratory order.' }}
                </p>

                <a href="{{ route('lab-orders.create') }}" class="orders-add-btn d-inline-block mt-2">
                    <i class="fas fa-plus me-1"></i>
                    {{ $isArabic ? 'إضافة طلب' : 'Add Order' }}
                </a>
            </div>

        @endif

    </div>

</div>

@endsection
