
@extends('layouts.app')

@section('title', 'Clinic Settings')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Clinic Settings</h2>
        <p class="text-muted mb-0">
            Manage your clinic profile and appointment schedule.
        </p>
    </div>

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('clinic-settings.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Main Settings --}}
            <div class="col-lg-8">

                {{-- Clinic Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-hospital me-2" style="color:#B99A62;"></i>
                            Clinic Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label">
                                Clinic Name <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $clinic->name) }}"
                                placeholder="Enter clinic name"
                                required
                            >
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', $clinic->email) }}"
                                    placeholder="clinic@example.com"
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone', $clinic->phone) }}"
                                    placeholder="+962 7X XXX XXXX"
                                >
                            </div>

                        </div>

                        <div class="mt-3">
                            <label class="form-label">Clinic Address</label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                                placeholder="Enter clinic address..."
                            >{{ old('address', $clinic->address) }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Appointment Schedule Settings --}}
                @php
                    $selectedDays = old(
                        'working_days',
                        $clinic->working_days ?? [1, 2, 3, 4, 5]
                    );

                    $selectedDays = array_map('intval', $selectedDays);

                    $weekDays = [
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                        7 => 'Sunday',
                    ];
                @endphp

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <div class="d-flex align-items-center">
                            <div class="settings-icon me-3">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-0">
                                    Appointment Schedule Settings
                                </h5>
                                <small class="text-muted">
                                    Control your clinic working hours and booking intervals.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        {{-- Working Hours --}}
                        <h6 class="fw-bold mb-3">
                            <i class="far fa-clock me-2" style="color:#B99A62;"></i>
                            Working Hours
                        </h6>

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Opening Time <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="opening_time"
                                    class="form-control"
                                    value="{{ old('opening_time', $clinic->opening_time ? substr($clinic->opening_time, 0, 5) : '09:00') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Closing Time <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="closing_time"
                                    class="form-control"
                                    value="{{ old('closing_time', $clinic->closing_time ? substr($clinic->closing_time, 0, 5) : '17:00') }}"
                                    required
                                >
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Appointment Duration --}}
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-hourglass-half me-2" style="color:#B99A62;"></i>
                            Appointment Duration
                        </h6>

                        <div class="mb-4">
                            <label class="form-label">
                                Default Appointment Duration
                            </label>

                            <select
                                name="appointment_duration"
                                class="form-select"
                                required
                            >
                                <option value="15"
                                    {{ (string) old('appointment_duration', $clinic->appointment_duration ?? 30) === '15' ? 'selected' : '' }}>
                                    15 Minutes
                                </option>

                                <option value="30"
                                    {{ (string) old('appointment_duration', $clinic->appointment_duration ?? 30) === '30' ? 'selected' : '' }}>
                                    30 Minutes
                                </option>

                                <option value="45"
                                    {{ (string) old('appointment_duration', $clinic->appointment_duration ?? 30) === '45' ? 'selected' : '' }}>
                                    45 Minutes
                                </option>

                                <option value="60"
                                    {{ (string) old('appointment_duration', $clinic->appointment_duration ?? 30) === '60' ? 'selected' : '' }}>
                                    60 Minutes
                                </option>
                            </select>

                            <small class="text-muted">
                                This duration will be used as the default booking interval.
                            </small>
                        </div>

                        <hr class="my-4">

                        {{-- Working Days --}}
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-calendar-week me-2" style="color:#B99A62;"></i>
                            Working Days
                        </h6>

                        <p class="text-muted small">
                            Select the days when your clinic is open.
                        </p>

                        <div class="row g-2 mb-4">

                            @foreach($weekDays as $dayNumber => $dayName)

                                <div class="col-md-4 col-6">
                                    <label class="day-option w-100">

                                        <input
                                            type="checkbox"
                                            name="working_days[]"
                                            value="{{ $dayNumber }}"
                                            {{ in_array($dayNumber, $selectedDays) ? 'checked' : '' }}
                                        >

                                        <span>
                                            <i class="fas fa-check-circle me-1"></i>
                                            {{ $dayName }}
                                        </span>

                                    </label>
                                </div>

                            @endforeach

                        </div>

                        <hr class="my-4">

                        {{-- Break Time --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <i class="fas fa-mug-hot me-2" style="color:#B99A62;"></i>
                                    Clinic Break
                                </h6>

                                <small class="text-muted">
                                    Set a break during working hours if needed.
                                </small>
                            </div>

                            <span class="badge bg-light text-dark">
                                Optional
                            </span>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Break Starts</label>

                                <input
                                    type="time"
                                    name="break_start"
                                    class="form-control"
                                    value="{{ old('break_start', $clinic->break_start ? substr($clinic->break_start, 0, 5) : '') }}"
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Break Ends</label>

                                <input
                                    type="time"
                                    name="break_end"
                                    class="form-control"
                                    value="{{ old('break_end', $clinic->break_end ? substr($clinic->break_end, 0, 5) : '') }}"
                                >
                            </div>

                        </div>

                        <div class="alert alert-light border mt-4 mb-0">
                            <i class="fas fa-info-circle me-2" style="color:#B99A62;"></i>
                            <small>
                                Appointment availability will be calculated automatically
                                using these settings.
                            </small>
                        </div>

                    </div>
                </div>

                {{-- Clinic Logo --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-image me-2" style="color:#B99A62;"></i>
                            Clinic Logo
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label">Upload New Logo</label>

                            <input
                                type="file"
                                name="logo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="text-muted">
                                Supported formats: JPG, JPEG, PNG and WEBP.
                                Maximum size: 2 MB.
                            </small>
                        </div>

                        @if($clinic->logo)
                            <div class="mt-4">
                                <label class="form-label d-block">Current Logo</label>

                                <div class="border rounded p-3 d-inline-block bg-light">
                                    <img
                                        src="{{ asset('storage/' . $clinic->logo) }}"
                                        alt="Clinic Logo"
                                        style="max-width:180px; max-height:130px; object-fit:contain;"
                                    >
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>

            {{-- Save Panel --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm sticky-top" style="top:20px;">

                    <div class="card-body p-4">

                        <div class="text-center mb-3">
                            <div class="profile-icon mx-auto mb-3">
                                <i class="fas fa-hospital fa-2x"></i>
                            </div>

                            <h5 class="fw-bold">Clinic Profile</h5>

                            <p class="text-muted small">
                                Keep your clinic information up to date.
                            </p>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <small class="text-muted d-block">Clinic ID</small>
                            <strong>#{{ $clinic->id }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Clinic Status</small>

                            @if($clinic->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>

                        <hr>

                        <div class="mb-3">
                            <small class="text-muted d-block">Working Hours</small>

                            <strong>
                                {{ \Carbon\Carbon::parse($clinic->opening_time ?? '09:00')->format('h:i A') }}
                                -
                                {{ \Carbon\Carbon::parse($clinic->closing_time ?? '17:00')->format('h:i A') }}
                            </strong>
                        </div>

                        <div class="mb-4">
                            <small class="text-muted d-block">Appointment Duration</small>

                            <strong>
                                {{ $clinic->appointment_duration ?? 30 }} Minutes
                            </strong>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save me-1"></i>
                            Save Changes
                        </button>

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-light w-100">
                            Cancel
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </form>

</div>

<style>
    .settings-icon,
    .profile-icon {
        background: #f8f1e4;
        color: #B99A62;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .settings-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        font-size: 19px;
    }

    .profile-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
    }

    .day-option {
        cursor: pointer;
        position: relative;
    }

    .day-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .day-option span {
        display: block;
        padding: 11px 10px;
        text-align: center;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        color: #596273;
        background: #fff;
        font-size: 13px;
        transition: all .2s ease;
    }

    .day-option span i {
        opacity: 0;
        color: #fff;
    }

    .day-option input:checked + span {
        background: #263447;
        border-color: #263447;
        color: #fff;
    }

    .day-option input:checked + span i {
        opacity: 1;
    }

    .day-option span:hover {
        border-color: #B99A62;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #B99A62;
        box-shadow: 0 0 0 .2rem rgba(185,154,98,.15);
    }
</style>

@endsection
