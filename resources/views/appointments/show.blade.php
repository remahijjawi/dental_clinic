
@extends('layouts.app')

@section('title', 'Appointment Details | Dental Elite')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <a href="{{ route('appointments.index') }}" class="text-decoration-none text-muted">
            ← {{ __('messages.back_to_appointments') }}
        </a>

        <h2 class="fw-bold mt-3 mb-1">Appointment Details</h2>

        <p class="text-muted mb-0">
            View complete appointment information.
        </p>
    </div>

    <a href="{{ route('appointments.edit', $appointment) }}"
       class="gold-btn text-decoration-none">
        <i class="bi bi-pencil-square me-1"></i>
        Edit Appointment
    </a>

</div>

{{-- Appointment Status --}}
<div class="content-card mb-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <small class="text-muted">Appointment Status</small>

            <div class="mt-2">

                @if($appointment->status === 'scheduled')

                    <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-2">
                        {{ __('messages.scheduled') }}
                    </span>

                @elseif($appointment->status === 'completed')

                    <span class="badge bg-success-subtle text-success fs-6 px-3 py-2">
                        {{ __('messages.completed') }}
                    </span>

                @else

                    <span class="badge bg-danger-subtle text-danger fs-6 px-3 py-2">
                        {{ __('messages.cancelled') }}
                    </span>

                @endif

            </div>
        </div>

        <div class="text-md-end">
            <small class="text-muted">Appointment Date</small>

            <h5 class="fw-bold mt-2 mb-0">
                {{ $appointment->appointment_date->format('d M Y') }}
            </h5>
        </div>

    </div>

</div>

<div class="row g-4">

    {{-- Patient Information --}}
    <div class="col-lg-6">

        <div class="content-card h-100">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person text-warning me-2"></i>
                Patient Information
            </h5>

            @if($appointment->patient)

                <div class="detail-item">
                    <small class="text-muted">Patient Name</small>
                    <h6 class="fw-semibold mt-1">
                        {{ $appointment->patient->full_name }}
                    </h6>
                </div>

                <div class="detail-item">
                    <small class="text-muted">Patient Number</small>
                    <h6 class="fw-semibold mt-1">
                        {{ $appointment->patient->patient_number ?? '—' }}
                    </h6>
                </div>

                <div class="detail-item">
                    <small class="text-muted">Phone Number</small>
                    <h6 class="fw-semibold mt-1">
                        {{ $appointment->patient->phone ?? '—' }}
                    </h6>
                </div>

            @else

                <p class="text-muted mb-0">
                    Patient information is unavailable.
                </p>

            @endif

        </div>

    </div>

    {{-- Doctor Information --}}
    <div class="col-lg-6">

        <div class="content-card h-100">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-person-badge text-warning me-2"></i>
                Doctor Information
            </h5>

            <div class="detail-item">
                <small class="text-muted">Doctor Name</small>

                <h6 class="fw-semibold mt-1">
                    {{ $appointment->doctor?->full_name ?? $appointment->doctor_name ?? '—' }}
                </h6>
            </div>

            <div class="detail-item">
                <small class="text-muted">Specialty</small>

                <h6 class="fw-semibold mt-1">
                    {{ $appointment->doctor?->specialty ?? '—' }}
                </h6>
            </div>

            <div class="detail-item">
                <small class="text-muted">Doctor Phone</small>

                <h6 class="fw-semibold mt-1">
                    {{ $appointment->doctor?->phone ?? '—' }}
                </h6>
            </div>

        </div>

    </div>

    {{-- Appointment Information --}}
    <div class="col-lg-6">

        <div class="content-card h-100">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-calendar-check text-warning me-2"></i>
                Appointment Information
            </h5>

            <div class="detail-item">
                <small class="text-muted">Date</small>
                <h6 class="fw-semibold mt-1">
                    {{ $appointment->appointment_date->format('d M Y') }}
                </h6>
            </div>

            <div class="detail-item">
                <small class="text-muted">Time</small>
                <h6 class="fw-semibold mt-1">
                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                </h6>
            </div>

            <div class="detail-item">
                <small class="text-muted">Duration</small>
                <h6 class="fw-semibold mt-1">
                    {{ $appointment->duration }} minutes
                </h6>
            </div>

            <div class="detail-item">
                <small class="text-muted">Treatment Type</small>
                <h6 class="fw-semibold mt-1">
                    {{ $appointment->treatment_type ?? '—' }}
                </h6>
            </div>

        </div>

    </div>

    {{-- Additional Information --}}
    <div class="col-lg-6">

        <div class="content-card h-100">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-card-text text-warning me-2"></i>
                Additional Information
            </h5>

            <div class="detail-item">
                <small class="text-muted">Notes</small>

                <p class="mt-2 mb-0">
                    {{ $appointment->notes ?: 'No additional notes.' }}
                </p>
            </div>

            <div class="detail-item">
                <small class="text-muted">Created At</small>

                <h6 class="fw-semibold mt-1">
                    {{ $appointment->created_at->format('d M Y - h:i A') }}
                </h6>
            </div>

        </div>

    </div>

</div>

{{-- Cancel Appointment --}}
@if($appointment->status === 'scheduled')

    <div class="content-card mt-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h6 class="fw-bold mb-1">Cancel Appointment</h6>

                <small class="text-muted">
                    This will change the appointment status to cancelled.
                </small>
            </div>

            <form
                action="{{ route('appointments.update-status', $appointment) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to cancel this appointment?');"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="cancelled">

                <button type="submit" class="btn btn-outline-danger px-4">
                    <i class="bi bi-x-circle me-1"></i>
                    Cancel Appointment
                </button>

            </form>

        </div>

    </div>

@endif

{{-- Delete Appointment --}}
<div class="content-card mt-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h6 class="fw-bold mb-1 text-danger">Delete Appointment</h6>

            <small class="text-muted">
                This will permanently remove the appointment. This cannot be undone.
            </small>
        </div>

        <form
            action="{{ route('appointments.destroy', $appointment) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to permanently delete this appointment?');"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger px-4">
                <i class="fas fa-trash me-1"></i>
                Delete Appointment
            </button>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    .detail-item {
        padding: 14px 0;
        border-bottom: 1px solid rgba(128, 128, 128, 0.15);
    }

    .detail-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-item h6 {
        margin-bottom: 0;
    }
</style>
@endpush
