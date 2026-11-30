@extends('layouts.app')

@section('title', __('messages.appointments') . ' | Dental Elite')

@section('content')

    {{-- Page Header --}}
    <div class="mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                {{ __('messages.appointments') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.manage_appointments') }}
            </p>
        </div>
    </div>


    {{-- Appointments Table --}}
    <div class="content-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">
                {{ __('messages.appointment_directory') }}
            </h5>

            <small class="text-muted">
                {{ __('messages.total_appointments') }}
                {{ $appointments->total() }}
            </small>
        </div>


        {{-- Search Form --}}
        <form action="{{ route('appointments.index') }}" method="GET" class="mb-4">

            <div class="row g-2">

                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                        placeholder="{{ app()->getLocale() == 'ar'
                            ? 'ابحثي باسم المريض أو رقم المريض...'
                            : 'Search by patient name or patient number...' }}">
                </div>

                <div class="col-md-3 d-flex gap-2">

                    <button type="submit" class="gold-btn flex-grow-1">
                        <i class="bi bi-search"></i>
                        {{ __('messages.search') }}
                    </button>

                    <a href="{{ route('appointments.index') }}" class="btn btn-light border">
                        {{ __('messages.reset') }}
                    </a>

                </div>

            </div>
        </form>


        {{-- Table --}}
        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr class="text-muted">
                        <th>{{ __('messages.patient') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.time') }}</th>
                        <th>{{ __('messages.doctor') }}</th>
                        <th>{{ __('messages.treatment') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($appointments as $appointment)
                        <tr>

                            {{-- Patient --}}
                            <td>
                                <strong>
                                    {{ $appointment->patient?->full_name ?? '—' }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $appointment->patient?->patient_number ?? '—' }}
                                </small>
                            </td>


                            {{-- Date --}}
                            <td>
                                {{ $appointment->appointment_date->format('d M Y') }}
                            </td>


                            {{-- Time --}}
                            <td>
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </td>


                            {{-- Doctor --}}
                            <td>
                                <strong>
                                    {{ $appointment->doctor?->full_name ?? ($appointment->doctor_name ?? '—') }}
                                </strong>

                                @if ($appointment->doctor?->specialty)
                                    <br>
                                    <small class="text-muted">
                                        {{ $appointment->doctor->specialty }}
                                    </small>
                                @endif
                            </td>


                            {{-- Treatment --}}
                            <td>
                                {{ $appointment->treatment_type ?? '—' }}
                            </td>


                            {{-- Status --}}
                            <td>
                                <form action="{{ route('appointments.update-status', $appointment) }}" method="POST"
                                    class="appointment-status-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                        class="form-select appointment-status-select status-{{ $appointment->status }}"
                                        onchange="this.form.submit()" aria-label="Change appointment status">
                                        <option value="scheduled"
                                            {{ $appointment->status === 'scheduled' ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? 'محجوز' : 'Scheduled' }}
                                        </option>

                                        <option value="in_clinic"
                                            {{ $appointment->status === 'in_clinic' ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? 'موجود بالعيادة' : 'In Clinic' }}
                                        </option>

                                        <option value="completed"
                                            {{ $appointment->status === 'completed' ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? 'مكتمل' : 'Completed' }}
                                        </option>

                                        <option value="cancelled"
                                            {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? 'ملغي' : 'Cancelled' }}
                                        </option>
                                    </select>
                                </form>
                            </td>


                            {{-- Actions --}}
                            <td>
                                <div class="appointment-actions">

                                    {{-- View --}}
                                    <a href="{{ route('appointments.show', $appointment) }}" class="action-btn view-btn"
                                        title="View Appointment">
                                        <i class="fas fa-eye"></i>
                                    </a>


                                    {{-- Edit --}}
                                    <a href="{{ route('appointments.edit', $appointment) }}" class="action-btn edit-btn"
                                        title="Edit Appointment">
                                        <i class="fas fa-pen"></i>
                                    </a>


                                    {{-- Delete --}}
                                    <form action="{{ route('appointments.destroy', $appointment) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('{{ app()->getLocale() == 'ar' ? 'هل أنت متأكد من حذف هذا الموعد نهائياً؟' : 'Are you sure you want to permanently delete this appointment?' }}');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn cancel-btn" title="Delete Appointment">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="far fa-calendar-times fa-2x text-muted mb-3"></i>

                                <h6 class="text-muted">

                                    @if ($search)
                                        No appointments found for "{{ $search }}"
                                    @else
                                        {{ __('messages.no_appointments_found') }}
                                    @endif

                                </h6>

                                <small class="text-muted">
                                    {{ __('messages.schedule_first_appointment') }}
                                </small>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="mt-3">
            {{ $appointments->links() }}
        </div>

    </div>


@endsection


@push('styles')
    <style>
        .appointment-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
            font-size: 13px;
        }

        .view-btn {
            background: #eef3fb;
            color: #315b91;
            border-color: #dce6f4;
        }

        .view-btn:hover {
            background: #315b91;
            color: white;
        }

        .edit-btn {
            background: #fbf5e9;
            color: #a17a35;
            border-color: #eee2c9;
        }

        .edit-btn:hover {
            background: #b18a45;
            color: white;
        }

        .cancel-btn {
            background: #fff0f0;
            color: #c34242;
            border-color: #f5dada;
        }

        .cancel-btn:hover {
            background: #c34242;
            color: white;
        }

        .table th {
            white-space: nowrap;
            font-size: 13px;
        }

        .table td {
            font-size: 13px;
        }

        .appointment-status-form {
            min-width: 135px;
        }

        .appointment-status-select {
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            padding: 7px 28px 7px 10px;
            cursor: pointer;
            box-shadow: none;
        }

        .appointment-status-select:focus {
            box-shadow: 0 0 0 3px rgba(185, 154, 98, .12);
            border-color: #B99A62;
        }

        .status-scheduled {
            background-color: #eef3fb;
            color: #315b91;
            border-color: #dce6f4;
        }

        .status-in_clinic {
            background-color: #fff5e5;
            color: #a87928;
            border-color: #f0dfbd;
        }

        .status-completed {
            background-color: #eaf5ef;
            color: #32805a;
            border-color: #d4eadc;
        }

        .status-cancelled {
            background-color: #fff0f0;
            color: #c34242;
            border-color: #f5dada;
        }
    </style>
@endpush
