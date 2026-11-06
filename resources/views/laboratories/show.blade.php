
@extends('layouts.app')

@section('content')

<style>
    .lab-details-page {
        padding: 25px;
        color: #263449;
    }

    .lab-details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .lab-details-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .lab-details-header p {
        color: #8993a4;
        margin: 0;
    }

    .lab-details-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .lab-profile {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 22px;
    }

    .lab-profile-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        background: #f8f3e8;
        color: #c6a45c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        flex-shrink: 0;
    }

    .lab-profile h3 {
        color: #172b4d;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lab-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .lab-active {
        background: #e8f6ee;
        color: #26834d;
    }

    .lab-inactive {
        background: #fcebec;
        color: #c04a50;
    }

    .lab-section-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .lab-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 22px;
    }

    .lab-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .lab-info-icon {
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

    .lab-info-item small {
        display: block;
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .lab-info-item strong {
        color: #344158;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .lab-info-item a {
        color: #315d98;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .lab-notes {
        background: #faf9f6;
        border: 1px solid #f0eadc;
        border-radius: 9px;
        padding: 16px;
        color: #596579;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .lab-orders-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .lab-orders-table th {
        background: #f7f8fa;
        color: #657187;
        font-size: 12px;
        padding: 13px;
        text-align: start;
        white-space: nowrap;
    }

    .lab-orders-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f0f1f4;
        color: #46536a;
        font-size: 13px;
    }

    .lab-orders-table tr:last-child td {
        border-bottom: none;
    }

    .lab-order-number {
        color: #172b4d;
        font-weight: 700;
    }

    .lab-order-status {
        display: inline-block;
        padding: 5px 10px;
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

    .lab-empty-orders {
        text-align: center;
        padding: 35px 15px;
        color: #8993a4;
    }

    .lab-empty-orders i {
        font-size: 32px;
        color: #c6a45c;
        margin-bottom: 12px;
    }

    .lab-details-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .lab-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .lab-btn-edit {
        background: #fff5df;
        color: #a77b20;
    }

    .lab-btn-back {
        background: #f1f3f6;
        color: #536176;
    }

    .lab-btn-orders {
        background: #172b4d;
        color: white;
    }

    .lab-btn:hover {
        opacity: .85;
    }

    @media (max-width: 768px) {
        .lab-details-page {
            padding: 15px;
        }

        .lab-details-card {
            padding: 18px;
        }

        .lab-profile {
            align-items: flex-start;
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

<div class="lab-details-page">

    <div class="lab-details-header">
        <div>
            <h2>
                <i class="fas fa-flask me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'تفاصيل المختبر' : 'Laboratory Details' }}
            </h2>

            <p>
                {{ $isArabic ? 'معلومات المختبر وطلبات العمل المرتبطة به' : 'Laboratory information and related orders' }}
            </p>
        </div>

        <div class="lab-details-actions">
            <a href="{{ route('laboratories.edit', $laboratory->id) }}" class="lab-btn lab-btn-edit">
                <i class="fas fa-edit"></i>
                {{ $isArabic ? 'تعديل' : 'Edit' }}
            </a>

            <a href="{{ route('laboratories.index') }}" class="lab-btn lab-btn-back">
                <i class="fas fa-arrow-left"></i>
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>
        </div>
    </div>

    {{-- Laboratory Profile --}}
    <div class="lab-details-card">

        <div class="lab-profile">
            <div class="lab-profile-icon">
                <i class="fas fa-flask"></i>
            </div>

            <div>
                <h3>{{ $laboratory->name }}</h3>

                @if($laboratory->is_active)
                    <span class="lab-status lab-active">
                        {{ $isArabic ? 'مختبر نشط' : 'Active Laboratory' }}
                    </span>
                @else
                    <span class="lab-status lab-inactive">
                        {{ $isArabic ? 'مختبر غير نشط' : 'Inactive Laboratory' }}
                    </span>
                @endif
            </div>
        </div>

        <h5 class="lab-section-title">
            <i class="fas fa-address-card me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'معلومات التواصل' : 'Contact Information' }}
        </h5>

        <div class="lab-info-grid">

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-user"></i></div>
                <div>
                    <small>{{ $isArabic ? 'الشخص المسؤول' : 'Contact Person' }}</small>
                    <strong>{{ $laboratory->contact_person ?: '—' }}</strong>
                </div>
            </div>

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-phone"></i></div>
                <div>
                    <small>{{ $isArabic ? 'رقم الهاتف' : 'Phone Number' }}</small>
                    <strong dir="ltr">{{ $laboratory->phone }}</strong>
                </div>
            </div>

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <small>{{ $isArabic ? 'البريد الإلكتروني' : 'Email Address' }}</small>
                    @if($laboratory->email)
                        <strong>
                            <a href="mailto:{{ $laboratory->email }}">{{ $laboratory->email }}</a>
                        </strong>
                    @else
                        <strong>—</strong>
                    @endif
                </div>
            </div>

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-globe"></i></div>
                <div>
                    <small>{{ $isArabic ? 'الموقع الإلكتروني' : 'Website' }}</small>
                    @if($laboratory->website)
                        <strong>
                            <a href="{{ $laboratory->website }}" target="_blank" rel="noopener noreferrer">
                                {{ $laboratory->website }}
                            </a>
                        </strong>
                    @else
                        <strong>—</strong>
                    @endif
                </div>
            </div>

        </div>

    </div>

    {{-- Address --}}
    <div class="lab-details-card">

        <h5 class="lab-section-title">
            <i class="fas fa-map-marker-alt me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'العنوان والموقع' : 'Address & Location' }}
        </h5>

        <div class="lab-info-grid">

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-city"></i></div>
                <div>
                    <small>{{ $isArabic ? 'المدينة' : 'City' }}</small>
                    <strong>{{ $laboratory->city ?: '—' }}</strong>
                </div>
            </div>

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-map"></i></div>
                <div>
                    <small>{{ $isArabic ? 'العنوان التفصيلي' : 'Full Address' }}</small>
                    <strong>{{ $laboratory->address ?: '—' }}</strong>
                </div>
            </div>

            <div class="lab-info-item">
                <div class="lab-info-icon"><i class="fas fa-location-arrow"></i></div>
                <div>
                    <small>{{ $isArabic ? 'الموقع على الخريطة' : 'Map Location' }}</small>
                    @if($laboratory->location_url)
                        <strong>
                            <a href="{{ $laboratory->location_url }}" target="_blank" rel="noopener noreferrer">
                                {{ $isArabic ? 'فتح الموقع على الخريطة' : 'Open Map Location' }}
                                <i class="fas fa-external-link-alt ms-1"></i>
                            </a>
                        </strong>
                    @else
                        <strong>—</strong>
                    @endif
                </div>
            </div>

        </div>

    </div>

    {{-- Notes --}}
    @if($laboratory->notes)
        <div class="lab-details-card">
            <h5 class="lab-section-title">
                <i class="fas fa-sticky-note me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'ملاحظات' : 'Notes' }}
            </h5>

            <div class="lab-notes">{{ $laboratory->notes }}</div>
        </div>
    @endif

    {{-- Laboratory Orders --}}
    <div class="lab-details-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <h5 class="lab-section-title mb-0">
                <i class="fas fa-file-medical me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'طلبات هذا المختبر' : 'Laboratory Orders' }}
            </h5>

            <a href="{{ route('lab-orders.create', ['laboratory_id' => $laboratory->id]) }}"
               class="lab-btn lab-btn-orders">
                <i class="fas fa-plus"></i>
                {{ $isArabic ? 'إضافة طلب' : 'Add Order' }}
            </a>
        </div>

        @if($laboratory->labOrders->count())

            <div class="table-responsive">
                <table class="lab-orders-table">

                    <thead>
                        <tr>
                            <th>{{ $isArabic ? 'رقم الطلب' : 'Order Number' }}</th>
                            <th>{{ $isArabic ? 'المريض' : 'Patient' }}</th>
                            <th>{{ $isArabic ? 'نوع العمل' : 'Work Type' }}</th>
                            <th>{{ $isArabic ? 'تاريخ الطلب' : 'Order Date' }}</th>
                            <th>{{ $isArabic ? 'السعر' : 'Price' }}</th>
                            <th>{{ $isArabic ? 'الحالة' : 'Status' }}</th>
                            <th>{{ $isArabic ? 'التفاصيل' : 'Details' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($laboratory->labOrders as $order)
                            <tr>
                                <td class="lab-order-number">{{ $order->order_number }}</td>
                                <td>{{ $order->patient->name ?? '—' }}</td>
                                <td>{{ $order->work_type }}</td>
                                <td>{{ $order->order_date?->format('Y-m-d') ?? '—' }}</td>
                                <td>{{ number_format((float) $order->price, 2) }}</td>
                                <td>
                                    <span class="lab-order-status {{ $statusClasses[$order->status] ?? 'status-new' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('lab-orders.show', $order->id) }}"
                                       class="lab-btn lab-btn-back">
                                        <i class="fas fa-eye"></i>
                                        {{ $isArabic ? 'عرض' : 'View' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="lab-empty-orders">
                <i class="fas fa-file-medical d-block"></i>
                <p class="mb-0">
                    {{ $isArabic ? 'لا توجد طلبات مرتبطة بهذا المختبر حتى الآن.' : 'No orders are linked to this laboratory yet.' }}
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
