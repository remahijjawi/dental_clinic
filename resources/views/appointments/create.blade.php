@extends('layouts.app')

@section('title', 'New Appointment | Dental Elite')

@section('content')

    @php
        $treatments = [
            'consultation' => 'Dental Consultation',
            'cleaning' => 'Dental Cleaning',
            'filling' => 'Dental Filling',
            'extraction' => 'Tooth Extraction',
            'root_canal' => 'Root Canal Treatment',
            'whitening' => 'Teeth Whitening',
            'orthodontics' => 'Orthodontic Consultation',
            'emergency' => 'Emergency Treatment',
            'other' => 'Other Treatment',
        ];

        $currentDoctor = auth()->user()->doctor;
        $defaultDuration = old('duration', $clinic->appointment_duration ?? 30);
        $selectedPatient = $patients->firstWhere('id', old('patient_id'));
    @endphp

    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="mb-4">
            <a href="{{ route('appointments.index') }}" class="text-decoration-none text-muted">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Appointments
            </a>

            <h2 class="fw-bold mt-3 mb-1">Schedule Appointment</h2>

            <p class="text-muted mb-0">
                Select the patient, doctor and available appointment time.
            </p>
        </div>

        {{-- Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
            @csrf

            {{-- Required by the existing AppointmentController --}}
            <input type="hidden" name="patient_type" value="existing">
            <input type="hidden" name="status" value="scheduled">

            <div class="row g-4">

                {{-- Main Form --}}
                <div class="col-lg-8">


                    {{-- Patient Selection --}}
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-user me-2 gold-icon"></i>
                                Patient Information
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            <label class="form-label fw-semibold">
                                Search & Select Patient <span class="text-danger">*</span>
                            </label>

                            <div class="patient-picker position-relative">

                                <input type="text" id="patientSearch" class="form-control form-control-lg"
                                    placeholder="Search by patient name or phone..." autocomplete="off"
                                    value="{{ $selectedPatient ? $selectedPatient->full_name : '' }}">

                                <input type="hidden" name="patient_id" id="patientSelect" value="{{ old('patient_id') }}">

                                <div id="patientOptions" class="patient-options d-none">

                                    @foreach ($patients as $patient)
                                        <button type="button" class="patient-option" data-id="{{ $patient->id }}"
                                            data-name="{{ $patient->full_name }}" data-phone="{{ $patient->phone }}">
                                            <strong>{{ $patient->full_name }}</strong>

                                            @if ($patient->phone)
                                                <small>{{ $patient->phone }}</small>
                                            @endif
                                        </button>
                                    @endforeach

                                    <div id="noPatientsFound" class="text-muted text-center p-3 d-none">
                                        No matching patients found.
                                    </div>

                                </div>

                            </div>

                            @if ($patients->isEmpty())
                                <div class="alert alert-warning mt-3 mb-0">
                                    No active patients found. Please register a patient before booking.
                                </div>
                            @else
                                <small class="text-muted d-block mt-2">
                                    Start typing the patient's name or phone number.
                                </small>
                            @endif

                            @error('patient_id')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror

                        </div>
                    </div>



                    {{-- Appointment Details --}}
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-calendar-check me-2 gold-icon"></i>
                                Appointment Details
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            {{-- Date --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Appointment Date <span class="text-danger">*</span>
                                </label>

                                <input type="date" name="appointment_date" id="appointmentDate"
                                    class="form-control form-control-lg"
                                    value="{{ old('appointment_date', request('date')) }}"
                                    min="{{ now()->toDateString() }}" required>

                                @error('appointment_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>


                            {{-- Doctor --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Select Doctor <span class="text-danger">*</span>
                                </label>

                                @if (auth()->user()->role === 'doctor')

                                    @if ($currentDoctor)
                                        <input type="hidden" name="doctor_id" id="doctorSelect"
                                            value="{{ $currentDoctor->id }}">

                                        <div class="doctor-selected">
                                            <i class="fas fa-user-md me-2"></i>
                                            {{ $currentDoctor->full_name }}
                                        </div>
                                    @else
                                        <div class="alert alert-warning">
                                            Your account is not linked to a doctor profile.
                                            Please contact your clinic owner.
                                        </div>
                                    @endif
                                @else
                                    <select name="doctor_id" id="doctorSelect" class="form-select form-select-lg" required>
                                        <option value="">Choose a doctor</option>

                                        @foreach ($doctors as $doctor)
                                            <option value="{{ $doctor->id }}"
                                                {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                                {{ $doctor->full_name }}
                                                @if ($doctor->specialty)
                                                    — {{ $doctor->specialty }}
                                                @endif
                                            </option>
                                        @endforeach

                                    </select>

                                @endif

                                @error('doctor_id')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror

                            </div>


                            {{-- Duration --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Appointment Duration
                                </label>

                                <select name="duration" id="appointmentDuration" class="form-select form-select-lg">
                                    <option value="15" {{ (string) $defaultDuration === '15' ? 'selected' : '' }}>
                                        15 Minutes
                                    </option>

                                    <option value="30" {{ (string) $defaultDuration === '30' ? 'selected' : '' }}>
                                        30 Minutes
                                    </option>

                                    <option value="45" {{ (string) $defaultDuration === '45' ? 'selected' : '' }}>
                                        45 Minutes
                                    </option>

                                    <option value="60" {{ (string) $defaultDuration === '60' ? 'selected' : '' }}>
                                        60 Minutes
                                    </option>
                                </select>

                                <small class="text-muted">
                                    Default duration comes from clinic settings.
                                </small>

                            </div>


                            {{-- Available Time Slots --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Available Appointment Times
                                    <span class="text-danger">*</span>
                                </label>

                                <div id="slotMessage" class="slot-message mb-3">
                                    <i class="far fa-calendar-alt me-2"></i>
                                    Choose a date and doctor to see available times.
                                </div>

                                <div id="slotsLoading" class="text-center py-3 d-none">
                                    <div class="spinner-border spinner-border-sm text-warning"></div>
                                    <span class="ms-2 text-muted">
                                        Checking available times...
                                    </span>
                                </div>

                                <div id="timeSlots" class="time-slots"></div>

                                <input type="hidden" name="appointment_time" id="appointmentTime"
                                    value="{{ old('appointment_time') }}">

                                @error('appointment_time')
                                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                                @enderror

                            </div>


                            {{-- Treatment --}}
                            <div class="mb-2">

                                <label class="form-label fw-semibold">
                                    Treatment Type
                                </label>

                                <select name="treatment_type" class="form-select form-select-lg">
                                    <option value="">Choose treatment type</option>

                                    @foreach ($treatments as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('treatment_type') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('treatment_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>
                    </div>


                    {{-- Booking Notice --}}
                    <div class="booking-notice mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        Only available appointment times are displayed.
                        The system checks the doctor's schedule and clinic working hours.
                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2 mb-4">

                        <a href="{{ route('appointments.index') }}" class="btn btn-light border px-4">
                            Cancel
                        </a>

                        <button type="submit" id="confirmBooking" class="btn btn-primary px-4" disabled>
                            <i class="fas fa-check me-1"></i>
                            Confirm Booking
                        </button>

                    </div>

                </div>


                {{-- Booking Summary --}}
                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm booking-summary">

                        <div class="card-body p-4">

                            <div class="text-center mb-4">
                                <div class="summary-icon mx-auto mb-3">
                                    <i class="fas fa-calendar-check fa-2x"></i>
                                </div>

                                <h5 class="fw-bold mb-1">Booking Summary</h5>

                                <p class="text-muted small mb-0">
                                    Appointment information
                                </p>
                            </div>

                            <hr>

                            <div class="summary-item">
                                <small>Patient</small>
                                <strong id="summaryPatient">Not selected</strong>
                            </div>

                            <div class="summary-item">
                                <small>Doctor</small>
                                <strong id="summaryDoctor">Not selected</strong>
                            </div>

                            <div class="summary-item">
                                <small>Date</small>
                                <strong id="summaryDate">Not selected</strong>
                            </div>

                            <div class="summary-item">
                                <small>Time</small>
                                <strong id="summaryTime">Not selected</strong>
                            </div>

                            <div class="summary-item">
                                <small>Duration</small>
                                <strong id="summaryDuration">
                                    {{ $defaultDuration }} Minutes
                                </strong>
                            </div>

                            <div class="summary-item">
                                <small>Treatment</small>
                                <strong id="summaryTreatment">Not selected</strong>
                            </div>

                            <hr>

                            <div class="text-center">
                                <span class="badge bg-light text-dark px-3 py-2">
                                    <i class="fas fa-clock me-1"></i>
                                    Scheduled Appointment
                                </span>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>

@endsection


@push('styles')
    <style>
        .gold-icon {
            color: #B99A62;
        }

        .card {
            border-radius: 13px;
            overflow: hidden;
        }

        .card-header {
            border-bottom: 1px solid #f0eee9;
        }

        .doctor-selected {
            background: #f8f6f0;
            border: 1px solid #e8dfce;
            padding: 14px 16px;
            border-radius: 9px;
            color: #263447;
            font-weight: 600;
        }

        .slot-message {
            padding: 13px 15px;
            background: #f8f6f0;
            border: 1px solid #eee7d9;
            border-radius: 9px;
            color: #697386;
            font-size: 13px;
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .time-slot {
            border: 1px solid #e4e5e8;
            background: #fff;
            color: #263447;
            border-radius: 9px;
            padding: 12px 5px;
            font-weight: 600;
            font-size: 13px;
            transition: all .2s ease;
        }

        .time-slot:hover {
            border-color: #B99A62;
            background: #fbf8f1;
        }

        .time-slot.selected {
            background: #263447;
            border-color: #263447;
            color: #fff;
        }

        .booking-notice {
            background: #f8f6f0;
            border-left: 4px solid #B99A62;
            padding: 15px;
            border-radius: 8px;
            color: #596273;
            font-size: 13px;
        }

        .summary-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #f8f1e4;
            color: #B99A62;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .summary-item small {
            color: #9298a3;
        }

        .summary-item strong {
            color: #263447;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        @media(max-width: 576px) {
            .time-slots {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .patient-options {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #e5e0d6;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(20, 36, 61, .12);
            max-height: 250px;
            overflow-y: auto;
            z-index: 1000;
        }

        .patient-option {
            display: flex;
            flex-direction: column;
            width: 100%;
            text-align: start;
            padding: 12px 15px;
            background: #fff;
            border: none;
            border-bottom: 1px solid #f0eee9;
            color: #263447;
        }

        .patient-option:hover {
            background: #f8f6f0;
        }

        .patient-option small {
            color: #8993a2;
            margin-top: 3px;
        }

        .patient-option:last-child {
            border-bottom: none;
        }
    </style>
@endpush


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const dateInput = document.getElementById('appointmentDate');
            const doctorSelect = document.getElementById('doctorSelect');
            const durationSelect = document.getElementById('appointmentDuration');

            const timeInput = document.getElementById('appointmentTime');
            const timeSlots = document.getElementById('timeSlots');

            const slotMessage = document.getElementById('slotMessage');
            const slotsLoading = document.getElementById('slotsLoading');

            const confirmButton = document.getElementById('confirmBooking');

            const patientSelect = document.getElementById('patientSelect');
            const patientSearch = document.getElementById('patientSearch');
            const patientOptions = document.getElementById('patientOptions');
            const patientItems = document.querySelectorAll('.patient-option');
            const noPatientsFound = document.getElementById('noPatientsFound');
            const treatmentSelect = document.querySelector('[name="treatment_type"]');

            let requestNumber = 0;

            function updateSummary() {

                const doctorOption = doctorSelect.selectedOptions[0];
                const treatmentOption = treatmentSelect.selectedOptions[0];

                document.getElementById('summaryPatient').textContent =
                    patientSelect.value ? patientSearch.value.trim() : 'Not selected';
                document.getElementById('summaryDoctor').textContent =
                    doctorOption?.value ? doctorOption.textContent.trim() : 'Not selected';

                document.getElementById('summaryDate').textContent =
                    dateInput.value || 'Not selected';

                const selectedSlot = timeSlots.querySelector('.time-slot.selected');

                document.getElementById('summaryTime').textContent =
                    selectedSlot ? selectedSlot.textContent.trim() : 'Not selected';

                document.getElementById('summaryDuration').textContent =
                    durationSelect.value + ' Minutes';

                document.getElementById('summaryTreatment').textContent =
                    treatmentOption?.value ? treatmentOption.textContent.trim() : 'Not selected';
            }


            function clearSlots(message) {

                timeSlots.innerHTML = '';
                timeInput.value = '';
                confirmButton.disabled = true;

                slotMessage.innerHTML =
                    '<i class="far fa-calendar-alt me-2"></i>' + message;

                updateSummary();
            }


            async function loadAvailableSlots() {

                const date = dateInput.value;
                const doctorId = doctorSelect.value;
                const duration = durationSelect.value;

                requestNumber++;
                const currentRequest = requestNumber;

                if (!date || !doctorId) {
                    clearSlots('Choose a date and doctor to see available times.');
                    return;
                }

                clearSlots('Checking available times...');

                slotsLoading.classList.remove('d-none');
                slotMessage.classList.add('d-none');

                try {

                    const url = new URL(
                        @json(route('appointments.available-slots')),
                        window.location.origin
                    );

                    url.searchParams.set('appointment_date', date);
                    url.searchParams.set('doctor_id', doctorId);
                    url.searchParams.set('duration', duration);

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (currentRequest !== requestNumber) {
                        return;
                    }

                    if (!response.ok) {
                        throw new Error(data.message || 'Unable to load available times.');
                    }

                    slotsLoading.classList.add('d-none');
                    slotMessage.classList.remove('d-none');

                    if (!data.slots || data.slots.length === 0) {
                        clearSlots(data.message || 'No available appointments for this date.');
                        return;
                    }

                    slotMessage.innerHTML =
                        '<i class="fas fa-check-circle me-2 text-success"></i>' +
                        data.slots.length + ' available time slots found.';

                    data.slots.forEach(function(slot) {

                        const button = document.createElement('button');

                        button.type = 'button';
                        button.className = 'time-slot';
                        button.textContent = slot.label;
                        button.dataset.value = slot.value;

                        button.addEventListener('click', function() {

                            timeSlots.querySelectorAll('.time-slot').forEach(function(item) {
                                item.classList.remove('selected');
                            });

                            button.classList.add('selected');

                            timeInput.value = slot.value;
                            confirmButton.disabled = false;

                            updateSummary();
                        });

                        timeSlots.appendChild(button);
                    });

                    // Restore previously selected time after validation errors if still available.
                    const oldTime = @json(old('appointment_time'));

                    if (oldTime) {
                        const oldButton = Array.from(
                            timeSlots.querySelectorAll('.time-slot')
                        ).find(button => button.dataset.value === oldTime);

                        if (oldButton) {
                            oldButton.click();
                        }
                    }

                } catch (error) {

                    if (currentRequest !== requestNumber) {
                        return;
                    }

                    slotsLoading.classList.add('d-none');
                    slotMessage.classList.remove('d-none');

                    clearSlots(error.message || 'Could not load available times.');

                }
            }


            dateInput.addEventListener('change', function() {
                loadAvailableSlots();
                updateSummary();
            });

            doctorSelect.addEventListener('change', function() {
                loadAvailableSlots();
                updateSummary();
            });

            durationSelect.addEventListener('change', function() {
                loadAvailableSlots();
                updateSummary();
            });

            patientSearch.addEventListener('focus', function() {
                patientOptions.classList.remove('d-none');
            });

            patientSearch.addEventListener('input', function() {

                const query = this.value.trim().toLowerCase();

                patientSelect.value = '';

                let visibleCount = 0;

                patientItems.forEach(function(item) {

                    const name = item.dataset.name.toLowerCase();
                    const phone = (item.dataset.phone || '').toLowerCase();

                    const matches = name.includes(query) || phone.includes(query);

                    item.classList.toggle('d-none', !matches);

                    if (matches) visibleCount++;
                });

                noPatientsFound.classList.toggle('d-none', visibleCount > 0);

                patientOptions.classList.remove('d-none');

                updateSummary();
            });

            patientItems.forEach(function(item) {

                item.addEventListener('click', function() {

                    patientSelect.value = this.dataset.id;
                    patientSearch.value = this.dataset.name;

                    patientOptions.classList.add('d-none');

                    updateSummary();
                });
            });

            document.addEventListener('click', function(event) {

                if (!event.target.closest('.patient-picker')) {
                    patientOptions.classList.add('d-none');
                }
            });
            treatmentSelect.addEventListener('change', updateSummary);


            document.getElementById('appointmentForm').addEventListener('submit', function(event) {

                if (!patientSelect.value || !doctorSelect.value ||
                    !dateInput.value || !timeInput.value) {

                    event.preventDefault();

                    alert('Please select a patient, doctor, date and available time.');

                    return;
                }

                confirmButton.disabled = true;
                confirmButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span> Saving...';
            });


            updateSummary();

            if (dateInput.value && doctorSelect.value) {
                loadAvailableSlots();
            }

        });
    </script>
@endpush
