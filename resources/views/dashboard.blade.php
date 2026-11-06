@extends('layouts.app')

@section('title', 'Dashboard | Dental Elite')

@section('content')

    @php
        $user = auth()->user();

        $greeting = match (true) {
            now()->hour < 12 => 'Good Morning',
            now()->hour < 18 => 'Good Afternoon',
            default => 'Good Evening',
        };

        $roleTitle = match ($user->role) {
            'owner' => 'Clinic Owner',
            'doctor' => 'Doctor',
            'secretary' => 'Secretary',
            'admin' => 'Administrator',
            default => 'Team Member',
        };

        $canManagePatients = in_array($user->role, ['owner', 'secretary', 'admin']);

        $statusLabels = [
            'scheduled' => 'Scheduled',
            'in_clinic' => 'In Clinic',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];

        $statusClasses = [
            'scheduled' => 'status-scheduled',
            'in_clinic' => 'status-in-clinic',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
        ];

        $statistics = [
            [
                'label' => 'Total Patients',
                'number' => $totalPatients,
                'icon' => 'fa-users',
                'class' => 'stat-navy',
                'url' => route('patients.index'),
            ],
            [
                'label' => "Today's Appointments",
                'number' => $todayAppointments,
                'icon' => 'fa-calendar-days',
                'class' => 'stat-gold',
                'url' => route('appointments.index'),
            ],
            [
                'label' => 'Completed Today',
                'number' => $completedTodayAppointments,
                'icon' => 'fa-circle-check',
                'class' => 'stat-teal',
                'url' => route('appointments.index', ['status' => 'completed']),
            ],
            [
                'label' => 'In Clinic',
                'number' => $inClinicAppointments,
                'icon' => 'fa-tooth',
                'class' => 'stat-purple',
                'url' => route('appointments.index', ['status' => 'in_clinic']),
            ],
            [
                'label' => 'Cancelled Today',
                'number' => $cancelledTodayAppointments,
                'icon' => 'fa-circle-xmark',
                'class' => 'stat-rose',
                'url' => route('appointments.index', ['status' => 'cancelled']),
            ],
            [
                'label' => 'Scheduled Today',
                'number' => $scheduledTodayAppointments,
                'icon' => 'fa-hourglass-half',
                'class' => 'stat-blue',
                'url' => route('appointments.index', ['status' => 'scheduled']),
            ],
        ];

        $weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    @endphp

    @push('styles')
        <style>
            .dashboard-page {
                color: #172536;
            }

            .dashboard-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 18px;
                margin-bottom: 28px;
            }

            .dashboard-header h2 {
                font-size: 28px;
                font-weight: 750;
                letter-spacing: -.7px;
                color: #172536;
                margin-bottom: 7px;
            }

            .dashboard-header h2 span {
                color: #b99a62;
            }

            .dashboard-header p {
                color: #8792a0;
                margin: 0;
                font-size: 14px;
            }

            .dashboard-date {
                background: #fff;
                border: 1px solid #eee8dd;
                border-radius: 12px;
                padding: 11px 16px;
                color: #667386;
                font-size: 13px;
                box-shadow: 0 4px 15px rgba(23, 37, 54, .03);
            }

            /* Statistics */
            .statistics-grid {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 16px;
                margin-bottom: 22px;
            }

            .stat-card {
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 158px;
                padding: 20px 18px;
                border-radius: 17px;
                text-decoration: none;
                overflow: hidden;
                transition: .25s ease;
                box-shadow: 0 7px 22px rgba(23, 37, 54, .07);
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 13px 28px rgba(23, 37, 54, .13);
                color: inherit;
            }

            .stat-card::after {
                content: "";
                position: absolute;
                width: 110px;
                height: 110px;
                border: 1px solid rgba(255, 255, 255, .15);
                border-radius: 50%;
                right: -35px;
                bottom: -48px;
            }

            .stat-navy {
                background: linear-gradient(135deg, #172b43, #263f5b);
                color: #fff;
            }

            .stat-gold {
                background: linear-gradient(135deg, #b18e51, #c9ad78);
                color: #fff;
            }

            .stat-teal {
                background: linear-gradient(135deg, #397f79, #5a9b91);
                color: #fff;
            }

            .stat-purple {
                background: linear-gradient(135deg, #71618e, #9382ad);
                color: #fff;
            }

            .stat-rose {
                background: linear-gradient(135deg, #a96770, #c58b91);
                color: #fff;
            }

            .stat-blue {
                background: linear-gradient(135deg, #54799c, #789bb9);
                color: #fff;
            }

            .stat-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .stat-icon {
                width: 42px;
                height: 42px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 13px;
                background: rgba(255, 255, 255, .17);
                font-size: 17px;
            }

            .stat-arrow {
                font-size: 12px;
                opacity: .75;
            }

            .stat-label {
                font-size: 12px;
                opacity: .9;
                margin: 16px 0 5px;
                line-height: 1.4;
            }

            .stat-number {
                font-size: 29px;
                font-weight: 750;
                line-height: 1;
                margin: 0;
            }

            /* Main panels */
            .dashboard-panel {
                background: #fff;
                border: 1px solid #eee9e0;
                border-radius: 18px;
                padding: 22px;
                height: 100%;
                box-shadow: 0 6px 22px rgba(23, 37, 54, .045);
            }

            .panel-heading {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 20px;
            }

            .panel-title {
                color: #172536;
                font-size: 17px;
                font-weight: 750;
                margin: 0 0 5px;
            }

            .panel-subtitle {
                color: #929ba6;
                font-size: 12px;
                margin: 0;
            }

            .panel-icon {
                width: 38px;
                height: 38px;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                border-radius: 11px;
                background: #f5f0e7;
                color: #ad8d54;
                margin-right: 9px;
            }

            .gold-button {
                background: #b99a62;
                color: #fff;
                border: 0;
                border-radius: 9px;
                padding: 10px 15px;
                font-size: 12px;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                transition: .2s;
            }

            .gold-button:hover {
                background: #a48750;
                color: #fff;
                transform: translateY(-1px);
            }

            /* Today's appointments */
            .appointments-table {
                width: 100%;
                min-width: 650px;
                border-collapse: separate;
                border-spacing: 0;
            }

            .appointments-table thead th {
                background: #f8f6f1;
                color: #8b929c;
                font-size: 11px;
                font-weight: 700;
                padding: 13px 12px;
                white-space: nowrap;
                border-bottom: 1px solid #eee9e0;
            }

            .appointments-table thead th:first-child {
                border-radius: 9px 0 0 9px;
            }

            .appointments-table thead th:last-child {
                border-radius: 0 9px 9px 0;
            }

            .appointments-table tbody td {
                padding: 15px 12px;
                border-bottom: 1px solid #f1eee8;
                color: #435064;
                font-size: 12px;
                vertical-align: middle;
            }

            .appointments-table tbody tr:last-child td {
                border-bottom: 0;
            }

            .patient-name {
                color: #172536;
                font-weight: 700;
            }

            .appointment-time {
                color: #a48651;
                font-weight: 700;
                white-space: nowrap;
            }

            .status-pill {
                display: inline-block;
                border-radius: 30px;
                padding: 6px 10px;
                font-size: 10px;
                font-weight: 700;
                white-space: nowrap;
            }

            .status-scheduled {
                color: #96753e;
                background: #f7f0df;
            }

            .status-in-clinic {
                color: #397c75;
                background: #e6f3f0;
            }

            .status-completed {
                color: #477b58;
                background: #eaf3ed;
            }

            .status-cancelled {
                color: #a85e68;
                background: #f9ebed;
            }

            .table-action {
                width: 30px;
                height: 30px;
                border: 1px solid #eee9e0;
                border-radius: 8px;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                color: #8b7957;
                text-decoration: none;
                background: #fff;
                transition: .2s;
            }

            .table-action:hover {
                background: #f5f0e7;
                color: #172536;
            }

            .empty-state {
                text-align: center;
                padding: 38px 15px;
                color: #8c96a3;
            }

            .empty-state i {
                font-size: 32px;
                color: #c6ad7d;
                margin-bottom: 13px;
            }

            /* Calendar */
            .calendar-panel {
                min-height: 100%;
            }

            .calendar-month-title {
                color: #172536;
                font-weight: 750;
                font-size: 15px;
            }

            .calendar-nav {
                display: flex;
                gap: 6px;
            }

            .calendar-nav a {
                width: 30px;
                height: 30px;
                border: 1px solid #eee9e0;
                border-radius: 8px;
                color: #8c7957;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                font-size: 11px;
            }

            .calendar-nav a:hover {
                background: #f5f0e7;
            }

            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, minmax(0, 1fr));
                gap: 5px;
            }

            .calendar-weekday {
                text-align: center;
                color: #9ba2ac;
                font-size: 10px;
                font-weight: 700;
                padding: 8px 0;
            }

            .calendar-day {
                min-height: 43px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: 3px;
                text-decoration: none;
                color: #526071;
                border-radius: 10px;
                font-size: 12px;
                transition: .2s;
                position: relative;
            }

            .calendar-day:hover {
                background: #f5f0e7;
                color: #172536;
            }

            .calendar-day.other-month {
                color: #c5c9ce;
            }

            .calendar-day.today {
                border: 1px solid #b99a62;
                color: #9a7841;
                font-weight: 750;
            }

            .calendar-day.selected {
                background: #172b43;
                color: #fff;
                font-weight: 750;
                box-shadow: 0 4px 10px rgba(23, 43, 67, .2);
            }

            .calendar-day .appointment-dot {
                width: 5px;
                height: 5px;
                background: #b99a62;
                border-radius: 50%;
            }

            .calendar-day.selected .appointment-dot {
                background: #fff;
            }

            .calendar-legend {
                display: flex;
                flex-wrap: wrap;
                gap: 13px;
                margin-top: 18px;
                padding-top: 13px;
                border-top: 1px solid #f0ece5;
                color: #89929d;
                font-size: 10px;
            }

            .legend-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                display: inline-block;
                margin-right: 4px;
            }

            /* Chart and quick actions */
            .chart-container {
                position: relative;
                height: 270px;
            }

            .quick-action {
                display: flex;
                align-items: center;
                gap: 13px;
                padding: 13px;
                background: #fbfaf7;
                border: 1px solid #f0ece5;
                border-radius: 12px;
                color: #344255;
                text-decoration: none;
                font-size: 12px;
                font-weight: 650;
                transition: .2s;
            }

            .quick-action:hover {
                background: #f5f0e7;
                color: #172536;
                transform: translateX(3px);
            }

            .quick-action-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: #eee6d7;
                color: #a48651;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            @media (max-width: 1400px) {
                .statistics-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }

            @media (max-width: 767px) {
                .statistics-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 10px;
                }

                .stat-card {
                    min-height: 140px;
                    padding: 15px;
                }

                .stat-number {
                    font-size: 25px;
                }

                .dashboard-panel {
                    padding: 16px;
                }

                .dashboard-header h2 {
                    font-size: 23px;
                }
            }

            /* =====================================
           DENTAL ELITE - LUXURY MINIMAL STYLE
        ===================================== */

            /* Compact statistics */
            .statistics-grid {
                gap: 12px;
                margin-bottom: 18px;
            }

            .stat-card {
                min-height: 125px;
                padding: 15px 16px;
                border-radius: 13px;
                box-shadow: 0 3px 13px rgba(23, 37, 54, .035);
                border: 1px solid #eee9df;
                background: #fff;
                color: #172536;
            }

            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 20px rgba(23, 37, 54, .07);
                color: #172536;
            }

            /* Remove strong colored backgrounds */
            .stat-navy,
            .stat-gold,
            .stat-teal,
            .stat-purple,
            .stat-rose,
            .stat-blue {
                background: #fff;
                color: #172536;
            }

            /* Soft icon colors */
            .stat-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: #f5f1e9;
                color: #ad8d54;
                font-size: 14px;
            }

            .stat-navy .stat-icon {
                background: #edf1f5;
                color: #304c68;
            }

            .stat-gold .stat-icon {
                background: #f7f1e5;
                color: #ad8d54;
            }

            .stat-teal .stat-icon {
                background: #eaf3f0;
                color: #52877e;
            }

            .stat-purple .stat-icon {
                background: #f0edf5;
                color: #81729b;
            }

            .stat-rose .stat-icon {
                background: #f8eeee;
                color: #b47b82;
            }

            .stat-blue .stat-icon {
                background: #edf2f7;
                color: #6685a3;
            }

            .stat-arrow {
                color: #aeb4bc;
                opacity: .8;
            }

            .stat-label {
                font-size: 11px;
                color: #89929d;
                margin: 12px 0 5px;
            }

            .stat-number {
                font-size: 25px;
                color: #172536;
                font-weight: 700;
            }

            /* Elegant panels */
            .dashboard-panel {
                padding: 19px;
                border-radius: 14px;
                border-color: #eeeae2;
                box-shadow: 0 3px 15px rgba(23, 37, 54, .035);
            }

            .panel-title {
                font-size: 15px;
                letter-spacing: -.2px;
            }

            .panel-subtitle {
                font-size: 11px;
            }

            .panel-icon {
                width: 32px;
                height: 32px;
                border-radius: 9px;
                font-size: 12px;
            }

            /* Compact appointment table */
            .appointments-table thead th {
                padding: 11px 10px;
                font-size: 10px;
            }

            .appointments-table tbody td {
                padding: 12px 10px;
                font-size: 11px;
            }

            .patient-name {
                font-size: 11px;
            }

            .status-pill {
                padding: 5px 9px;
                font-size: 9px;
            }

            /* Smaller calendar */
            .calendar-day {
                min-height: 36px;
                font-size: 11px;
                border-radius: 8px;
            }

            .calendar-weekday {
                font-size: 9px;
                padding: 6px 0;
            }

            .calendar-grid {
                gap: 4px;
            }

            .calendar-panel .panel-heading {
                margin-bottom: 15px;
            }

            /* Smaller chart */
            .chart-container {
                height: 235px;
            }

            /* Refined quick actions */
            .quick-action {
                padding: 10px 12px;
                font-size: 11px;
                border-radius: 10px;
            }

            .quick-action-icon {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }

            /* More balanced page spacing */
            .dashboard-header {
                margin-bottom: 22px;
            }

            .dashboard-header h2 {
                font-size: 25px;
            }

            @media (max-width: 767px) {
                .stat-card {
                    min-height: 115px;
                    padding: 12px;
                }

                .stat-number {
                    font-size: 23px;
                }

                .dashboard-panel {
                    padding: 14px;
                }

                .chart-container {
                    height: 210px;
                }
            }
        </style>
    @endpush

    <div class="container-fluid dashboard-page">

        {{-- Welcome header --}}
        <div class="dashboard-header">
            <div>
                <h2>{{ $greeting }}, <span>{{ $user->name }}</span></h2>
                <p>{{ $roleTitle }} · Here's what's happening at your clinic today.</p>
            </div>

            <div class="dashboard-date">
                <i class="far fa-calendar-alt me-2" style="color:#b99a62;"></i>
                {{ now()->format('l, d F Y') }}
            </div>
        </div>

        {{-- Statistics cards --}}
        <div class="statistics-grid">
            @foreach ($statistics as $stat)
                <a href="{{ $stat['url'] }}" class="stat-card {{ $stat['class'] }}">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas {{ $stat['icon'] }}"></i>
                        </div>
                        <i class="fas fa-arrow-up-right-from-square stat-arrow"></i>
                    </div>

                    <div>
                        <p class="stat-label">{{ $stat['label'] }}</p>
                        <h3 class="stat-number">{{ $stat['number'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Today's appointments + monthly calendar --}}
        <div class="row g-4 mb-4">

            {{-- Today's appointments table --}}
            <div class="col-xl-8">
                <div class="dashboard-panel">

                    <div class="panel-heading">
                        <div>
                            <h5 class="panel-title">
                                <span class="panel-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </span>
                                Today's Appointments
                            </h5>
                            <p class="panel-subtitle">Appointments scheduled for today</p>
                        </div>

                        <a href="{{ route('appointments.create') }}" class="gold-button">
                            <i class="fas fa-plus"></i>
                            Add Appointment
                        </a>
                    </div>

                    @if ($todayAppointmentsList->count() > 0)
                        <div class="table-responsive">
                            <table class="appointments-table">
                                <thead>
                                    <tr>
                                        <th>TIME</th>
                                        <th>PATIENT</th>
                                        <th>DOCTOR</th>
                                        <th>TREATMENT</th>
                                        <th>STATUS</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($todayAppointmentsList as $appointment)
                                        @php
                                            $status = $appointment->status ?? 'scheduled';
                                            $statusLabel =
                                                $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                                            $statusClass = $statusClasses[$status] ?? 'status-scheduled';
                                        @endphp

                                        <tr>
                                            <td class="appointment-time">
                                                {{ $appointment->appointment_time
                                                    ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                                    : '—' }}
                                            </td>

                                            <td>
                                                <span class="patient-name">
                                                    {{ $appointment->patient?->full_name ?? 'Patient unavailable' }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $appointment->doctor?->full_name ?? ($appointment->doctor_name ?? 'Not assigned') }}
                                            </td>

                                            <td>
                                                {{ $appointment->treatment_type ?? '—' }}
                                            </td>

                                            <td>
                                                <span class="status-pill {{ $statusClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>

                                            <td>
                                                <a href="{{ route('appointments.edit', $appointment) }}"
                                                    class="table-action" title="Edit appointment">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="far fa-calendar"></i>
                            <h6 class="fw-bold" style="color:#344255;">No appointments today</h6>
                            <p class="small mb-3">Your appointments for today will appear here.</p>
                            <a href="{{ route('appointments.create') }}" class="gold-button">
                                <i class="fas fa-plus"></i>
                                Create Appointment
                            </a>
                        </div>
                    @endif

                    <div class="text-end mt-3">
                        <a href="{{ route('appointments.index') }}" class="text-decoration-none small fw-semibold"
                            style="color:#a48651;">
                            View all appointments
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                </div>
            </div>

            {{-- Monthly calendar --}}
            <div class="col-xl-4">
                <div class="dashboard-panel calendar-panel">

                    <div class="panel-heading">
                        <div>
                            <h5 class="panel-title">
                                <span class="panel-icon">
                                    <i class="fas fa-calendar-days"></i>
                                </span>
                                Appointment Calendar
                            </h5>
                            <p class="panel-subtitle">Select a date to view its appointments</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="calendar-month-title">
                            {{ $calendarMonth->format('F Y') }}
                        </div>

                        <div class="calendar-nav">
                            <a href="{{ route('dashboard', [
                                'month' => $previousMonth->month,
                                'year' => $previousMonth->year,
                            ]) }}"
                                title="Previous month">
                                <i class="fas fa-chevron-left"></i>
                            </a>

                            <a href="{{ route('dashboard') }}" title="Current month">
                                <i class="fas fa-calendar-day"></i>
                            </a>

                            <a href="{{ route('dashboard', [
                                'month' => $nextMonth->month,
                                'year' => $nextMonth->year,
                            ]) }}"
                                title="Next month">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="calendar-grid">
                        @foreach ($weekDays as $weekDay)
                            <div class="calendar-weekday">{{ $weekDay }}</div>
                        @endforeach

                        @foreach ($calendarDays as $day)
                            @php
                                $dayKey = $day->toDateString();
                                $dayAppointments = $calendarAppointments->get($dayKey, collect());

                                $isCurrentMonth = $day->month === $calendarMonth->month;
                                $isToday = $day->isSameDay(now());
                                $isSelected = $day->isSameDay($selectedDate);

                                $dayClasses = [];

                                if (!$isCurrentMonth) {
                                    $dayClasses[] = 'other-month';
                                }
                                if ($isToday) {
                                    $dayClasses[] = 'today';
                                }
                                if ($isSelected) {
                                    $dayClasses[] = 'selected';
                                }
                            @endphp

                            <a href="{{ route('dashboard', [
                                'month' => $calendarMonth->month,
                                'year' => $calendarMonth->year,
                                'selected_date' => $dayKey,
                            ]) }}"
                                class="calendar-day {{ implode(' ', $dayClasses) }}"
                                title="{{ $dayAppointments->count() }} appointment(s)">

                                <span>{{ $day->day }}</span>

                                @if ($dayAppointments->count() > 0)
                                    <span class="appointment-dot"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <div class="calendar-legend">
                        <span>
                            <i class="legend-dot" style="background:#b99a62;"></i>
                            Has appointments
                        </span>
                        <span>
                            <i class="legend-dot" style="background:#172b43;"></i>
                            Selected day
                        </span>
                    </div>

                    <div class="mt-3 p-3 rounded-3" style="background:#faf8f4;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong style="font-size:12px;color:#172536;">
                                {{ $selectedDate->format('d F Y') }}
                            </strong>
                            <span class="small" style="color:#a48651;">
                                {{ $selectedDateAppointments->count() }} appointments
                            </span>
                        </div>

                        @forelse($selectedDateAppointments->take(3) as $dayAppointment)
                            <div class="d-flex justify-content-between align-items-center py-2"
                                style="border-top:1px solid #eee9e0;font-size:11px;">

                                <span class="text-truncate pe-2" style="color:#435064;">
                                    {{ $dayAppointment->patient?->full_name ?? 'Patient unavailable' }}
                                </span>

                                <span style="color:#a48651;white-space:nowrap;">
                                    {{ $dayAppointment->appointment_time
                                        ? \Carbon\Carbon::parse($dayAppointment->appointment_time)->format('h:i A')
                                        : '—' }}
                                </span>
                            </div>
                        @empty
                            <p class="small text-muted mb-0">
                                No appointments on this date.
                            </p>
                        @endforelse

                        @if ($selectedDateAppointments->count() > 3)
                            <div class="small mt-2" style="color:#a48651;">
                                + {{ $selectedDateAppointments->count() - 3 }} more appointments
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- Overview chart + quick actions --}}
        <div class="row g-4">

            <div class="col-lg-8">
                <div class="dashboard-panel">

                    <div class="panel-heading">
                        <div>
                            <h5 class="panel-title">
                                <span class="panel-icon">
                                    <i class="fas fa-chart-line"></i>
                                </span>
                                Appointments Overview
                            </h5>
                            <p class="panel-subtitle">Appointment activity during the last 7 days</p>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas id="appointmentsChart"></canvas>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="dashboard-panel">

                    <div class="panel-heading">
                        <div>
                            <h5 class="panel-title">
                                <span class="panel-icon">
                                    <i class="fas fa-bolt"></i>
                                </span>
                                Quick Actions
                            </h5>
                            <p class="panel-subtitle">Manage your clinic easily</p>
                        </div>
                    </div>

                    <div class="d-grid gap-2">

                        @if ($canManagePatients)
                            <a href="{{ route('patients.create') }}" class="quick-action">
                                <span class="quick-action-icon">
                                    <i class="fas fa-user-plus"></i>
                                </span>
                                Add New Patient
                                <i class="fas fa-chevron-right ms-auto small"></i>
                            </a>
                        @endif

                        <a href="{{ route('appointments.create') }}" class="quick-action">
                            <span class="quick-action-icon">
                                <i class="fas fa-calendar-plus"></i>
                            </span>
                            Create Appointment
                            <i class="fas fa-chevron-right ms-auto small"></i>
                        </a>

                        <a href="{{ route('patients.index') }}" class="quick-action">
                            <span class="quick-action-icon">
                                <i class="fas fa-users"></i>
                            </span>
                            View Patients
                            <i class="fas fa-chevron-right ms-auto small"></i>
                        </a>

                        <a href="{{ route('appointments.index') }}" class="quick-action">
                            <span class="quick-action-icon">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            View Appointments
                            <i class="fas fa-chevron-right ms-auto small"></i>
                        </a>

                        @if (in_array($user->role, ['owner', 'admin']))
                            <a href="{{ route('doctors.index') }}" class="quick-action">
                                <span class="quick-action-icon">
                                    <i class="fas fa-user-doctor"></i>
                                </span>
                                Manage Doctors
                                <i class="fas fa-chevron-right ms-auto small"></i>
                            </a>

                            <a href="{{ route('team.index') }}" class="quick-action">
                                <span class="quick-action-icon">
                                    <i class="fas fa-user-group"></i>
                                </span>
                                Manage Team
                                <i class="fas fa-chevron-right ms-auto small"></i>
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartLabels = @json($weeklyLabels);
        const chartData = @json($weeklyAppointments);

        const chartElement = document.getElementById('appointmentsChart');

        if (chartElement && typeof Chart !== 'undefined') {
            new Chart(chartElement, {
                type: 'line',

                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Appointments',
                        data: chartData,
                        borderColor: '#b99a62',
                        backgroundColor: 'rgba(185, 154, 98, 0.13)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#172b43',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#929ba6'
                            },
                            grid: {
                                color: '#f1eee8'
                            }
                        },

                        x: {
                            ticks: {
                                color: '#929ba6'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
