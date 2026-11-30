
@php
    $clinicName = auth()->user()->clinic?->name ?? 'Dental Elite';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dental Elite')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172536;
            --gold: #B99A62;
            --ivory: #F7F6F2;
            --text: #273548;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--ivory);
            color: var(--text);
            margin: 0;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            background: var(--navy);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 25px 18px 15px;
            overflow: hidden;
        }

        .brand-area {
            text-align: center;
            margin-bottom: 30px;
            flex-shrink: 0;
        }

        .brand-icon {
            color: var(--gold);
            font-size: 29px;
            margin-bottom: 8px;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand span {
            color: var(--gold);
        }

        .brand-area small {
            color: #8996A5;
            font-size: 9px;
            letter-spacing: 2px;
        }

        .sidebar-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 15px;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(185, 154, 98, .5);
            border-radius: 10px;
        }

        .menu-label {
            color: #7F8B99;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .secondary-label {
            margin-top: 25px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #BAC3CE;
            text-decoration: none;
            padding: 12px 13px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            transition: all .25s ease;
        }

        .sidebar-nav a:hover {
            background: rgba(185, 154, 98, .12);
            color: #E5C991;
        }

        .sidebar-nav a.active {
            background: linear-gradient(90deg,
                    rgba(185, 154, 98, .24),
                    rgba(185, 154, 98, .07));
            color: #E5C991;
            border-left: 3px solid var(--gold);
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 18px;
            color: var(--gold);
            flex-shrink: 0;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            color: #8D99A7;
        }

        .sidebar-footer {
            flex-shrink: 0;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            background: var(--navy);
        }

        .user-details {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: var(--gold);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .admin-info {
            display: flex;
            flex-direction: column;
            color: white;
            font-size: 12px;
            min-width: 0;
        }

        .admin-info small {
            color: #9BA6B3;
            font-size: 10px;
        }

        .logout-btn {
            width: 100%;
            margin-top: 13px;
            background: rgba(220, 53, 69, .12);
            color: #ff9da6;
            border: 1px solid rgba(220, 53, 69, .3);
            padding: 11px;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #dc3545;
            color: white;
        }

        .main-content {
            margin-left: 255px;
            padding: 35px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 14px;
            margin-bottom: 30px;
            border: 1px solid #EEEAE1;
        }

        .content-card {
            background: white;
            border: 1px solid #EEEAE1;
            border-radius: 15px;
            padding: 25px;
        }

        .gold-btn {
            background: var(--gold);
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
        }

        .gold-btn:hover {
            background: #A48650;
            color: white;
        }

        html[dir="rtl"] body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
        }

        html[dir="rtl"] .sidebar {
            left: auto;
            right: 0;
        }

        html[dir="rtl"] .main-content {
            margin-left: 0;
            margin-right: 255px;
        }

        html[dir="rtl"] .sidebar-nav a.active {
            border-left: 0;
            border-right: 3px solid var(--gold);
        }

        html[dir="rtl"] .coming-soon {
            margin-left: 0;
            margin-right: auto;
        }

        /* =================================
           GLOBAL TYPOGRAPHY - DENTAL ELITE
        ================================= */

        :root {
            --font-page-title: 24px;
            --font-section-title: 18px;
            --font-card-title: 15px;
            --font-body: 14px;
            --font-table: 13px;
            --font-small: 12px;
            --font-button: 13px;
        }

        body {
            font-size: var(--font-body);
            line-height: 1.65;
        }

        /* Page and section headings */
        h1,
        .h1 {
            font-size: var(--font-page-title);
            font-weight: 700;
            line-height: 1.4;
        }

        h2,
        .h2 {
            font-size: 21px;
            font-weight: 700;
        }

        h3,
        .h3 {
            font-size: var(--font-section-title);
            font-weight: 600;
        }

        h4,
        .h4 {
            font-size: 16px;
            font-weight: 600;
        }

        h5,
        .h5 {
            font-size: var(--font-card-title);
            font-weight: 600;
        }

        h6,
        .h6 {
            font-size: 14px;
            font-weight: 600;
        }

        /* Normal text */
        p,
        li,
        label {
            font-size: var(--font-body);
        }

        small,
        .small {
            font-size: var(--font-small);
        }

        /* Tables */
        table,
        .table {
            font-size: var(--font-table);
        }

        .table th {
            font-weight: 600;
        }

        /* Buttons */
        button,
        .btn {
            font-size: var(--font-button);
        }

        /* Forms */
        input,
        select,
        textarea,
        .form-control,
        .form-select {
            font-size: var(--font-body);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        /* Arabic readability */
        html[dir="rtl"] body {
            line-height: 1.8;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: 100vh;
            }

            .sidebar-menu {
                overflow: visible;
            }

            .sidebar-footer {
                margin-top: 20px;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            html[dir="rtl"] .main-content {
                margin-right: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand-area">
            <div class="brand-icon">✦</div>
            <div class="brand">{{ $clinicName }}</div>
            <small>PREMIUM DENTAL CARE</small>
        </div>

        <div class="sidebar-menu">

            <div class="menu-label">
                {{ __('messages.main_menu') }}
            </div>

            <nav class="sidebar-nav">

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-house"></i></span>
                    <span>{{ __('messages.dashboard') }}</span>
                </a>

                <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-users"></i></span>
                    <span>{{ __('messages.patients') }}</span>
                </a>

                <a href="{{ route('appointments.index') }}"
                    class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-calendar-check"></i></span>
                    <span>{{ __('messages.appointments') }}</span>
                </a>

                <a href="{{ route('appointments.calendar') }}"
                    class="{{ request()->routeIs('appointments.calendar') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-calendar-alt"></i></span>
                    <span>Appointment Calendar</span>
                </a>

                @if (in_array(auth()->user()->role, ['owner', 'admin']))
                    <a href="{{ route('doctors.index') }}"
                        class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-user-doctor"></i></span>
                        <span>{{ __('messages.doctors') }}</span>
                    </a>

                    <a href="{{ route('team.index') }}" class="{{ request()->routeIs('team.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-user-group"></i></span>
                        <span>
                            {{ app()->getLocale() == 'ar' ? 'إدارة الفريق' : 'Team Management' }}
                        </span>
                    </a>
                @endif

                <div class="menu-label secondary-label">
                    {{ __('messages.clinic_management') }}
                </div>

                @if (in_array(auth()->user()->role, ['owner', 'doctor', 'admin']))
                    <a href="{{ route('patients.index') }}"
                        class="{{ request()->routeIs('patients.dental-studio') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-tooth"></i></span>
                        <span>{{ __('messages.dental_studio') }}</span>
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                    <a href="{{ route('invoices.index') }}"
                        class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                        <span>{{ __('messages.billing') }}</span>
                    </a>

                    {{-- Receipt Vouchers --}}
                    <a href="{{ route('receipts.index') }}"
                        class="{{ request()->routeIs('receipts.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-receipt"></i></span>
                        <span>
                            {{ app()->getLocale() == 'ar' ? 'سندات القبض' : 'Receipt Vouchers' }}
                        </span>
                    </a>
                @endif

                <a href="{{ route('inventory.index') }}"
                    class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-boxes-stacked"></i></span>
                    <span>{{ __('messages.inventory') }}</span>
                </a>

                {{-- Laboratory Management --}}

                <a href="{{ route('laboratories.index') }}"
                    class="{{ request()->routeIs('laboratories.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-flask"></i></span>
                    <span>{{ app()->getLocale() == 'ar' ? 'المختبرات' : 'Laboratories' }}</span>
                </a>

                <a href="{{ route('lab-orders.index') }}"
                    class="{{ request()->routeIs('lab-orders.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-file-medical"></i></span>
                    <span>{{ app()->getLocale() == 'ar' ? 'طلبات المختبر' : 'Lab Orders' }}</span>
                </a>

                @if (in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                    <a href="{{ route('lab-invoices.index') }}"
                        class="{{ request()->routeIs('lab-invoices.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                        <span>{{ app()->getLocale() == 'ar' ? 'فواتير المختبر' : 'Lab Invoices' }}</span>
                    </a>
                @endif

                <div class="menu-label secondary-label">
                    {{ __('messages.analytics') }}
                </div>

                @if (in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                    <a href="{{ route('reports.index') }}"
                        class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-chart-line"></i></span>
                        <span>{{ __('messages.reports') }}</span>
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['owner', 'admin']))
                    <a href="{{ route('clinic-settings.edit') }}"
                        class="{{ request()->routeIs('clinic-settings.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-gear"></i></span>
                        <span>{{ __('messages.settings') }}</span>
                    </a>

                    <a href="{{ route('procedures.index') }}"
                        class="{{ request()->routeIs('procedures.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fas fa-list-check"></i></span>
                        <span>{{ app()->getLocale() == 'ar' ? 'الإجراءات العلاجية' : 'Treatment Procedures' }}</span>
                    </a>
                @endif

            </nav>
        </div>

        <div class="sidebar-footer">

            <div class="user-details">

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="admin-info">
                    <strong>{{ auth()->user()->name }}</strong>

                    <small>
                        @if (auth()->user()->role == 'owner')
                            {{ app()->getLocale() == 'ar' ? 'صاحب العيادة' : 'Clinic Owner' }}
                        @elseif(auth()->user()->role == 'doctor')
                            {{ app()->getLocale() == 'ar' ? 'طبيب' : 'Doctor' }}
                        @elseif(auth()->user()->role == 'secretary')
                            {{ app()->getLocale() == 'ar' ? 'سكرتير' : 'Secretary' }}
                        @else
                            {{ __('messages.administrator') }}
                        @endif
                    </small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="fas fa-right-from-bracket"></i>
                    {{ app()->getLocale() == 'ar' ? 'تسجيل الخروج' : 'Logout' }}
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="mb-1">{{ $clinicName }}</h5>
                <small class="text-muted">
                    Premium Dental Management System
                </small>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap">

                <div class="btn-group">
                    <a href="{{ route('language.switch', 'en') }}"
                        class="btn btn-sm {{ app()->getLocale() == 'en' ? 'btn-dark' : 'btn-outline-dark' }}">
                        English
                    </a>

                    <a href="{{ route('language.switch', 'ar') }}"
                        class="btn btn-sm {{ app()->getLocale() == 'ar' ? 'btn-dark' : 'btn-outline-dark' }}">
                        العربية
                    </a>
                </div>

                <span class="text-muted">
                    {{ auth()->user()->name }}
                </span>

            </div>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
