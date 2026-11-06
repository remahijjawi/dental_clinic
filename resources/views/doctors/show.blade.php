
@extends('layouts.app')

@section('content')

<style>
    .doctor-show-page {
        padding: 25px;
        color: #263449;
    }

    .doctor-show-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .doctor-show-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .doctor-show-header p {
        color: #8993a4;
        margin: 0;
    }

    .doctor-profile-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
        margin-bottom: 20px;
    }

    .doctor-profile-top {
        display: flex;
        align-items: center;
        gap: 25px;
        padding-bottom: 25px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 25px;
    }

    .doctor-photo {
        width: 125px;
        height: 125px;
        border-radius: 16px;
        object-fit: cover;
        border: 3px solid #f0e7d4;
        flex-shrink: 0;
    }

    .doctor-photo-placeholder {
        width: 125px;
        height: 125px;
        border-radius: 16px;
        background: #f8f3e8;
        color: #c6a45c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        flex-shrink: 0;
    }

    .doctor-profile-name {
        color: #172b4d;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .doctor-profile-specialty {
        color: #b18d47;
        font-size: 14px;
        font-weight: 600;
    }

    .doctor-section-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .doctor-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .doctor-info-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px;
        background: #fafbfc;
        border: 1px solid #f0f1f4;
        border-radius: 10px;
    }

    .doctor-info-icon {
        width: 40px;
        height: 40px;
        border-radius: 9px;
        background: #f8f3e8;
        color: #b18d47;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .doctor-info-item small {
        display: block;
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .doctor-info-item strong {
        color: #344158;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .doctor-bio {
        background: #faf9f6;
        border: 1px solid #f0eadc;
        border-radius: 10px;
        padding: 18px;
        color: #596579;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
    }

    .doctor-account-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .doctor-active {
        background: #e8f6ee;
        color: #26834d;
    }

    .doctor-inactive {
        background: #fcebec;
        color: #c04a50;
    }

    .doctor-show-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .doctor-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .doctor-edit-btn {
        background: #c6a45c;
        color: white;
    }

    .doctor-edit-btn:hover {
        background: #ad8b45;
        color: white;
    }

    .doctor-back-btn {
        background: #f1f3f6;
        color: #536176;
    }

    .doctor-back-btn:hover {
        background: #e5e8ed;
        color: #263449;
    }

    .doctor-delete-btn {
        background: #fcebec;
        color: #c04a50;
    }

    .doctor-delete-btn:hover {
        background: #f7dfe1;
        color: #a93238;
    }

    @media (max-width: 600px) {
        .doctor-show-page {
            padding: 15px;
        }

        .doctor-profile-card {
            padding: 20px;
        }

        .doctor-profile-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .doctor-show-actions {
            justify-content: stretch;
        }

        .doctor-action-btn {
            justify-content: center;
            flex: 1;
        }
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';
@endphp

<div class="doctor-show-page">

    {{-- Header --}}
    <div class="doctor-show-header">
        <div>
            <h2>
                <i class="fas fa-user-md me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'معلومات الطبيب' : 'Doctor Profile' }}
            </h2>

            <p>
                {{ $isArabic
                    ? 'عرض المعلومات والتفاصيل الخاصة بالطبيب.'
                    : 'View doctor information and profile details.' }}
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Doctor Profile --}}
    <div class="doctor-profile-card">

        <div class="doctor-profile-top">

            @if($doctor->photo)
                <img src="{{ asset('storage/' . $doctor->photo) }}"
                     alt="{{ $doctor->full_name }}"
                     class="doctor-photo">
            @else
                <div class="doctor-photo-placeholder">
                    <i class="fas fa-user-md"></i>
                </div>
            @endif

            <div>
                <h3 class="doctor-profile-name">
                    {{ $doctor->full_name }}
                </h3>

                <div class="doctor-profile-specialty">
                    <i class="fas fa-stethoscope me-1"></i>
                    {{ $doctor->specialty ?: ($isArabic ? 'لم يتم تحديد التخصص' : 'Specialty not specified') }}
                </div>
            </div>

        </div>

        {{-- Contact Information --}}
        <h5 class="doctor-section-title">
            <i class="fas fa-address-card me-2" style="color:#c6a45c;"></i>
            {{ $isArabic ? 'معلومات التواصل' : 'Contact Information' }}
        </h5>

        <div class="doctor-info-grid">

            <div class="doctor-info-item">
                <div class="doctor-info-icon">
                    <i class="fas fa-user-md"></i>
                </div>

                <div>
                    <small>{{ $isArabic ? 'اسم الطبيب' : 'Doctor Name' }}</small>
                    <strong>{{ $doctor->full_name }}</strong>
                </div>
            </div>

            <div class="doctor-info-item">
                <div class="doctor-info-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>

                <div>
                    <small>{{ $isArabic ? 'التخصص' : 'Specialty' }}</small>
                    <strong>{{ $doctor->specialty ?: '—' }}</strong>
                </div>
            </div>

            <div class="doctor-info-item">
                <div class="doctor-info-icon">
                    <i class="fas fa-phone"></i>
                </div>

                <div>
                    <small>{{ $isArabic ? 'رقم الهاتف' : 'Phone Number' }}</small>
                    <strong dir="ltr">{{ $doctor->phone ?: '—' }}</strong>
                </div>
            </div>

            <div class="doctor-info-item">
                <div class="doctor-info-icon">
                    <i class="fas fa-envelope"></i>
                </div>

                <div>
                    <small>{{ $isArabic ? 'البريد الإلكتروني' : 'Email Address' }}</small>
                    <strong dir="ltr">{{ $doctor->email ?: '—' }}</strong>
                </div>
            </div>

        </div>

        {{-- Account Information --}}
        @if($doctor->user)
            <div class="mt-4">
                <h5 class="doctor-section-title">
                    <i class="fas fa-user-circle me-2" style="color:#c6a45c;"></i>
                    {{ $isArabic ? 'حساب الطبيب في النظام' : 'Doctor System Account' }}
                </h5>

                <div class="doctor-info-grid">

                    <div class="doctor-info-item">
                        <div class="doctor-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>

                        <div>
                            <small>{{ $isArabic ? 'بريد الحساب' : 'Account Email' }}</small>
                            <strong dir="ltr">{{ $doctor->user->email }}</strong>
                        </div>
                    </div>

                    <div class="doctor-info-item">
                        <div class="doctor-info-icon">
                            <i class="fas fa-toggle-on"></i>
                        </div>

                        <div>
                            <small>{{ $isArabic ? 'حالة الحساب' : 'Account Status' }}</small>

                            @if($doctor->user->is_active)
                                <span class="doctor-account-status doctor-active">
                                    {{ $isArabic ? 'نشط' : 'Active' }}
                                </span>
                            @else
                                <span class="doctor-account-status doctor-inactive">
                                    {{ $isArabic ? 'غير نشط' : 'Inactive' }}
                                </span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @endif

        {{-- Biography --}}
        <div class="mt-4">
            <h5 class="doctor-section-title">
                <i class="fas fa-file-alt me-2" style="color:#c6a45c;"></i>
                {{ $isArabic ? 'نبذة عن الطبيب' : 'Doctor Biography' }}
            </h5>

            <div class="doctor-bio">
                {{ $doctor->bio ?: ($isArabic ? 'لا توجد نبذة مضافة لهذا الطبيب.' : 'No biography has been added for this doctor.') }}
            </div>
        </div>

        {{-- Actions --}}
        <div class="doctor-show-actions">

            <a href="{{ route('doctors.index') }}" class="doctor-action-btn doctor-back-btn">
                <i class="fas fa-arrow-left"></i>
                {{ $isArabic ? 'رجوع' : 'Back' }}
            </a>

            <a href="{{ route('doctors.edit', $doctor->id) }}" class="doctor-action-btn doctor-edit-btn">
                <i class="fas fa-edit"></i>
                {{ $isArabic ? 'تعديل الطبيب' : 'Edit Doctor' }}
            </a>

            <form action="{{ route('doctors.destroy', $doctor->id) }}"
                  method="POST"
                  onsubmit="return confirm('{{ $isArabic ? 'هل أنت متأكد من حذف الملف الطبي لهذا الطبيب؟' : 'Are you sure you want to delete this doctor profile?' }}')">

                @csrf
                @method('DELETE')

                <button type="submit" class="doctor-action-btn doctor-delete-btn">
                    <i class="fas fa-trash"></i>
                    {{ $isArabic ? 'حذف الطبيب' : 'Delete Doctor' }}
                </button>
            </form>

        </div>

    </div>

</div>

@endsection
