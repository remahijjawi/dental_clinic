
@extends('layouts.app')

@section('title', 'Edit Appointment | Dental Elite')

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

    $appointmentDate = \Carbon\Carbon::parse(
        $appointment->appointment_date
    )->format('Y-m-d');

    $appointmentTime = \Carbon\Carbon::parse(
        $appointment->appointment_time
    )->format('H:i');

    $appointmentDuration = old(
        'duration',
        $appointment->duration ?? 30
    );

    $currentTreatment = old(
        'treatment_type',
        $appointment->treatment_type
    );
@endphp

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('appointments.index') }}"
           class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-1"></i>
            Back to Appointments
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Appointment</h2>

        <p class="text-muted mb-0">
            Update appointment details and availability.
        </p>
    </div>


    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form
        action="{{ route('appointments.update', $appointment) }}"
        method="POST"
        id="editAppointmentForm"
    >
        @csrf
        @method('PUT')

        <input type="hidden" name="patient_type" value="existing">


        <div class="row g-4">

            {{-- Main Form --}}
            <div class="col-lg-8">

                {{-- Patient --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-user me-2 gold-icon"></i>
                            Patient Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <label class="form-label fw-semibold">
                            Select Patient <span class="text-danger">*</span>
                        </label>

                        <select
                            name="patient_id"
                            id="patientSelect"
                            class="form-select form-select-lg"
                            required
                        >
                            <option value="">Choose a patient</option>

                            @foreach($patients as $patient)
                                <option
                                    value="{{ $patient->id }}"
                                    {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}
                                >
                                    {{ $patient->full_name }}
                                    — {{ $patient->patient_number }}
                                </option>
                            @endforeach

                        </select>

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

                            <input
                                type="date"
                                name="appointment_date"
                                id="appointmentDate"
                                class="form-control form-control-lg"
                                value="{{ old('appointment_date', $appointmentDate) }}"
                                required
                            >

                            @error('appointment_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Doctor --}}
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Select Doctor <span class="text-danger">*</span>
                            </label>

                            @if(auth()->user()->role === 'doctor')

                                @if($currentDoctor)

                                    <input
                                        type="hidden"
                                        name="doctor_id"
                                        id="doctorSelect"
                                        value="{{ $currentDoctor->id }}"
                                    >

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

                                <select
                                    name="doctor_id"
                                    id="doctorSelect"
                                    class="form-select form-select-lg"
                                    required
                                >
                                    <option value="">Choose a doctor</option>

                                    @foreach($doctors as $doctor)
                                        <option
                                            value="{{ $doctor->id }}"
                                            {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}
                                        >
                                            {{ $doctor->full_name }}
                                            @if($doctor->specialty)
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

                            <select
                                name="duration"
                                id="appointmentDuration"
                                class="form-select form-select-lg"
                            >
                                @foreach([15, 30, 45, 60] as $minutes)
                                    <option
                                        value="{{ $minutes }}"
                                        {{ (string) $appointmentDuration === (string) $minutes ? 'selected' : '' }}
                                    >
                                        {{ $minutes }} Minutes
                                    </option>
                                @endforeach
                            </select>

                        </div>


                        {{-- Available Time Slots --}}
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Available Appointment Times
                                <span class="text-danger">*</span>
                            </label>

                            <div id="slotMessage" class="slot-message mb-3">
                                Checking appointment availability...
                            </div>

                            <div id="slotsLoading" class="text-center py-3 d-none">
                                <div class="spinner-border spinner-border-sm text-warning"></div>
                                <span class="ms-2 text-muted">
                                    Checking available times...
                                </span>
                            </div>

                            <div id="timeSlots" class="time-slots"></div>

                            <input
                                type="hidden"
                                name="appointment_time"
                                id="appointmentTime"
                                value="{{ old('appointment_time', $appointmentTime) }}"
                            >

                            @error('appointment_time')
                                <small class="text-danger d-block mt-2">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Treatment --}}
                        <div class="mb-2">

                            <label class="form-label fw-semibold">
                                Treatment Type
                            </label>

                            <select
                                name="treatment_type"
                                id="treatmentSelect"
                                class="form-select form-select-lg"
                            >
                                <option value="">Choose treatment type</option>

                                @if($currentTreatment && !array_key_exists($currentTreatment, $treatments))
                                    <option value="{{ $currentTreatment }}" selected>
                                        {{ $currentTreatment }}
                                    </option>
                                @endif

                                @foreach($treatments as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        {{ $currentTreatment == $value ? 'selected' : '' }}
                                    >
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


                {{-- Additional Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-clipboard-list me-2 gold-icon"></i>
                            Additional Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Appointment Status
                            </label>

                            <select name="status" id="appointmentStatus" class="form-select">
                                <option value="scheduled"
                                    {{ old('status', $appointment->status) == 'scheduled' ? 'selected' : '' }}>
                                    Scheduled
                                </option>

                                <option value="in_clinic"
                                    {{ old('status', $appointment->status) == 'in_clinic' ? 'selected' : '' }}>
                                    In Clinic
                                </option>

                                <option value="completed"
                                    {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="cancelled"
                                    {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div>

                            <label class="form-label fw-semibold">
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                rows="3"
                                class="form-control"
                                placeholder="Additional notes..."
                            >{{ old('notes', $appointment->notes) }}</textarea>

                            @error('notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>
                </div>


                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2 mb-4">

                    <a href="{{ route('appointments.index') }}"
                       class="btn btn-light border px-4">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        id="updateButton"
                        class="btn btn-primary px-4"
                        disabled
                    >
                        <i class="fas fa-save me-1"></i>
                        Update Appointment
                    </button>

                </div>

            </div>


            {{-- Summary --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm booking-summary">

                    <div class="card-body p-4">

                        <div class="text-center mb-4">

                            <div class="summary-icon mx-auto mb-3">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>

                            <h5 class="fw-bold mb-1">Appointment Summary</h5>

                            <p class="text-muted small mb-0">
                                Current appointment information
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
                                {{ $appointmentDuration }} Minutes
                            </strong>
                        </div>

                        <div class="summary-item">
                            <small>Treatment</small>
                            <strong id="summaryTreatment">Not selected</strong>
                        </div>

                        <div class="summary-item">
                            <small>Status</small>
                            <strong id="summaryStatus">
                                {{ ucfirst($appointment->status) }}
                            </strong>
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

    .booking-summary {
        position: sticky;
        top: 20px;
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
</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const dateInput = document.getElementById('appointmentDate');
    const doctorSelect = document.getElementById('doctorSelect');
    const durationSelect = document.getElementById('appointmentDuration');

    const patientSelect = document.getElementById('patientSelect');
    const treatmentSelect = document.getElementById('treatmentSelect');
    const statusSelect = document.getElementById('appointmentStatus');

    const timeInput = document.getElementById('appointmentTime');
    const timeSlots = document.getElementById('timeSlots');

    const slotMessage = document.getElementById('slotMessage');
    const slotsLoading = document.getElementById('slotsLoading');

    const updateButton = document.getElementById('updateButton');

    const originalDate = @json($appointmentDate);
    const originalDoctor = @json((string) $appointment->doctor_id);
    const originalDuration = @json((string) ($appointment->duration ?? 30));
    const originalTime = @json($appointmentTime);

    let requestNumber = 0;


    function updateSummary() {

        const patientOption = patientSelect.selectedOptions[0];
        const doctorOption = doctorSelect.selectedOptions[0];
        const treatmentOption = treatmentSelect.selectedOptions[0];

        document.getElementById('summaryPatient').textContent =
            patientOption?.value ? patientOption.textContent.trim() : 'Not selected';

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

        document.getElementById('summaryStatus').textContent =
            statusSelect.selectedOptions[0]?.textContent.trim() || 'Not selected';
    }


    function clearSlots(message) {

        timeSlots.innerHTML = '';
        timeInput.value = '';
        updateButton.disabled = true;

        slotMessage.innerHTML =
            '<i class="far fa-calendar-alt me-2"></i>' + message;

        updateSummary();
    }


    function createSlotButton(slot) {

        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'time-slot';
        button.textContent = slot.label;
        button.dataset.value = slot.value;

        button.addEventListener('click', function () {

            timeSlots.querySelectorAll('.time-slot').forEach(function (item) {
                item.classList.remove('selected');
            });

            button.classList.add('selected');

            timeInput.value = slot.value;
            updateButton.disabled = false;

            updateSummary();
        });

        timeSlots.appendChild(button);

        return button;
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

            let slots = data.slots || [];

            /*
             * Keep the current appointment time selectable when
             * the date, doctor and duration have not changed.
             * The controller still validates conflicts when saving.
             */
            const isOriginalSlot =
                date === originalDate &&
                String(doctorId) === originalDoctor &&
                String(duration) === originalDuration;

            if (
                isOriginalSlot &&
                !slots.some(slot => slot.value === originalTime)
            ) {
                slots.push({
                    value: originalTime,
                    label: new Date(
                        '2000-01-01T' + originalTime + ':00'
                    ).toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    })
                });
            }

            if (slots.length === 0) {
                clearSlots(data.message || 'No available appointment times.');
                return;
            }

            slotMessage.innerHTML =
                '<i class="fas fa-check-circle me-2 text-success"></i>' +
                slots.length + ' available time slots found.';

            slots.forEach(function (slot) {
                createSlotButton(slot);
            });

            const selectedTime = timeInput.value || originalTime;

            const selectedButton = Array.from(
                timeSlots.querySelectorAll('.time-slot')
            ).find(button => button.dataset.value === selectedTime);

            if (selectedButton) {
                selectedButton.click();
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


    dateInput.addEventListener('change', loadAvailableSlots);
    doctorSelect.addEventListener('change', loadAvailableSlots);
    durationSelect.addEventListener('change', loadAvailableSlots);

    patientSelect.addEventListener('change', updateSummary);
    treatmentSelect.addEventListener('change', updateSummary);
    statusSelect.addEventListener('change', updateSummary);


    document.getElementById('editAppointmentForm').addEventListener('submit', function (event) {

        if (
            !patientSelect.value ||
            !doctorSelect.value ||
            !dateInput.value ||
            !timeInput.value
        ) {
            event.preventDefault();

            alert('Please select a patient, doctor, date and available time.');

            return;
        }

        updateButton.disabled = true;
        updateButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
    });


    updateSummary();
    loadAvailableSlots();

});
</script>
@endpush
