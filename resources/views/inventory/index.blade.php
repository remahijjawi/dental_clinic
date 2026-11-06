
@extends('layouts.app')

@section('title', app()->getLocale() == 'ar' ? 'المخزون | Dental Elite' : 'Inventory | Dental Elite')

@section('content')

@php
    $isArabic = app()->getLocale() == 'ar';
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            {{ $isArabic ? 'إدارة المخزون' : 'Inventory Management' }}
        </h2>
        <p class="text-muted mb-0">
            {{ $isArabic ? 'إدارة أدوات ومواد العيادة' : 'Manage clinic tools and supplies' }}
        </p>
    </div>

    <button class="gold-btn" type="button"
            data-bs-toggle="collapse" data-bs-target="#addToolForm">
        <i class="fas fa-plus me-2"></i>
        {{ $isArabic ? 'إضافة أداة' : 'Add Tool' }}
    </button>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card inventory-summary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        {{ $isArabic ? 'عدد الأدوات' : 'Total Tools' }}
                    </small>
                    <h3 class="fw-bold mt-2 mb-0">{{ $tools->count() }}</h3>
                </div>
                <i class="fas fa-boxes-stacked summary-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card inventory-summary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        {{ $isArabic ? 'إجمالي الكمية' : 'Total Quantity' }}
                    </small>
                    <h3 class="fw-bold mt-2 mb-0">
                        {{ $tools->sum('quantity') }}
                    </h3>
                </div>
                <i class="fas fa-cubes summary-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card inventory-summary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        {{ $isArabic ? 'أدوات منخفضة المخزون' : 'Low Stock Tools' }}
                    </small>
                    <h3 class="fw-bold mt-2 mb-0 text-danger">
                        {{ $tools->filter(fn($tool) => $tool->isLowStock())->count() }}
                    </h3>
                </div>
                <i class="fas fa-triangle-exclamation summary-icon text-danger"></i>
            </div>
        </div>
    </div>

</div>

{{-- Add Tool Form --}}
<div class="collapse mb-4" id="addToolForm">
    <div class="content-card">
        <h5 class="fw-bold mb-4">
            {{ $isArabic ? 'إضافة أداة جديدة' : 'Add New Tool' }}
        </h5>

        <form action="{{ route('inventory.store') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'اسم الأداة' : 'Tool Name' }}
                    </label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'صورة الأداة' : 'Tool Image' }}
                    </label>
                    <input type="file" name="image" class="form-control"
                           accept="image/*">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ الشراء' : 'Purchase Date' }}
                    </label>
                    <input type="date" name="purchase_date"
                           class="form-control" value="{{ old('purchase_date') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ $isArabic ? 'تاريخ الانتهاء (اختياري)' : 'Expiry Date (Optional)' }}
                    </label>
                    <input type="date" name="expiry_date"
                           class="form-control" value="{{ old('expiry_date') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'السعر' : 'Price' }}
                    </label>
                    <input type="number" name="price" class="form-control"
                           min="0" step="0.01" value="{{ old('price') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'الكمية' : 'Quantity' }}
                    </label>
                    <input type="number" name="quantity" class="form-control"
                           min="0" value="{{ old('quantity', 1) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        {{ $isArabic ? 'حد التنبيه عند انخفاض الكمية' : 'Low Stock Alert' }}
                    </label>
                    <input type="number" name="low_stock_threshold"
                           class="form-control" min="0"
                           value="{{ old('low_stock_threshold', 2) }}">
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="gold-btn">
                    <i class="fas fa-save me-1"></i>
                    {{ $isArabic ? 'حفظ الأداة' : 'Save Tool' }}
                </button>

                <button type="button" class="btn btn-light"
                        data-bs-toggle="collapse" data-bs-target="#addToolForm">
                    {{ $isArabic ? 'إلغاء' : 'Cancel' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Validation Errors --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Inventory Tools --}}
<div class="row g-4">

    @forelse($tools as $tool)

        <div class="col-xl-4 col-md-6">
            <div class="content-card tool-card h-100
                {{ $tool->isLowStock() ? 'low-stock-card' : '' }}">

                <div class="tool-image-wrapper">
                    @if($tool->image)
                        <img src="{{ asset('storage/' . $tool->image) }}"
                             alt="{{ $tool->name }}" class="tool-image">
                    @else
                        <div class="no-tool-image">
                            <i class="fas fa-box-open"></i>
                        </div>
                    @endif

                    @if($tool->isLowStock())
                        <span class="low-stock-badge">
                            {{ $isArabic ? 'مخزون منخفض' : 'Low Stock' }}
                        </span>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-start mt-3">
                    <h5 class="fw-bold mb-1">{{ $tool->name }}</h5>
                    <span class="tool-price">
                        {{ number_format($tool->price, 2) }}
                    </span>
                </div>

                <hr>

                <div class="tool-info">
                    <div>
                        <span>{{ $isArabic ? 'الكمية' : 'Quantity' }}</span>
                        <strong class="{{ $tool->isLowStock() ? 'text-danger' : '' }}">
                            {{ $tool->quantity }}
                        </strong>
                    </div>

                    <div>
                        <span>{{ $isArabic ? 'تاريخ الشراء' : 'Purchase Date' }}</span>
                        <strong>{{ $tool->purchase_date->format('d/m/Y') }}</strong>
                    </div>

                    <div>
                        <span>{{ $isArabic ? 'تاريخ الانتهاء' : 'Expiry Date' }}</span>
                        <strong>
                            {{ $tool->expiry_date ? $tool->expiry_date->format('d/m/Y') : '—' }}
                        </strong>
                    </div>

                    <div>
                        <span>{{ $isArabic ? 'حد التنبيه' : 'Alert Level' }}</span>
                        <strong>{{ $tool->low_stock_threshold }}</strong>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">

                    <button class="btn btn-outline-dark flex-fill"
                            data-bs-toggle="collapse"
                            data-bs-target="#editTool{{ $tool->id }}">
                        <i class="fas fa-pen"></i>
                        {{ $isArabic ? 'تعديل' : 'Edit' }}
                    </button>

                    <form action="{{ route('inventory.destroy', $tool) }}"
                          method="POST"
                          onsubmit="return confirm('{{ $isArabic ? 'هل أنت متأكد من حذف الأداة؟' : 'Are you sure you want to delete this tool?' }}')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>

                </div>

                {{-- Edit Form --}}
                <div class="collapse mt-3" id="editTool{{ $tool->id }}">
                    <div class="edit-tool-box">

                        <h6 class="fw-bold mb-3">
                            {{ $isArabic ? 'تعديل الأداة' : 'Edit Tool' }}
                        </h6>

                        <form action="{{ route('inventory.update', $tool) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <label class="form-label">
                                {{ $isArabic ? 'اسم الأداة' : 'Tool Name' }}
                            </label>
                            <input type="text" name="name" class="form-control mb-3"
                                   value="{{ $tool->name }}" required>

                            <label class="form-label">
                                {{ $isArabic ? 'تغيير الصورة' : 'Change Image' }}
                            </label>
                            <input type="file" name="image"
                                   class="form-control mb-3" accept="image/*">

                            <label class="form-label">
                                {{ $isArabic ? 'تاريخ الشراء' : 'Purchase Date' }}
                            </label>
                            <input type="date" name="purchase_date"
                                   class="form-control mb-3"
                                   value="{{ $tool->purchase_date->format('Y-m-d') }}" required>

                            <label class="form-label">
                                {{ $isArabic ? 'تاريخ الانتهاء' : 'Expiry Date' }}
                            </label>
                            <input type="date" name="expiry_date"
                                   class="form-control mb-3"
                                   value="{{ $tool->expiry_date ? $tool->expiry_date->format('Y-m-d') : '' }}">

                            <label class="form-label">
                                {{ $isArabic ? 'السعر' : 'Price' }}
                            </label>
                            <input type="number" name="price" class="form-control mb-3"
                                   min="0" step="0.01" value="{{ $tool->price }}" required>

                            <label class="form-label">
                                {{ $isArabic ? 'الكمية' : 'Quantity' }}
                            </label>
                            <input type="number" name="quantity"
                                   class="form-control mb-3" min="0"
                                   value="{{ $tool->quantity }}" required>

                            <label class="form-label">
                                {{ $isArabic ? 'حد التنبيه' : 'Low Stock Alert' }}
                            </label>
                            <input type="number" name="low_stock_threshold"
                                   class="form-control mb-3" min="0"
                                   value="{{ $tool->low_stock_threshold }}" required>

                            <button type="submit" class="gold-btn w-100">
                                {{ $isArabic ? 'حفظ التعديلات' : 'Save Changes' }}
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="content-card text-center py-5">
                <i class="fas fa-box-open empty-icon mb-3"></i>
                <h5 class="fw-bold">
                    {{ $isArabic ? 'لا توجد أدوات في المخزون' : 'No Tools in Inventory' }}
                </h5>
                <p class="text-muted mb-0">
                    {{ $isArabic ? 'ابدئي بإضافة أول أداة إلى المخزون.' : 'Start by adding your first tool.' }}
                </p>
            </div>
        </div>

    @endforelse

</div>

@endsection

@push('styles')
<style>
    .inventory-summary {
        border-radius: 14px;
    }

    .summary-icon {
        font-size: 30px;
        color: var(--gold);
        opacity: .8;
    }

    .tool-card {
        border-radius: 15px;
        transition: .2s ease;
        border: 1px solid #EEEAE1;
    }

    .tool-card:hover {
        transform: translateY(-3px);
    }

    .low-stock-card {
        border: 2px solid #dc3545 !important;
        background: #fffafa;
    }

    .tool-image-wrapper {
        height: 190px;
        position: relative;
        background: #F7F6F2;
        border-radius: 12px;
        overflow: hidden;
    }

    .tool-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 10px;
    }

    .no-tool-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: var(--gold);
        font-size: 55px;
    }

    .low-stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #dc3545;
        color: white;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: bold;
    }

    .tool-price {
        color: var(--gold);
        font-weight: 700;
        font-size: 16px;
    }

    .tool-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .tool-info div {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 13px;
    }

    .tool-info span {
        color: #87909A;
    }

    .tool-info strong {
        text-align: end;
    }

    .edit-tool-box {
        background: #F7F6F2;
        border-radius: 10px;
        padding: 15px;
    }

    .empty-icon {
        font-size: 45px;
        color: var(--gold);
    }

    html[dir="rtl"] .low-stock-badge {
        right: auto;
        left: 10px;
    }
</style>
@endpush
