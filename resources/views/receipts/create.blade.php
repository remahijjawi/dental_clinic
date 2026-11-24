
@extends('layouts.app')

@section('content')

@php
    $isArabic = app()->getLocale() === 'ar';

    $patientSearchData = [];

    foreach ($patients as $patient) {
        $patientSearchData[] = [
            'id' => $patient->id,
            'name' => trim($patient->first_name . ' ' . $patient->last_name),
            'number' => $patient->patient_number ?? '',
        ];
    }

    $oldNameType = old('name_type', old('patient_id') ? 'registered' : 'registered');
@endphp

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                {{ $isArabic ? 'إضافة سند قبض' : 'Add Receipt Voucher' }}
            </h2>
            <p class="text-muted mb-0">
                {{ $isArabic ? 'إنشاء سند قبض جديد' : 'Create a new receipt voucher' }}
            </p>
        </div>

        <a href="{{ route('receipts.index') }}" class="btn btn-outline-secondary">
            <i class="fas {{ $isArabic ? 'fa-arrow-right' : 'fa-arrow-left' }}"></i>
            {{ $isArabic ? 'رجوع' : 'Back' }}
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>
                {{ $isArabic ? 'يرجى تصحيح الأخطاء التالية' : 'Please correct the following errors' }}
            </strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="receipt-card">

        <div class="receipt-card-header">
            <div>
                <h5 class="mb-1">
                    {{ $isArabic ? 'بيانات السند' : 'Voucher Information' }}
                </h5>
                <small>
                    {{ $isArabic ? 'أدخل تفاصيل سند القبض' : 'Enter receipt details' }}
                </small>
            </div>

            <i class="fas fa-file-invoice-dollar"></i>
        </div>

        <div class="p-4">

            <form action="{{ route('receipts.store') }}" method="POST" id="receiptForm">
                @csrf

                <div class="mb-4">

                    <label class="form-label fw-bold">
                        {{ $isArabic ? 'صاحب السند' : 'Receipt Owner' }}
                    </label>

                    <div class="owner-options">

                        <label class="owner-option {{ $oldNameType === 'registered' ? 'active' : '' }}"
                               id="registeredLabel">

                            <input
                                type="radio"
                                name="name_type"
                                value="registered"
                                id="registeredOption"
                                {{ $oldNameType === 'registered' ? 'checked' : '' }}
                            >

                            <span>
                                <i class="fas fa-user-check"></i>
                                {{ $isArabic ? 'مريض مسجل' : 'Registered Patient' }}
                            </span>
                        </label>

                        <label class="owner-option {{ $oldNameType === 'manual' ? 'active' : '' }}"
                               id="manualLabel">

                            <input
                                type="radio"
                                name="name_type"
                                value="manual"
                                id="manualOption"
                                {{ $oldNameType === 'manual' ? 'checked' : '' }}
                            >

                            <span>
                                <i class="fas fa-user-edit"></i>
                                {{ $isArabic ? 'إدخال اسم يدوي' : 'Enter Name Manually' }}
                            </span>
                        </label>

                    </div>
                </div>

                <div id="registeredPatientSection" class="mb-4">

                    <label class="form-label fw-bold">
                        {{ $isArabic ? 'البحث عن المريض' : 'Search Patient' }}
                    </label>

                    <div class="search-wrapper">
                        <i class="fas fa-search search-icon"></i>

                        <input
                            type="text"
                            id="patientSearch"
                            class="form-control patient-search"
                            placeholder="{{ $isArabic ? 'ابحث بالاسم أو رقم المريض...' : 'Search by patient name or number...' }}"
                            autocomplete="off"
                        >

                        <button
                            type="button"
                            id="clearPatient"
                            class="clear-search"
                            style="display:none;"
                            aria-label="{{ $isArabic ? 'مسح البحث' : 'Clear search' }}"
                        >
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div id="patientResults" class="patient-results" style="display:none;"></div>

                    <input
                        type="hidden"
                        name="patient_id"
                        id="patient_id"
                        value="{{ old('patient_id') }}"
                    >

                    <div id="selectedPatient" class="selected-patient" style="display:none;">

                        <div class="selected-patient-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="selected-patient-info">
                            <strong id="selectedPatientName"></strong>
                            <small id="selectedPatientNumber"></small>
                        </div>

                        <button type="button" id="removeSelectedPatient"
                                aria-label="{{ $isArabic ? 'إزالة المريض' : 'Remove patient' }}">
                            <i class="fas fa-times"></i>
                        </button>

                    </div>

                    <small class="field-hint">
                        {{ $isArabic ? 'اكتب اسم المريض أو رقمه للبحث' : 'Enter the patient name or number to search' }}
                    </small>

                    @error('patient_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                </div>

                <div id="manualPatientSection" class="mb-4" style="display:none;">

                    <label for="person_name" class="form-label fw-bold">
                        {{ $isArabic ? 'اسم صاحب السند' : 'Receipt Owner Name' }}
                    </label>

                    <input
                        type="text"
                        name="person_name"
                        id="person_name"
                        class="form-control"
                        value="{{ old('person_name') }}"
                        placeholder="{{ $isArabic ? 'أدخل الاسم هنا' : 'Enter the name here' }}"
                        disabled
                    >

                    @error('person_name')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-bold">
                            {{ $isArabic ? 'المبلغ' : 'Amount' }}
                        </label>

                        <div class="input-group">
                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                class="form-control"
                                step="0.01"
                                min="0.01"
                                value="{{ old('amount') }}"
                                placeholder="0.00"
                                required
                            >
                            <span class="input-group-text">₪</span>
                        </div>

                        @error('amount')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="payment_method" class="form-label fw-bold">
                            {{ $isArabic ? 'طريقة الدفع' : 'Payment Method' }}
                        </label>

                        <select name="payment_method" id="payment_method" class="form-select" required>

                            <option value="">
                                {{ $isArabic ? 'اختر طريقة الدفع' : 'Select Payment Method' }}
                            </option>

                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                {{ $isArabic ? 'نقداً' : 'Cash' }}
                            </option>

                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                                {{ $isArabic ? 'بطاقة' : 'Card' }}
                            </option>

                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                {{ $isArabic ? 'تحويل بنكي' : 'Bank Transfer' }}
                            </option>

                            <option value="cliq" {{ old('payment_method') == 'cliq' ? 'selected' : '' }}>
                                {{ $isArabic ? 'كليك' : 'CliQ' }}
                            </option>

                        </select>

                        @error('payment_method')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="receipt_date" class="form-label fw-bold">
                            {{ $isArabic ? 'تاريخ السند' : 'Receipt Date' }}
                        </label>

                        <input
                            type="date"
                            name="receipt_date"
                            id="receipt_date"
                            class="form-control"
                            value="{{ old('receipt_date', date('Y-m-d')) }}"
                            required
                        >

                        @error('receipt_date')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-actions mt-4 pt-3">

                    <a href="{{ route('receipts.index') }}" class="btn btn-light">
                        {{ $isArabic ? 'إلغاء' : 'Cancel' }}
                    </a>

                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save"></i>
                        {{ $isArabic ? 'حفظ السند' : 'Save Receipt' }}
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<style>
    .receipt-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e8eaf0;
        box-shadow: 0 5px 25px rgba(20, 35, 60, .06);
        overflow: hidden;
    }

    .receipt-card-header {
        background: #172b46;
        color: #fff;
        padding: 22px 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .receipt-card-header h5 {
        font-weight: 700;
    }

    .receipt-card-header small {
        color: #c6ced9;
    }

    .receipt-card-header > i {
        color: #d6b36a;
        font-size: 27px;
    }

    .form-label {
        color: #26364a;
        margin-bottom: 9px;
    }

    .form-control,
    .form-select,
    .input-group-text {
        min-height: 47px;
        border-radius: 9px;
        border-color: #dfe4eb;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #c6a35d;
        box-shadow: 0 0 0 3px rgba(198, 163, 93, .12);
    }

    .owner-options {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .owner-option {
        flex: 1;
        min-width: 210px;
        padding: 15px;
        border: 1px solid #e1e5eb;
        border-radius: 11px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: .2s;
        margin: 0;
    }

    .owner-option input {
        accent-color: #c6a35d;
    }

    .owner-option span {
        font-weight: 600;
        color: #26364a;
    }

    .owner-option span i {
        color: #c6a35d;
        margin-inline-end: 5px;
    }

    .owner-option.active {
        border-color: #c6a35d;
        background: #fbf8f1;
    }

    .search-wrapper {
        position: relative;
    }

    .patient-search {
        padding-inline-start: 43px;
        padding-inline-end: 42px;
    }

    .search-icon {
        position: absolute;
        inset-inline-start: 15px;
        top: 16px;
        color: #929baa;
        z-index: 2;
    }

    .clear-search {
        position: absolute;
        inset-inline-end: 12px;
        top: 10px;
        border: 0;
        background: transparent;
        color: #8993a2;
        padding: 5px;
        cursor: pointer;
    }

    .patient-results {
        border: 1px solid #e2e6ec;
        border-radius: 10px;
        margin-top: 7px;
        max-height: 240px;
        overflow-y: auto;
        background: #fff;
        box-shadow: 0 7px 20px rgba(20, 35, 60, .07);
    }

    .patient-result-item {
        padding: 12px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        border-bottom: 1px solid #f0f1f4;
        transition: .15s;
    }

    .patient-result-item:last-child {
        border-bottom: 0;
    }

    .patient-result-item:hover {
        background: #fbf8f1;
    }

    .patient-result-name {
        font-weight: 600;
        color: #26364a;
    }

    .patient-result-number {
        font-size: 12px;
        color: #a17d3c;
        direction: ltr;
    }

    .no-patients {
        padding: 18px;
        text-align: center;
        color: #8993a2;
    }

    .selected-patient {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f7f8fa;
        border: 1px solid #e2e6ec;
        border-radius: 10px;
        padding: 12px;
        margin-top: 12px;
    }

    .selected-patient-icon {
        width: 42px;
        height: 42px;
        background: #172b46;
        color: #d6b36a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .selected-patient-info {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .selected-patient-info strong {
        color: #26364a;
    }

    .selected-patient-info small {
        color: #8993a2;
        direction: ltr;
        text-align: start;
    }

    #removeSelectedPatient {
        border: 0;
        background: transparent;
        color: #dc5555;
        cursor: pointer;
        padding: 8px;
    }

    .field-hint {
        display: block;
        color: #929baa;
        margin-top: 8px;
        line-height: 1.8;
    }

    .form-actions {
        border-top: 1px solid #edf0f3;
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        flex-wrap: wrap;
    }

    .form-actions .btn {
        min-height: 44px;
        border-radius: 9px;
        padding: 10px 22px;
    }

    .btn-save {
        background: #172b46;
        color: #fff;
        border: 1px solid #172b46;
    }

    .btn-save:hover {
        background: #243d5e;
        color: #fff;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const patients = @json($patientSearchData);
    const isArabic = @json($isArabic);

    const messages = {
        patientNumber: isArabic ? 'رقم المريض' : 'Patient No.',
        noNumber: isArabic ? 'بدون رقم' : 'No number',
        noPatients: isArabic ? 'لا توجد نتائج' : 'No patients found',
        selectPatient: isArabic
            ? 'يرجى اختيار مريض من نتائج البحث'
            : 'Please select a patient from the search results'
    };

    const registeredOption = document.getElementById('registeredOption');
    const manualOption = document.getElementById('manualOption');

    const registeredSection = document.getElementById('registeredPatientSection');
    const manualSection = document.getElementById('manualPatientSection');

    const patientSearch = document.getElementById('patientSearch');
    const patientResults = document.getElementById('patientResults');
    const patientId = document.getElementById('patient_id');
    const personName = document.getElementById('person_name');

    const selectedPatient = document.getElementById('selectedPatient');
    const selectedPatientName = document.getElementById('selectedPatientName');
    const selectedPatientNumber = document.getElementById('selectedPatientNumber');

    const clearPatient = document.getElementById('clearPatient');
    const removeSelectedPatient = document.getElementById('removeSelectedPatient');

    function normalize(value) {
        return String(value || '')
            .toLowerCase()
            .trim()
            .replace(/\s+/g, ' ');
    }

    function showSelectedPatient(patient) {
        patientId.value = patient.id;
        selectedPatientName.textContent = patient.name;

        selectedPatientNumber.textContent =
            messages.patientNumber + ': ' + (patient.number || '-');

        selectedPatient.style.display = 'flex';
        patientResults.style.display = 'none';
        patientSearch.value = patient.name;
        clearPatient.style.display = 'block';
    }

    function clearSelection() {
        patientId.value = '';
        patientSearch.value = '';
        selectedPatient.style.display = 'none';
        patientResults.style.display = 'none';
        clearPatient.style.display = 'none';
    }

    function renderResults(results) {
        patientResults.innerHTML = '';

        if (results.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'no-patients';
            empty.textContent = messages.noPatients;
            patientResults.appendChild(empty);
            patientResults.style.display = 'block';
            return;
        }

        results.forEach(function (patient) {
            const item = document.createElement('div');
            item.className = 'patient-result-item';

            const name = document.createElement('span');
            name.className = 'patient-result-name';
            name.textContent = patient.name;

            const number = document.createElement('span');
            number.className = 'patient-result-number';
            number.textContent = patient.number || messages.noNumber;

            item.appendChild(name);
            item.appendChild(number);

            item.addEventListener('click', function () {
                showSelectedPatient(patient);
            });

            patientResults.appendChild(item);
        });

        patientResults.style.display = 'block';
    }

    patientSearch.addEventListener('input', function () {
        const search = normalize(this.value);

        patientId.value = '';
        selectedPatient.style.display = 'none';
        clearPatient.style.display = search ? 'block' : 'none';

        if (!search) {
            patientResults.style.display = 'none';
            return;
        }

        const results = patients.filter(function (patient) {
            return normalize(patient.name).includes(search) ||
                   normalize(patient.number).includes(search);
        });

        renderResults(results);
    });

    clearPatient.addEventListener('click', clearSelection);
    removeSelectedPatient.addEventListener('click', clearSelection);

    function toggleNameType() {
        const isRegistered = registeredOption.checked;

        registeredSection.style.display = isRegistered ? 'block' : 'none';
        manualSection.style.display = isRegistered ? 'none' : 'block';

        patientId.disabled = !isRegistered;
        personName.disabled = isRegistered;
        personName.required = !isRegistered;

        document.getElementById('registeredLabel')
            .classList.toggle('active', isRegistered);

        document.getElementById('manualLabel')
            .classList.toggle('active', !isRegistered);

        if (!isRegistered) {
            clearSelection();
        }
    }

    registeredOption.addEventListener('change', toggleNameType);
    manualOption.addEventListener('change', toggleNameType);

    const oldPatientId = patientId.value;

    if (oldPatientId) {
        const oldPatient = patients.find(function (patient) {
            return String(patient.id) === String(oldPatientId);
        });

        if (oldPatient) {
            showSelectedPatient(oldPatient);
        }
    }

    toggleNameType();

    if (oldPatientId && registeredOption.checked) {
        patientId.disabled = false;
    }

    document.getElementById('receiptForm').addEventListener('submit', function (event) {
        if (registeredOption.checked && !patientId.value) {
            event.preventDefault();
            patientSearch.focus();

            patientResults.innerHTML = '';

            const message = document.createElement('div');
            message.className = 'no-patients';
            message.textContent = messages.selectPatient;

            patientResults.appendChild(message);
            patientResults.style.display = 'block';
        }
    });

});
</script>

@endsection
