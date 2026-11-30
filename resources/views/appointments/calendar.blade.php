@extends('layouts.app')

@section('title', 'Appointment Calendar | Dental Elite')

@section('content')

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Appointment Calendar</h2>
                <p class="text-muted mb-0">Manage bookings directly from your calendar.</p>
            </div>

            <button type="button" class="btn gold-button" id="newAppointmentButton">
                <i class="fas fa-plus me-1"></i> New Appointment
            </button>
        </div>

        {{-- Calendar --}}
        <div class="card border-0 shadow-sm calendar-card">

            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">

                    <a href="{{ route('appointments.calendar', [
                        'month' => $previousMonth->month,
                        'year' => $previousMonth->year,
                    ]) }}"
                        class="btn btn-outline-secondary">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>

                    <h4 class="fw-bold mb-0 calendar-month">
                        {{ $startDate->format('F Y') }}
                    </h4>

                    <a href="{{ route('appointments.calendar', [
                        'month' => $nextMonth->month,
                        'year' => $nextMonth->year,
                    ]) }}"
                        class="btn btn-outline-secondary">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>

                </div>
            </div>

            <div class="card-body p-3">

                @php
                    $calendarDays = collect();

                    $calendarStart = $startDate->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::SUNDAY);

                    $calendarEnd = $startDate->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SATURDAY);

                    $currentDay = $calendarStart->copy();

                    while ($currentDay <= $calendarEnd) {
                        $calendarDays->push($currentDay->copy());
                        $currentDay->addDay();
                    }
                @endphp

                <div class="calendar-grid">

                    @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                        <div class="calendar-weekday">{{ $day }}</div>
                    @endforeach

                    @foreach ($calendarDays as $day)
                        @php
                            $dateKey = $day->format('Y-m-d');
                            $dayAppointments = $appointmentsByDate[$dateKey] ?? collect();
                        @endphp

                        <div class="calendar-day {{ $day->month != $startDate->month ? 'other-month' : '' }}"
                            data-date="{{ $dateKey }}">

                            <div class="calendar-day-header">
                                <span class="calendar-day-number">{{ $day->day }}</span>

                                @if ($dayAppointments->count())
                                    <span class="appointment-count">{{ $dayAppointments->count() }}</span>
                                @endif
                            </div>

                            <div class="calendar-day-appointments">
                                @foreach ($dayAppointments as $appointment)
                                    <button type="button"
                                        class="calendar-appointment appointment-item {{ $appointment->status === 'cancelled' ? 'cancelled-appointment' : '' }}"
                                        data-id="{{ $appointment->id }}"
                                        data-patient="{{ $appointment->patient->first_name ?? '' }} {{ $appointment->patient->last_name ?? '' }}"
                                        data-patient-id="{{ $appointment->patient_id }}"
                                        data-doctor-id="{{ $appointment->doctor_id }}"
                                        data-date="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}"
                                        data-time="{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}"
                                        data-duration="{{ $appointment->duration ?? 30 }}"
                                        data-status="{{ $appointment->status }}" data-notes="{{ $appointment->notes }}"
                                        data-treatment-type="{{ $appointment->treatment_type ?? '' }}"
                                        data-bs-toggle="tooltip" title="Click to edit appointment">

                                        <span class="appointment-time">
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                        </span>

                                        <span class="appointment-patient">
                                            {{ $appointment->patient->first_name ?? 'Patient' }}
                                            {{ $appointment->patient->last_name ?? '' }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" class="add-day-appointment" data-date="{{ $dateKey }}">
                                <i class="fas fa-plus"></i> Add
                            </button>

                        </div>
                    @endforeach

                </div>

            </div>
        </div>
    </div>

    {{-- Day Details Modal --}}
    <div class="modal fade" id="dayDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Appointments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="dayDetailsContent">
                    <p class="text-muted">Select a date to view appointments.</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    {{-- Appointment Modal --}}
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-panel">

                <div class="modal-header">
                    <h5 class="modal-title" id="appointmentModalTitle">New Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="appointmentForm" method="POST" action="{{ route('appointments.store') }}">

                    @csrf

                    <div class="modal-body modal-body-custom">

                        <input type="hidden" id="appointment_id" name="appointment_id">
                        <input type="hidden" id="treatment_type" name="treatment_type">

                        {{-- Patient Type --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Patient Type</label>

                            <div class="patient-type-options">
                                <label class="patient-type-card">
                                    <input type="radio" name="patient_type" value="existing" id="existingPatientRadio"
                                        checked>
                                    <span>
                                        <i class="fas fa-user-check"></i>
                                        Existing Patient
                                    </span>
                                </label>

                                <label class="patient-type-card">
                                    <input type="radio" name="patient_type" value="new" id="newPatientRadio">
                                    <span>
                                        <i class="fas fa-user-plus"></i>
                                        New Patient
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- Existing Patient --}}
                        <div id="existingPatientSection" class="mb-3">

                            <label for="patientSearch" class="form-label">
                                Search Patient
                            </label>

                            <div class="patient-picker position-relative">

                                <input type="text" class="form-control" id="patientSearch"
                                    placeholder="Search by patient name or phone number" autocomplete="off">

                                <input type="hidden" id="patient_id" name="patient_id">

                                <div id="patientOptions" class="patient-options d-none">

                                    @foreach ($patients as $patient)
                                        <button type="button" class="patient-option" data-id="{{ $patient->id }}"
                                            data-name="{{ $patient->first_name }} {{ $patient->last_name }}"
                                            data-phone="{{ $patient->phone }}">

                                            <strong>
                                                {{ $patient->first_name }} {{ $patient->last_name }}
                                            </strong>

                                            <small>{{ $patient->phone }}</small>

                                        </button>
                                    @endforeach

                                    <div id="noPatientsFound" class="p-3 text-muted d-none">
                                        No patients found.
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- New Patient --}}
                        <div id="newPatientSection" class="mb-3" style="display:none;">

                            <h6 class="fw-bold mb-3">New Patient Information</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control new-patient-field" id="first_name"
                                        name="first_name" placeholder="First name" disabled>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control new-patient-field" id="last_name"
                                        name="last_name" placeholder="Last name" disabled>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control new-patient-field" id="phone"
                                    name="phone" placeholder="Patient phone number" disabled>
                            </div>
                        </div>

                        <hr>

                        {{-- Appointment Information --}}
                        <h6 class="fw-bold mb-3">Appointment Information</h6>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">Appointment Date</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date"
                                    min="{{ now()->toDateString() }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="doctor_id" class="form-label">Doctor</label>

                                <select class="form-select" id="doctor_id" name="doctor_id" required>
                                    <option value="">Choose Doctor</option>

                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">
                                            {{ $doctor->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="appointment_time" class="form-label">Available Time</label>

                                <select class="form-select" id="appointment_time" name="appointment_time" required>
                                    <option value="">Select date and doctor first</option>
                                </select>

                                <small class="text-muted" id="slotsMessage">
                                    Available appointment times will appear here.
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Appointment Status</label>

                            <select class="form-select" id="status" name="status" required>
                                <option value="scheduled">Scheduled</option>
                                <option value="in_clinic">In Clinic</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes..."></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger d-none" id="cancelAppointmentButton">
                            <i class="fas fa-ban me-1"></i> Cancel Appointment
                        </button>

                        <button type="button" class="btn btn-danger d-none" id="deleteAppointmentButton">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn gold-button" id="saveAppointmentButton">
                            Save Appointment
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    <style>
        .calendar-card {
            border-radius: 14px;
            overflow: hidden;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .calendar-weekday {
            text-align: center;
            font-weight: 700;
            padding: 12px 5px;
            color: #777;
            background: #f8f8f8;
            border-radius: 8px;
        }

        .calendar-day {
            min-height: 145px;
            padding: 9px;
            border: 1px solid #e9e9e9;
            border-radius: 9px;
            background: #fff;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .calendar-day.other-month {
            background: #fafafa;
            opacity: .55;
        }

        .calendar-day-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .calendar-day-number {
            font-weight: 700;
        }

        .appointment-count {
            background: #d4af37;
            color: #fff;
            border-radius: 20px;
            padding: 2px 7px;
            font-size: 11px;
        }

        .calendar-day-appointments {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .calendar-appointment {
            width: 100%;
            text-align: left;
            border: 0;
            border-left: 3px solid #d4af37;
            background: #f8f4e8;
            border-radius: 5px;
            padding: 5px 7px;
            font-size: 12px;
            cursor: pointer;
        }

        .appointment-time {
            display: block;
            font-weight: 700;
            color: #8a6d1d;
        }

        .appointment-patient {
            display: block;
            color: #333;
            overflow-wrap: anywhere;
        }

        .add-day-appointment {
            margin-top: auto;
            border: 1px dashed #d4af37;
            background: transparent;
            color: #9b7b22;
            border-radius: 5px;
            padding: 4px;
            font-size: 12px;
        }

        .gold-button {
            background: #c5a044;
            border-color: #c5a044;
            color: #fff;
        }

        .gold-button:hover {
            background: #a98732;
            border-color: #a98732;
            color: #fff;
        }

        .modal-panel {
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-height: 0;
        }

        #appointmentForm {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .modal-body-custom {
            overflow-y: auto;
            overflow-x: hidden;
            flex: 1 1 auto;
            min-height: 0;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
        }

        .modal-footer {
            flex: 0 0 auto;
            background: #fff;
        }

        .patient-type-options {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .patient-type-card {
            flex: 1;
            min-width: 150px;
            cursor: pointer;
        }

        .patient-type-card input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .patient-type-card span {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            color: #555;
            transition: .2s;
        }

        .patient-type-card input:checked+span {
            border-color: #c5a044;
            background: #fbf7eb;
            color: #8a6d1d;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .calendar-grid {
                gap: 4px;
            }

            .calendar-day {
                min-height: 110px;
                padding: 5px;
            }

            .calendar-weekday {
                font-size: 11px;
                padding: 8px 2px;
            }

            .appointment-time,
            .appointment-patient {
                font-size: 10px;
            }

            .add-day-appointment {
                font-size: 10px;
            }
        }

        .patient-options {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #e5e0d6;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .10);
            max-height: 220px;
            overflow-y: auto;
            z-index: 1100;
        }

        .patient-option {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding: 11px 14px;
            text-align: left;
            background: white;
            border: 0;
            border-bottom: 1px solid #eee;
        }

        .patient-option:hover {
            background: #fbf7eb;
        }

        .patient-option small {
            color: #888;
            margin-top: 3px;
        }

        /* Cancelled appointments */
        .calendar-appointment.cancelled-appointment {
            background: #dc3545 !important;
            border-left: 4px solid #a71d2a !important;
            color: #fff !important;
        }

        .calendar-appointment.cancelled-appointment .appointment-time,
        .calendar-appointment.cancelled-appointment .appointment-patient {
            color: #fff !important;
        }

        .calendar-appointment.cancelled-appointment:hover {
            background: #bb2d3b !important;
        }
    </style>

    @php
        $dayAppointmentsData = $appointmentsByDate->map(function ($items) {
            return $items->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'patient' => trim(
                        ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? ''),
                    ),
                    'time' => \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A'),
                    'status' => $appointment->status,
                ];
            });
        });
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const appointmentModalElement = document.getElementById('appointmentModal');
            const appointmentModal = new bootstrap.Modal(appointmentModalElement);

            const dayDetailsModalElement = document.getElementById('dayDetailsModal');

            const appointmentForm = document.getElementById('appointmentForm');

            const newAppointmentButton = document.getElementById('newAppointmentButton');

            const patientSearch = document.getElementById('patientSearch');
            const patientSelect = document.getElementById('patient_id');

            const existingPatientRadio = document.getElementById('existingPatientRadio');
            const newPatientRadio = document.getElementById('newPatientRadio');

            const existingPatientSection = document.getElementById('existingPatientSection');
            const newPatientSection = document.getElementById('newPatientSection');

            const appointmentDate = document.getElementById('appointment_date');
            const doctorSelect = document.getElementById('doctor_id');
            const timeSelect = document.getElementById('appointment_time');

            const slotsMessage = document.getElementById('slotsMessage');

            const appointmentId = document.getElementById('appointment_id');
            const treatmentTypeInput = document.getElementById('treatment_type');

            const cancelAppointmentButton = document.getElementById('cancelAppointmentButton');
            const deleteAppointmentButton = document.getElementById('deleteAppointmentButton');
            const todayDate = @json(now()->toDateString());
            const saveAppointmentButton = document.getElementById('saveAppointmentButton');

            const statusSelect = document.getElementById('status');
            const inClinicOption = statusSelect.querySelector('option[value="in_clinic"]');

            let editingAppointment = false;
            let originalAppointment = null;

            const patientOptions = document.getElementById('patientOptions');
            const patientItems = document.querySelectorAll('.patient-option');
            const noPatientsFound = document.getElementById('noPatientsFound');

            function togglePatientType() {

                const isNewPatient = newPatientRadio.checked;

                existingPatientSection.style.display = isNewPatient ? 'none' : 'block';
                newPatientSection.style.display = isNewPatient ? 'block' : 'none';

                patientSelect.disabled = isNewPatient;
                patientSelect.required = !isNewPatient;

                document.querySelectorAll('.new-patient-field').forEach(function(field) {
                    field.disabled = !isNewPatient;
                    field.required = isNewPatient;
                });
            }

            existingPatientRadio.addEventListener('change', togglePatientType);
            newPatientRadio.addEventListener('change', togglePatientType);

            togglePatientType();

            patientSearch.addEventListener('focus', function() {
                patientOptions.classList.remove('d-none');
            });

            patientSearch.addEventListener('input', function() {

                const query = this.value.trim().toLowerCase();

                patientSelect.value = '';

                let count = 0;

                patientItems.forEach(function(item) {

                    const name = item.dataset.name.toLowerCase();
                    const phone = (item.dataset.phone || '').toLowerCase();

                    const matches = name.includes(query) || phone.includes(query);

                    item.classList.toggle('d-none', !matches);

                    if (matches) count++;
                });

                noPatientsFound.classList.toggle('d-none', count > 0);

                patientOptions.classList.remove('d-none');
            });

            patientItems.forEach(function(item) {

                item.addEventListener('click', function() {

                    patientSelect.value = this.dataset.id;
                    patientSearch.value = this.dataset.name;

                    patientOptions.classList.add('d-none');
                });
            });

            document.addEventListener('click', function(event) {

                if (!event.target.closest('.patient-picker')) {
                    patientOptions.classList.add('d-none');
                }
            });

            function resetForm() {

                appointmentForm.reset();

                appointmentForm.action = @json(route('appointments.store'));

                const oldMethodInput = appointmentForm.querySelector('input[name="_method"]');

                if (oldMethodInput) {
                    oldMethodInput.remove();
                }

                appointmentId.value = '';
                treatmentTypeInput.value = '';

                editingAppointment = false;
                originalAppointment = null;

                document.getElementById('appointmentModalTitle').textContent = 'New Appointment';

                saveAppointmentButton.textContent = 'Save Appointment';
                saveAppointmentButton.disabled = false;

                cancelAppointmentButton.classList.add('d-none');
                deleteAppointmentButton.classList.add('d-none');

                appointmentDate.min = todayDate;

                // in_clinic is allowed only when editing an existing appointment
                if (inClinicOption) {
                    inClinicOption.disabled = true;
                }

                existingPatientRadio.checked = true;
                newPatientRadio.checked = false;

                patientSearch.value = '';
                patientSelect.value = '';
                patientOptions.classList.add('d-none');

                patientItems.forEach(function(item) {
                    item.classList.remove('d-none');
                });

                noPatientsFound.classList.add('d-none');

                togglePatientType();
            }

            newAppointmentButton.addEventListener('click', function() {
                resetForm();
                appointmentModal.show();
            });

            document.querySelectorAll('.add-day-appointment').forEach(function(button) {

                button.addEventListener('click', function() {

                    resetForm();

                    appointmentDate.value = this.dataset.date;

                    appointmentModal.show();
                });
            });

            async function loadAvailableSlots(preserveTime = null) {

                const date = appointmentDate.value;
                const doctorId = doctorSelect.value;

                const duration = editingAppointment && originalAppointment ?
                    originalAppointment.duration :
                    null;

                if (!date || !doctorId) {

                    timeSelect.innerHTML = '<option value="">Select date and doctor first</option>';

                    slotsMessage.textContent = 'Choose a date and doctor to see available times.';

                    return;
                }

                timeSelect.innerHTML = '<option value="">Loading available times...</option>';

                slotsMessage.textContent = 'Checking available appointment times...';

                const url = new URL(
                    @json(route('appointments.available-slots')),
                    window.location.origin
                );

                url.searchParams.append('appointment_date', date);
                url.searchParams.append('doctor_id', doctorId);

                if (duration) {
                    url.searchParams.append('duration', duration);
                }

                try {

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Could not load available times.');
                    }

                    const data = await response.json();
                    const slots = data.slots || data;

                    timeSelect.innerHTML = '<option value="">Choose appointment time</option>';

                    if (Array.isArray(slots) && slots.length > 0) {

                        slots.forEach(function(slot) {

                            const time = typeof slot === 'string' ? slot : slot.value;

                            const label = typeof slot === 'string' ?
                                formatTime(slot) :
                                (slot.label || formatTime(time));

                            if (!time) return;

                            const option = document.createElement('option');

                            option.value = time;
                            option.textContent = label;

                            timeSelect.appendChild(option);
                        });

                        slotsMessage.textContent = 'Choose one of the available times.';

                    } else {

                        slotsMessage.textContent = data.message || 'No available times for this date.';
                    }

                    if (preserveTime) {

                        const exists = Array.from(timeSelect.options).some(function(option) {
                            return option.value === preserveTime;
                        });

                        if (!exists) {

                            const option = document.createElement('option');

                            option.value = preserveTime;
                            option.textContent = formatTime(preserveTime) + ' (Current appointment)';

                            timeSelect.appendChild(option);
                        }

                        timeSelect.value = preserveTime;
                    }

                } catch (error) {

                    console.error(error);

                    timeSelect.innerHTML = '<option value="">Unable to load available times</option>';

                    slotsMessage.textContent = 'Please try again.';
                }
            }

            function formatTime(time) {

                if (!time) return '';

                const parts = time.split(':');

                let hours = parseInt(parts[0], 10);
                const minutes = parts[1];

                const suffix = hours >= 12 ? 'PM' : 'AM';

                hours = hours % 12 || 12;

                return hours + ':' + minutes + ' ' + suffix;
            }

            appointmentDate.addEventListener('change', function() {

                const preserve = canPreserveOriginalTime() ?
                    originalAppointment.time :
                    null;

                loadAvailableSlots(preserve);
            });

            doctorSelect.addEventListener('change', function() {

                const preserve = canPreserveOriginalTime() ?
                    originalAppointment.time :
                    null;

                loadAvailableSlots(preserve);
            });

            function canPreserveOriginalTime() {

                if (!editingAppointment || !originalAppointment) {
                    return false;
                }

                return appointmentDate.value === originalAppointment.date &&
                    doctorSelect.value === String(originalAppointment.doctorId);
            }

            function openEditAppointment(button) {

                resetForm();

                editingAppointment = true;

                originalAppointment = {
                    date: button.dataset.date,
                    time: button.dataset.time,
                    doctorId: button.dataset.doctorId,
                    duration: button.dataset.duration || 30
                };

                appointmentId.value = button.dataset.id;

                appointmentForm.action =
                    @json(url('/appointments')) + '/' + encodeURIComponent(button.dataset.id);

                let methodInput = appointmentForm.querySelector('input[name="_method"]');

                if (!methodInput) {

                    methodInput = document.createElement('input');

                    methodInput.type = 'hidden';
                    methodInput.name = '_method';

                    appointmentForm.appendChild(methodInput);
                }

                methodInput.value = 'PUT';

                document.getElementById('appointmentModalTitle').textContent = 'Edit Appointment';

                saveAppointmentButton.textContent = 'Update Appointment';

                cancelAppointmentButton.classList.toggle('d-none', button.dataset.status === 'cancelled');
                deleteAppointmentButton.classList.remove('d-none');

                // Old appointments keep their original date when edited.
                appointmentDate.min = button.dataset.date < todayDate ? button.dataset.date : todayDate;

                if (inClinicOption) {
                    inClinicOption.disabled = false;
                }

                existingPatientRadio.checked = true;
                newPatientRadio.checked = false;

                togglePatientType();

                patientSelect.value = button.dataset.patientId;
                patientSearch.value = button.dataset.patient;

                appointmentDate.value = button.dataset.date;
                doctorSelect.value = button.dataset.doctorId;

                statusSelect.value = button.dataset.status || 'scheduled';

                document.getElementById('notes').value = button.dataset.notes || '';

                treatmentTypeInput.value = button.dataset.treatmentType || '';

                loadAvailableSlots(button.dataset.time);

                appointmentModal.show();
            }

            document.querySelectorAll('.appointment-item').forEach(function(button) {

                button.addEventListener('click', function() {
                    openEditAppointment(this);
                });
            });

            // Build and submit a hidden form (used by cancel and delete)
            function submitAppointmentAction(action, method, extraFields) {

                const actionForm = document.createElement('form');

                actionForm.method = 'POST';
                actionForm.action = action;

                const fields = Object.assign({
                    _token: appointmentForm.querySelector('input[name="_token"]').value,
                    _method: method
                }, extraFields || {});

                Object.keys(fields).forEach(function(name) {
                    const input = document.createElement('input');

                    input.type = 'hidden';
                    input.name = name;
                    input.value = fields[name];

                    actionForm.appendChild(input);
                });

                document.body.appendChild(actionForm);

                actionForm.submit();
            }

            // Cancel appointment (status only)
            cancelAppointmentButton.addEventListener('click', function() {

                if (!editingAppointment || !appointmentId.value) {
                    return;
                }

                if (!confirm('Are you sure you want to cancel this appointment?')) {
                    return;
                }

                submitAppointmentAction(
                    @json(url('/appointments')) + '/' + encodeURIComponent(appointmentId.value) + '/status',
                    'PATCH', {
                        status: 'cancelled'
                    }
                );
            });

            // Delete appointment permanently
            deleteAppointmentButton.addEventListener('click', function() {

                if (!editingAppointment || !appointmentId.value) {
                    return;
                }

                if (!confirm('Are you sure you want to permanently delete this appointment?')) {
                    return;
                }

                submitAppointmentAction(
                    @json(url('/appointments')) + '/' + encodeURIComponent(appointmentId.value),
                    'DELETE', {
                        redirect_to: 'calendar'
                    }
                );
            });

            appointmentForm.addEventListener('submit', function(event) {

                const isNewPatient = newPatientRadio.checked;

                if (isNewPatient) {

                    const firstName = document.getElementById('first_name').value.trim();
                    const lastName = document.getElementById('last_name').value.trim();
                    const phone = document.getElementById('phone').value.trim();

                    if (!firstName || !lastName || !phone) {

                        event.preventDefault();

                        alert('Please complete the new patient information.');

                        return;
                    }

                } else {

                    if (!patientSelect.value) {

                        event.preventDefault();

                        alert('Please select a patient.');

                        return;
                    }
                }

                if (!appointmentDate.value || !doctorSelect.value || !timeSelect.value) {

                    event.preventDefault();

                    alert('Please select the appointment date, doctor, and time.');

                    return;
                }

                saveAppointmentButton.disabled = true;

                saveAppointmentButton.textContent = 'Saving...';
            });

            appointmentModalElement.addEventListener('hidden.bs.modal', function() {

                saveAppointmentButton.disabled = false;
            });

            // Day details
            document.querySelectorAll('.calendar-day').forEach(function(day) {

                day.addEventListener('click', function(event) {

                    if (
                        event.target.closest('.appointment-item') ||
                        event.target.closest('.add-day-appointment')
                    ) {
                        return;
                    }

                    const date = this.dataset.date;

                    const dayAppointments = @json($dayAppointmentsData);

                    const content = document.getElementById('dayDetailsContent');

                    const items = dayAppointments[date] || [];

                    if (!items.length) {

                        content.innerHTML =
                            '<p class="text-muted">No appointments for this date.</p>';

                    } else {

                        content.innerHTML = '';

                        items.forEach(function(item) {

                            const row = document.createElement('div');

                            row.className = 'border rounded p-3 mb-2';

                            const patient = document.createElement('strong');

                            patient.textContent = item.patient;

                            const time = document.createElement('div');

                            time.textContent = item.time;

                            const status = document.createElement('small');

                            status.className = 'text-muted d-block mb-2';

                            status.textContent = item.status;

                            const editButton = document.createElement('button');

                            editButton.type = 'button';

                            editButton.className = 'btn btn-sm btn-outline-primary';

                            editButton.textContent = 'Edit Appointment';

                            editButton.addEventListener('click', function() {

                                const calendarButton = document.querySelector(
                                    '.appointment-item[data-id="' + item.id +
                                    '"]'
                                );

                                if (calendarButton) {

                                    const modalInstance =
                                        bootstrap.Modal.getInstance(
                                            dayDetailsModalElement);

                                    if (modalInstance) {
                                        modalInstance.hide();
                                    }

                                    openEditAppointment(calendarButton);
                                }
                            });

                            row.appendChild(patient);
                            row.appendChild(time);
                            row.appendChild(status);
                            row.appendChild(editButton);

                            content.appendChild(row);
                        });
                    }

                    document.querySelector('#dayDetailsModal .modal-title').textContent =
                        'Appointments - ' + date;

                    bootstrap.Modal.getOrCreateInstance(dayDetailsModalElement).show();
                });
            });

        });
    </script>

@endsection
