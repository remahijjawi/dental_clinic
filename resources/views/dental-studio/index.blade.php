@extends('layouts.app')

@php
    $isArabic = str_starts_with(app()->getLocale(), 'ar');
@endphp

@section('content')
    <div class="container-fluid py-4 dental-page">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">{{ __('messages.dental_studio') }}</h2>
                <p class="text-muted mb-0">
                    {{ __('messages.dental_studio_subtitle') }}
                </p>
            </div>

            <span class="badge bg-dark p-2">
                {{ __('messages.patient_label') }}
                {{ $patient->first_name }} {{ $patient->last_name }}
            </span>
        </div>

        <div class="row g-4">

            {{-- Dental Chart --}}
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm chart-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">{{ __('messages.dental_chart') }}</h5>
                    </div>

                    <div class="card-body">

                        <div class="arch-label">
                            {{ __('messages.upper_jaw') }}
                        </div>

                        <div class="arch-stage" id="upper-stage">
                            <img src="{{ asset('images/dental-arches.png') }}" alt="Dental arches">

                            <div class="hotspot-layer" id="upper-hotspots"></div>
                        </div>

                        <div class="arch-label lower-label">
                            {{ __('messages.lower_jaw') }}
                        </div>

                        <div class="chart-hint">
                            {{ __('messages.chart_hint') }}
                        </div>

                    </div>
                </div>
            </div>

            {{-- Tooth Information --}}
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm info-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            {{ __('messages.tooth_information') }}
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="selected-panel">

                            <div class="selected-icon">🦷</div>

                            <div>
                                <div class="small text-muted">
                                    {{ __('messages.selected_tooth') }}
                                </div>

                                <div class="selected-number" id="selected-number">
                                    —
                                </div>
                            </div>

                            <div class="selected-jaw">
                                <strong id="selected-jaw">
                                    {{ __('messages.no_tooth_selected') }}
                                </strong>

                                <div class="small text-muted" id="selected-type">
                                    {{ __('messages.choose_a_tooth') }}
                                </div>
                            </div>

                        </div>

                        {{-- Treatment Status --}}
                        <label class="form-label fw-semibold mt-4">
                            {{ __('messages.treatment_status') }}
                        </label>

                        <select id="treatment-status" class="form-select mb-3">

                            <option value="">
                                {{ __('messages.select_status') }}
                            </option>

                            <option value="Healthy">
                                {{ __('messages.healthy') }}
                            </option>

                            <option value="Requires Treatment">
                                {{ __('messages.requires_treatment') }}
                            </option>

                            <option value="Treatment Planned">
                                {{ __('messages.treatment_planned') }}
                            </option>

                            <option value="Treatment Completed">
                                {{ __('messages.treatment_completed') }}
                            </option>

                        </select>

                        {{-- Tooth Condition --}}
                        <label class="form-label fw-semibold">
                            {{ __('messages.tooth_condition') }}
                        </label>

                        <div class="condition-grid" id="condition-grid">

                            <button type="button" data-condition="Healthy" class="condition healthy">
                                {{ __('messages.healthy') }}
                            </button>

                            <button type="button" data-condition="Caries" class="condition caries">
                                {{ __('messages.caries') }}
                            </button>

                            <button type="button" data-condition="Filled" class="condition filled">
                                {{ __('messages.filled') }}
                            </button>

                            <button type="button" data-condition="Root Canal" class="condition root">
                                {{ __('messages.root_canal') }}
                            </button>

                            <button type="button" data-condition="Crown" class="condition crown">
                                {{ __('messages.crown') }}
                            </button>

                            <button type="button" data-condition="Implant" class="condition implant">
                                {{ $isArabic ? 'زراعة الأسنان' : 'Dental Implant' }}
                            </button>

                            <button type="button" data-condition="Missing" class="condition missing">
                                {{ __('messages.missing') }}
                            </button>

                            <button type="button" data-condition="Extraction" class="condition extraction">
                                {{ __('messages.extraction') }}
                            </button>

                            <button type="button" data-condition="Other" class="condition other">
                                {{ __('messages.other') }}
                            </button>

                        </div>

                        {{-- Treatment / Procedure --}}
                        <label class="form-label fw-semibold mt-4">
                            {{ __('messages.treatment_procedure') }}
                        </label>

                        <select id="tooth-treatment" class="form-select mb-3">

                            <option value="">
                                {{ __('messages.select_treatment') }}
                            </option>

                            <option value="Cleaning">
                                {{ __('messages.cleaning') }}
                            </option>

                            <option value="Teeth Cleaning">
                                {{ $isArabic ? 'تنظيف الأسنان' : 'Teeth Cleaning' }}
                            </option>

                            <option value="Filling">
                                {{ __('messages.filling') }}
                            </option>

                            <option value="Root Canal Treatment">
                                {{ __('messages.root_canal_treatment') }}
                            </option>

                            <option value="Crown">
                                {{ __('messages.crown') }}
                            </option>

                            <option value="Implant">
                                {{ $isArabic ? 'زراعة الأسنان' : 'Dental Implant' }}
                            </option>

                            <option value="Extraction">
                                {{ __('messages.extraction') }}
                            </option>

                            <option value="Scaling">
                                {{ __('messages.scaling') }}
                            </option>

                            <option value="Other">
                                {{ __('messages.other') }}
                            </option>

                        </select>

                        {{-- Clinical Notes --}}
                        <label class="form-label fw-semibold mt-4">
                            {{ __('messages.clinical_notes') }}
                        </label>

                        <textarea id="clinical-notes" class="form-control" rows="4"
                            placeholder="{{ __('messages.clinical_notes_placeholder') }}"></textarea>

                        {{-- Buttons --}}
                        <button type="button" id="save-tooth" class="btn btn-gold w-100 mt-3">
                            {{ __('messages.save_changes') }}
                        </button>

                        <button type="button" id="clear-tooth" class="btn btn-outline-secondary w-100 mt-2">
                            {{ __('messages.clear') }}
                        </button>

                        <div id="chart-message" class="small mt-3" aria-live="polite"></div>

                    </div>
                </div>

                {{-- Legend --}}
                <div class="legend-card mt-3">

                    <span>
                        <i class="dot healthy-dot"></i>
                        {{ __('messages.healthy') }}
                    </span>

                    <span>
                        <i class="dot caries-dot"></i>
                        {{ __('messages.caries') }}
                    </span>

                    <span>
                        <i class="dot filled-dot"></i>
                        {{ __('messages.filled') }}
                    </span>

                    <span>
                        <i class="dot root-dot"></i>
                        {{ __('messages.root_canal') }}
                    </span>

                    <span>
                        <i class="dot crown-dot"></i>
                        {{ __('messages.crown') }}
                    </span>

                    <span>
                        <i class="dot implant-dot"></i>
                        {{ $isArabic ? 'زراعة الأسنان' : 'Dental Implant' }}
                    </span>

                    <span>
                        <i class="dot missing-dot"></i>
                        {{ __('messages.missing') }}
                    </span>

                    <span>
                        <i class="dot extraction-dot"></i>
                        {{ __('messages.extraction') }}
                    </span>

                </div>
            </div>

        </div>
    </div>

    {{-- Dental Treatment Summary --}}
    <div class="card border-0 shadow-sm mt-4 chart-card">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                {{ $isArabic ? 'ملخص علاجات الأسنان' : 'Dental Treatment Summary' }}
            </h5>

            <span class="badge bg-dark">
                <span id="dental-summary-count">0</span>
                {{ $isArabic ? 'أسنان' : 'Teeth' }}
            </span>

        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>{{ $isArabic ? 'رقم السن' : 'Tooth No.' }}</th>
                            <th>{{ $isArabic ? 'حالة السن' : 'Condition' }}</th>
                            <th>{{ $isArabic ? 'العلاج' : 'Treatment' }}</th>
                            <th>{{ $isArabic ? 'حالة العلاج' : 'Treatment Status' }}</th>
                            <th>{{ $isArabic ? 'الملاحظات الطبية' : 'Clinical Notes' }}</th>
                            <th>{{ $isArabic ? 'تاريخ الحفظ' : 'Date Saved' }}</th>
                        </tr>
                    </thead>

                    <tbody id="dental-summary-body"></tbody>

                </table>
            </div>

            <p id="dental-summary-empty" class="text-muted text-center py-4 mb-0">
                {{ $isArabic ? 'لا توجد سجلات أسنان لهذا المريض حتى الآن' : 'No teeth have been recorded for this patient yet.' }}
            </p>

        </div>
    </div>
@endsection


@push('styles')
    <style>
        .dental-page {
            color: #17243a;
        }

        .chart-card,
        .info-card {
            border: 1px solid #e7dfd2;
            border-radius: 18px;
            overflow: hidden;
        }

        .arch-label {
            text-align: center;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #9a6b24;
            margin: 2px 0 8px;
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
            width: 34px;
            height: 34px;
            border: 2px solid transparent;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0);
            color: #17243a;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            pointer-events: auto;
            padding: 0;
            text-shadow: 0 1px 3px #fff, 0 0 5px #fff;
        }

        .tooth-hotspot:hover {
            border-color: #c58b2c;
            background: rgba(255, 255, 255, .5);
        }

        .tooth-hotspot.active {
            border: 3px solid #c58b2c;
            background: rgba(255, 255, 255, .8);
            color: #9a6414;
        }

        .tooth-hotspot.has-condition {
            background: #facc15;
            border: 2px solid #d4a017;
            color: #17243a;
            text-shadow: none;
            box-shadow: 0 0 0 4px rgba(250, 204, 21, .35);
        }

        .tooth-hotspot.has-condition:hover {
            background: #eab308;
        }

        .tooth-hotspot.has-condition.active {
            background: #eab308;
            border: 3px solid #92630c;
            box-shadow: 0 0 0 5px rgba(250, 204, 21, .4);
        }

        .tooth-number-cell {
            color: #a96b12 !important;
        }

        .lower-label {
            margin-top: 8px;
        }

        .chart-hint {
            text-align: center;
            color: #7b8491;
            font-size: 12px;
            margin-top: 8px;
        }

        .selected-panel {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border: 1px solid #e6e0d7;
            border-radius: 14px;
        }

        .selected-icon {
            font-size: 42px;
        }

        .selected-number {
            color: #bd8120;
            font-size: 42px;
            line-height: 1.1;
            font-weight: 800;
        }

        .selected-jaw {
            border-left: 1px solid #ddd;
            padding-left: 14px;
            margin-left: auto;
            min-width: 125px;
        }

        .condition-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .condition {
            min-height: 48px;
            border: 1px solid #d8d3cc;
            border-radius: 10px;
            background: #fff;
            font-weight: 600;
        }

        .condition.active {
            outline: 2px solid currentColor;
            background: #fffaf0;
        }

        .healthy {
            color: #16803c;
        }

        .caries {
            color: #d92d32;
        }

        .filled {
            color: #168bd2;
        }

        .root {
            color: #963bd1;
        }

        .crown {
            color: #bd8120;
        }

        .implant {
            color: #087e8b;
        }

        .missing {
            color: #737373;
        }

        .extraction {
            color: #c93434;
        }

        .other {
            color: #344054;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d9ad62, #a96b12);
            color: white;
            border: 0;
            font-weight: 700;
            padding: 12px;
        }

        .legend-card {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px;
            background: #fff;
            border: 1px solid #e7dfd2;
            border-radius: 14px;
            font-size: 11px;
        }

        .legend-card span {
            white-space: nowrap;
        }

        .dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 4px;
        }

        .healthy-dot {
            background: #16803c;
        }

        .caries-dot {
            background: #d92d32;
        }

        .filled-dot {
            background: #168bd2;
        }

        .root-dot {
            background: #963bd1;
        }

        .crown-dot {
            background: #d9a52e;
        }

        .implant-dot {
            background: #087e8b;
        }

        .missing-dot {
            background: #999;
        }

        .extraction-dot {
            background: #c93434;
        }

        @media(max-width:768px) {

            .selected-panel {
                flex-wrap: wrap;
            }

            .selected-jaw {
                min-width: 100%;
                border-left: 0;
                padding-left: 0;
                margin-left: 0;
            }

            .tooth-hotspot {
                width: 28px;
                height: 28px;
                font-size: 11px;
            }

        }

        /* RTL adjustments */
        html[dir="rtl"] .selected-jaw {
            border-left: 0;
            border-right: 1px solid #ddd;
            padding-left: 0;
            padding-right: 14px;
            margin-left: 0;
            margin-right: auto;
        }

        html[dir="rtl"] .dot {
            margin-right: 0;
            margin-left: 4px;
        }

        @media(max-width:768px) {
            html[dir="rtl"] .selected-jaw {
                border-right: 0;
                padding-right: 0;
                margin-right: 0;
            }
        }
    </style>
@endpush


@push('scripts')
    <script>
        window.dentalStudioConfig = {
            patientId: @json($patient->id),
            saveUrl: @json(route('tooth-records.store', $patient->id)),
            csrfToken: @json(csrf_token()),
            records: @json($records->values())
        };
    </script>

    <script src="{{ asset('js/dental-chart.js') }}"></script>
@endpush