@extends('layouts.app')

@php
    $isArabic = str_starts_with(app()->getLocale(), 'ar');
@endphp

@section('title', __('messages.dental_studio') . ' | Dental Elite')

@section('content')
    <div class="container-fluid py-4 dental-page">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">{{ __('messages.dental_studio') }}</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-user me-1"></i>
                    <strong>{{ $patient->first_name }} {{ $patient->last_name }}</strong>
                    <span class="ms-2">{{ $patient->patient_number }}</span>
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                @if ($canManageProcedures)
                    <a href="{{ route('procedures.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list-check me-1"></i>
                        {{ $isArabic ? 'الإجراءات والخطوات' : 'Procedures & Steps' }}
                    </a>
                @endif

                <button type="button" class="btn btn-gold btn-lg px-4" id="btn-new-diagnosis">
                    <i class="fas fa-plus me-1"></i>
                    {{ $isArabic ? 'تشخيص جديد' : 'New Diagnosis' }}
                </button>
            </div>
        </div>

        {{-- Summary --}}
        <div class="row g-3 mb-4" id="summary-row">
            <div class="col-6 col-lg-2">
                <div class="stat-tile red">
                    <small>{{ $isArabic ? 'بحاجة علاج' : 'To treat' }}</small>
                    <strong id="stat-planned">0</strong>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="stat-tile orange">
                    <small>{{ $isArabic ? 'قيد العلاج' : 'In progress' }}</small>
                    <strong id="stat-progress">0</strong>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="stat-tile green">
                    <small>{{ $isArabic ? 'مكتمل' : 'Completed' }}</small>
                    <strong id="stat-completed">0</strong>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="stat-tile">
                    <small>{{ $isArabic ? 'إجمالي الخطة' : 'Plan total' }}</small>
                    <strong id="stat-total">0.00</strong>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="stat-tile">
                    <small>{{ $isArabic ? 'المدفوع' : 'Paid' }}</small>
                    <strong id="stat-paid" class="text-success">0.00</strong>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="stat-tile">
                    <small>{{ $isArabic ? 'مستحق (خطوات منجزة غير مدفوعة)' : 'Due (done, unpaid)' }}</small>
                    <strong id="stat-due" class="text-danger">0.00</strong>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- Dental Chart --}}
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm chart-card h-100">

                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0">{{ __('messages.dental_chart') }}</h5>

                        <div class="legend">
                            <span><i class="dot red"></i>{{ $isArabic ? 'بحاجة علاج' : 'To treat' }}</span>
                            <span><i class="dot orange"></i>{{ $isArabic ? 'قيد العلاج' : 'In progress' }}</span>
                            <span><i class="dot green"></i>{{ $isArabic ? 'مكتمل' : 'Completed' }}</span>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="arch-label">{{ __('messages.upper_jaw') }}</div>

                        <div class="arch-stage">
                            <img src="{{ asset('images/dental-arches.png') }}" alt="Dental arches">
                            <div class="hotspot-layer" id="tooth-hotspots"></div>
                        </div>

                        <div class="arch-label lower-label">{{ __('messages.lower_jaw') }}</div>

                        <div class="text-center mt-2">
                            <button type="button" class="btn btn-sm btn-outline-dark" id="btn-general">
                                <i class="fas fa-teeth-open me-1"></i>
                                {{ $isArabic ? 'علاجات عامة (كل الفم)' : 'Whole-mouth treatments' }}
                                <span class="badge bg-dark ms-1" id="general-count">0</span>
                            </button>
                        </div>

                        <div class="chart-hint">
                            {{ $isArabic ? 'اضغط على أي سن لفتح علاجاته وخطواته' : 'Tap any tooth to open its treatments and steps' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Treatment Plan --}}
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm chart-card h-100">

                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-route me-1 gold-text"></i>
                                {{ $isArabic ? 'خطة العلاج' : 'Treatment Plan' }}
                            </h5>
                        </div>

                        <div class="btn-group btn-group-sm mt-3 w-100" role="group" id="plan-filter">
                            <button type="button" class="btn btn-outline-secondary active" data-filter="open">
                                {{ $isArabic ? 'المتبقي' : 'Remaining' }}
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-filter="completed">
                                {{ $isArabic ? 'المكتمل' : 'Completed' }}
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-filter="all">
                                {{ $isArabic ? 'الكل' : 'All' }}
                            </button>
                        </div>
                    </div>

                    <div class="card-body plan-body">
                        <div id="plan-list"></div>

                        <div id="plan-empty" class="text-center text-muted py-5">
                            <i class="fas fa-tooth fa-2x mb-3 d-block opacity-50"></i>
                            {{ $isArabic
                                ? 'لا يوجد علاجات بعد. اضغط "تشخيص جديد" وحدد الأسنان والعلاج.'
                                : 'No treatments yet. Press "New Diagnosis" and pick the teeth and the treatment.' }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============ Diagnosis Modal ============ --}}
    <div class="modal fade" id="diagnosisModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-stethoscope me-1 gold-text"></i>
                        {{ $isArabic ? 'تشخيص جديد' : 'New Diagnosis' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- Step 1: teeth --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">
                            <span class="step-badge">1</span>
                            {{ $isArabic ? 'اختر الأسنان' : 'Choose the teeth' }}
                        </h6>

                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="diag-general">
                            <label class="form-check-label" for="diag-general">
                                {{ $isArabic ? 'علاج عام (كل الفم)' : 'Whole mouth' }}
                            </label>
                        </div>
                    </div>

                    <div id="diag-teeth" class="teeth-picker"></div>

                    <div class="small text-muted mt-1" id="diag-teeth-selected"></div>

                    <hr>

                    {{-- Step 2: procedure --}}
                    <h6 class="fw-bold mb-2">
                        <span class="step-badge">2</span>
                        {{ $isArabic ? 'اختر العلاج' : 'Choose the treatment' }}
                    </h6>

                    <div id="diag-procedures" class="procedure-picker"></div>

                    <div id="diag-custom" class="row g-2 mt-2 d-none">
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="diag-custom-name" maxlength="150"
                                placeholder="{{ $isArabic ? 'اسم العلاج' : 'Treatment name' }}">
                        </div>
                        <div class="col-md-4">
                            <input type="number" class="form-control" id="diag-custom-price" min="0" step="0.01"
                                placeholder="{{ $isArabic ? 'السعر (اختياري)' : 'Price (optional)' }}">
                        </div>
                    </div>

                    <div id="diag-steps-preview" class="steps-preview mt-3 d-none"></div>

                    <label class="form-label fw-semibold mt-3">
                        {{ $isArabic ? 'ملاحظات (اختياري)' : 'Notes (optional)' }}
                    </label>
                    <textarea id="diag-notes" class="form-control" rows="2" maxlength="2000"></textarea>

                    <div id="diag-error" class="alert alert-danger mt-3 mb-0 d-none"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        {{ $isArabic ? 'إغلاق' : 'Close' }}
                    </button>

                    <button type="button" class="btn btn-outline-dark" id="diag-save-more">
                        {{ $isArabic ? 'إضافة وتشخيص آخر' : 'Add & diagnose more' }}
                    </button>

                    <button type="button" class="btn btn-gold px-4" id="diag-save">
                        <i class="fas fa-check me-1"></i>
                        {{ $isArabic ? 'إضافة للخطة' : 'Add to plan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ Details Modal (tooth / treatment) ============ --}}
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="details-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="details-body"></div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-dark" id="details-add">
                        <i class="fas fa-plus me-1"></i>
                        {{ $isArabic ? 'إضافة علاج' : 'Add treatment' }}
                    </button>

                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        {{ $isArabic ? 'إغلاق' : 'Close' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div id="studio-toast" class="studio-toast d-none" role="status" aria-live="polite"></div>
@endsection


@push('styles')
    <style>
        .dental-page {
            color: #17243a;
        }

        .gold-text {
            color: #B99A62;
        }

        .chart-card {
            border: 1px solid #e7dfd2 !important;
            border-radius: 18px;
            overflow: hidden;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d9ad62, #a96b12);
            color: #fff;
            border: 0;
            font-weight: 700;
        }

        .btn-gold:hover,
        .btn-gold:focus {
            color: #fff;
            opacity: .92;
        }

        /* Summary tiles */
        .stat-tile {
            background: #fff;
            border: 1px solid #e7dfd2;
            border-radius: 14px;
            padding: 12px 14px;
            height: 100%;
            border-top: 4px solid #d8cfc0;
        }

        .stat-tile small {
            display: block;
            color: #7b8491;
            font-size: 12px;
        }

        .stat-tile strong {
            font-size: 22px;
        }

        .stat-tile.red { border-top-color: #dc3545; }
        .stat-tile.orange { border-top-color: #f59e0b; }
        .stat-tile.green { border-top-color: #16a34a; }

        /* Legend */
        .legend {
            display: flex;
            gap: 14px;
            font-size: 13px;
        }

        .dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-inline-end: 5px;
            vertical-align: -1px;
        }

        .dot.red { background: #dc3545; }
        .dot.orange { background: #f59e0b; }
        .dot.green { background: #16a34a; }

        /* Chart */
        .arch-label {
            text-align: center;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #9a6b24;
            margin: 2px 0 8px;
        }

        .lower-label {
            margin-top: 8px;
        }

        .arch-stage {
            position: relative;
            width: 100%;
            max-width: 850px;
            margin: auto;
        }

        .arch-stage img {
            display: block;
            width: 100%;
            height: auto;
        }

        .hotspot-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .tooth-hotspot {
            position: absolute;
            transform: translate(-50%, -50%);
            width: 36px;
            height: 36px;
            border: 2px solid rgba(23, 36, 58, .15);
            border-radius: 50%;
            background: rgba(255, 255, 255, .55);
            color: #17243a;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            pointer-events: auto;
            padding: 0;
            transition: transform .12s ease, box-shadow .12s ease;
        }

        .tooth-hotspot:hover {
            transform: translate(-50%, -50%) scale(1.15);
            border-color: #c58b2c;
        }

        .tooth-hotspot.s-planned {
            background: #dc3545;
            border-color: #a71d2a;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, .25);
        }

        .tooth-hotspot.s-in_progress {
            background: #f59e0b;
            border-color: #b45309;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, .3);
        }

        .tooth-hotspot.s-completed {
            background: #16a34a;
            border-color: #0f7a35;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, .25);
        }

        .chart-hint {
            text-align: center;
            color: #7b8491;
            font-size: 12px;
            margin-top: 8px;
        }

        /* Plan list */
        .plan-body {
            max-height: 680px;
            overflow-y: auto;
        }

        .plan-item {
            border: 1px solid #ece5d9;
            border-inline-start: 5px solid #d8cfc0;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            background: #fff;
        }

        .plan-item.s-planned { border-inline-start-color: #dc3545; }
        .plan-item.s-in_progress { border-inline-start-color: #f59e0b; }
        .plan-item.s-completed { border-inline-start-color: #16a34a; background: #fbfefc; }

        .plan-order {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #17243a;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tooth-chip {
            display: inline-block;
            min-width: 38px;
            text-align: center;
            padding: 2px 8px;
            border-radius: 8px;
            font-weight: 800;
            color: #fff;
            background: #6c757d;
        }

        .tooth-chip.s-planned { background: #dc3545; }
        .tooth-chip.s-in_progress { background: #f59e0b; }
        .tooth-chip.s-completed { background: #16a34a; }

        .progress-thin {
            height: 6px;
            border-radius: 6px;
        }

        .order-btn {
            border: 1px solid #e2dccf;
            background: #fff;
            border-radius: 6px;
            width: 28px;
            height: 24px;
            padding: 0;
            line-height: 1;
            color: #555;
        }

        .order-btn:disabled {
            opacity: .3;
        }

        .next-step-btn {
            font-size: 13px;
        }

        /* Diagnosis modal */
        .step-badge {
            display: inline-flex;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #B99A62;
            color: #fff;
            font-size: 13px;
            align-items: center;
            justify-content: center;
            margin-inline-end: 6px;
        }

        .teeth-picker {
            direction: ltr;
        }

        .teeth-picker .jaw-row {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 8px;
        }

        .teeth-picker .quadrant {
            display: flex;
            gap: 4px;
        }

        .teeth-picker .jaw-divider {
            border-top: 2px dashed #e2dccf;
            margin: 4px 0 8px;
        }

        .pick-tooth {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 2px solid #d8d3cc;
            background: #fff;
            font-weight: 800;
            font-size: 14px;
            padding: 0;
        }

        .pick-tooth.selected {
            background: #17243a;
            border-color: #17243a;
            color: #fff;
        }

        .teeth-picker.disabled {
            opacity: .35;
            pointer-events: none;
        }

        .procedure-picker {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 8px;
        }

        .pick-procedure {
            min-height: 52px;
            border: 2px solid #e2dccf;
            border-radius: 12px;
            background: #fff;
            font-weight: 700;
            padding: 6px 10px;
        }

        .pick-procedure.selected {
            border-color: #a96b12;
            background: #fff7e8;
            color: #7a4d0c;
        }

        .steps-preview {
            background: #faf7f1;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
        }

        /* Details modal */
        .treat-card {
            border: 1px solid #ece5d9;
            border-radius: 14px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .treat-card-header {
            padding: 12px 14px;
            background: #faf7f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .step-line {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-top: 1px solid #f1ece3;
        }

        .step-line.done .step-name {
            text-decoration: line-through;
            color: #6b7280;
        }

        .big-check {
            width: 28px;
            height: 28px;
            cursor: pointer;
            flex-shrink: 0;
            margin: 0;
        }

        .big-check:checked {
            background-color: #16a34a;
            border-color: #16a34a;
        }

        .paid-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            font-size: 13px;
            margin: 0;
            cursor: pointer;
        }

        .paid-toggle input {
            width: 22px;
            height: 22px;
            margin: 0;
            cursor: pointer;
        }

        .paid-toggle input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .step-price {
            width: 100px;
        }

        .step-date {
            width: 140px;
        }

        .status-badge {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 20px;
            color: #fff;
        }

        .status-badge.s-planned { background: #dc3545; }
        .status-badge.s-in_progress { background: #f59e0b; }
        .status-badge.s-completed { background: #16a34a; }

        .legacy-note {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .busy {
            opacity: .55;
            pointer-events: none;
        }

        .studio-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2000;
            background: #17243a;
            color: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
            max-width: 90vw;
        }

        .studio-toast.error {
            background: #b42318;
        }

        @media (max-width: 768px) {
            .tooth-hotspot {
                width: 26px;
                height: 26px;
                font-size: 10px;
            }

            .pick-tooth {
                width: 32px;
                height: 34px;
                font-size: 12px;
            }

            .teeth-picker .jaw-row {
                gap: 6px;
            }

            .teeth-picker .quadrant {
                gap: 2px;
            }

            .step-line {
                flex-wrap: wrap;
            }
        }
    </style>
@endpush


@push('scripts')
    <script>
        window.dentalStudioConfig = {
            locale: @json($isArabic ? 'ar' : 'en'),
            csrfToken: @json(csrf_token()),
            procedures: @json($procedures),
            items: @json($items),
            legacy: @json($legacyRecords),
            urls: {
                store: @json(route('treatment-items.store', $patient)),
                item: @json(route('treatment-items.update', [$patient, '__ID__'])),
                move: @json(route('treatment-items.move', [$patient, '__ID__'])),
                step: @json(route('treatment-steps.update', [$patient, '__ID__']))
            }
        };
    </script>

    <script src="{{ asset('js/dental-studio.js') }}?v={{ filemtime(public_path('js/dental-studio.js')) }}"></script>
@endpush
