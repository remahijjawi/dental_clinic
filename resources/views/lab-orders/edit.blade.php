
@extends('layouts.app')

@section('content')

<style>
    .lab-order-form-page {
        padding: 25px;
        color: #263449;
    }

    .lab-order-header { margin-bottom: 25px; }

    .lab-order-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lab-order-header p {
        color: #8993a4;
        margin: 0;
    }

    .lab-order-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 28px;
        max-width: 1000px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
    }

    .lab-order-section-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        padding-bottom: 13px;
        margin: 10px 0 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .lab-order-form-page .form-label {
        color: #46536a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .lab-order-form-page .form-control,
    .lab-order-form-page .form-select {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 13px;
        min-height: 44px;
    }

    .lab-order-form-page .form-control:focus,
    .lab-order-form-page .form-select:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .lab-order-form-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .lab-order-required { color: #c04a50; }

    .lab-order-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .lab-order-btn-primary {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .lab-order-btn-primary:hover {
        background: #243e68;
        color: white;
    }

    .lab-order-btn-secondary {
        background: #f1f3f6;
        color: #536176;
        border-radius: 8px;
        padding: 11px 22px;
        text-decoration: none;
        font-weight: 600;
    }

    .lab-order-btn-secondary:hover {
        background: #e5e8ed;
        color: #263449;
    }

    .lab-order-hint {
        color: #8993a4;
        font-size: 11px;
        margin-top: 6px;
    }

    @media (max-width: 768px) {
        .lab-order-form-page { padding: 15px; }
        .lab-order-card { padding: 18px; }
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';
@endphp

<div class="lab-order-form-page">

    <div class="lab-order-header">
        <h2>
            <i class="fas fa-edit me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'تعديل طلب المختبر' : 'Edit Laboratory Order' }}
        </h2>

        <p>
            {{ $isArabic
                ? 'تحديث بيانات الطلب ومواعيد التسليم وحالته.'
                : 'Update order details, delivery dates and status.' }}
        </p>
    </div>

    <div class="lab-order-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>
                    {{ $isArabic ? 'يرجى تصحيح الأخطاء التالية:' : 'Please correct the following errors:' }}
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lab-orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h5 class="lab-order-section-title">
                <i class="fas fa-file-medical me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'معلومات الطلب' : 'Order Information' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'رقم الطلب' : 'Order Number' }}
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $order->order_number }}"
                           readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'المريض' : 'Patient' }}
                        <span class="lab-order-required">*</span>
                    </label>

                    <select name="patient_id" class="form-select" required>
                        <option value="">
                            {{ $isArabic ? 'اختاري المريض' : 'Select Patient' }}
                        </option>

                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}"
                                {{ old('patient_id', $order->patient_id) == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }}
                                @if($patient->patient_number)
                                    — {{ $patient->patient_number }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'المختبر' : 'Laboratory' }}
                        <span class="lab-order-required">*</span>
                    </label>

                    <select name="laboratory_id" class="form-select" required>
                        <option value="">
                            {{ $isArabic ? 'اختاري المختبر' : 'Select Laboratory' }}
                        </option>

                        @foreach($laboratories as $laboratory)
                            <option value="{{ $laboratory->id }}"
                                {{ old('laboratory_id', $order->laboratory_id) == $laboratory->id ? 'selected' : '' }}>
                                {{ $laboratory->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'نوع العمل المطلوب' : 'Work Type' }}
                        <span class="lab-order-required">*</span>
                    </label>

                    <input type="text"
                           name="work_type"
                           class="form-control"
                           value="{{ old('work_type', $order->work_type) }}"
                           required>
                </div>

            </div>

            <h5 class="lab-order-section-title mt-4">
                <i class="fas fa-calendar-alt me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'مواعيد الطلب' : 'Order Dates' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ الطلب' : 'Order Date' }}
                        <span class="lab-order-required">*</span>
                    </label>

                    <input type="date"
                           name="order_date"
                           class="form-control"
                           value="{{ old('order_date', $order->order_date?->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'موعد التسليم المتوقع' : 'Expected Delivery Date' }}
                    </label>

                    <input type="date"
                           name="expected_delivery_date"
                           class="form-control"
                           value="{{ old('expected_delivery_date', $order->expected_delivery_date?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ الاستلام' : 'Received Date' }}
                    </label>

                    <input type="date"
                           name="received_date"
                           class="form-control"
                           value="{{ old('received_date', $order->received_date?->format('Y-m-d')) }}">
                </div>

            </div>

            <h5 class="lab-order-section-title mt-4">
                <i class="fas fa-coins me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'السعر وحالة الطلب' : 'Price & Order Status' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'السعر' : 'Price' }}
                    </label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', $order->price) }}"
                           min="0"
                           step="0.01">

                    <div class="lab-order-hint">
                        {{ $isArabic ? 'سعر العمل لدى المختبر.' : 'Laboratory work price.' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'حالة الطلب' : 'Order Status' }}
                        <span class="lab-order-required">*</span>
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="new" {{ old('status', $order->status) == 'new' ? 'selected' : '' }}>
                            {{ $isArabic ? 'جديد' : 'New' }}
                        </option>

                        <option value="in_progress" {{ old('status', $order->status) == 'in_progress' ? 'selected' : '' }}>
                            {{ $isArabic ? 'قيد التنفيذ' : 'In Progress' }}
                        </option>

                        <option value="ready" {{ old('status', $order->status) == 'ready' ? 'selected' : '' }}>
                            {{ $isArabic ? 'جاهز' : 'Ready' }}
                        </option>

                        <option value="received" {{ old('status', $order->status) == 'received' ? 'selected' : '' }}>
                            {{ $isArabic ? 'تم الاستلام' : 'Received' }}
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">
                        {{ $isArabic ? 'ملاحظات' : 'Notes' }}
                    </label>

                    <textarea name="notes"
                              class="form-control"
                              placeholder="{{ $isArabic ? 'أي تفاصيل أو تعليمات إضافية للمختبر...' : 'Additional details or instructions for the laboratory...' }}">{{ old('notes', $order->notes) }}</textarea>
                </div>

            </div>

            <div class="lab-order-actions">

                <a href="{{ route('lab-orders.index') }}" class="lab-order-btn-secondary">
                    {{ $isArabic ? 'إلغاء' : 'Cancel' }}
                </a>

                <button type="submit" class="lab-order-btn-primary">
                    <i class="fas fa-save me-1"></i>
                    {{ $isArabic ? 'حفظ التعديلات' : 'Save Changes' }}
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
