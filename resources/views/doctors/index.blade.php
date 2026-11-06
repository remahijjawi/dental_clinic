
@extends('layouts.app')

@section('title', app()->getLocale() == 'ar' ? 'الأطباء' : 'Doctors')

@section('content')

<style>
    .doctors-page {
        padding: 10px 5px 30px;
        color: #17243A;
    }

    .doctors-header {
        background: linear-gradient(120deg, #14243D, #263B58);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .doctors-header::after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(211, 177, 109, .25);
        border-radius: 50%;
        top: -100px;
        right: -45px;
    }

    [dir="rtl"] .doctors-header::after {
        right: auto;
        left: -45px;
    }

    .doctors-header h2 {
        font-family: Georgia, serif;
        font-size: 30px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .doctors-header p {
        color: #D3DCE8;
        margin-bottom: 0;
    }

    .gold-text {
        color: #D6B675;
        letter-spacing: 2px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .btn-add-doctor {
        background: #D0AD68;
        color: #17243A;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .btn-add-doctor:hover {
        background: #E4C88F;
        color: #17243A;
        transform: translateY(-2px);
    }

    .doctors-section-title {
        font-weight: 700;
        color: #17243A;
        margin-bottom: 5px;
    }

    .doctors-section-subtitle {
        color: #8993A2;
        font-size: 13px;
    }

    .doctor-card {
        background: #fff;
        border: 1px solid #EAE7DF;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        transition: .3s ease;
        box-shadow: 0 5px 20px rgba(20, 36, 61, .04);
    }

    .doctor-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 32px rgba(20, 36, 61, .12);
        border-color: #D6B675;
    }

    .doctor-photo {
        width: 100%;
        height: 230px;
        object-fit: cover;
        background: #F1EEE7;
        display: block;
    }

    .doctor-photo-placeholder {
        height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #E9E4D9, #F8F6F0);
        color: #B18C4D;
        font-size: 65px;
    }

    .doctor-card-body {
        padding: 20px;
    }

    .doctor-name {
        font-size: 18px;
        font-weight: 700;
        color: #17243A;
        margin-bottom: 7px;
    }

    .doctor-specialty {
        color: #AD8B50;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .doctor-divider {
        border-top: 1px solid #F0EDE6;
        margin-bottom: 15px;
    }

    .doctor-detail {
        color: #7B8491;
        font-size: 13px;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .doctor-account-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .account-active {
        background: #E4F4EA;
        color: #247A43;
    }

    .account-inactive {
        background: #FCE8E8;
        color: #B42318;
    }

    .account-unlinked {
        background: #F0E8D8;
        color: #8F713E;
    }

    .btn-view-profile {
        display: block;
        text-align: center;
        padding: 10px;
        border: 1px solid #D6B675;
        border-radius: 9px;
        color: #9D783E;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .3s;
    }

    .btn-view-profile:hover {
        background: #17243A;
        color: #D6B675;
        border-color: #17243A;
    }

    .doctors-empty {
        background: white;
        border: 1px dashed #D6C9AD;
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
        color: #8993A2;
    }

    .doctors-empty-icon {
        font-size: 48px;
        color: #C6A568;
        margin-bottom: 15px;
    }
</style>

@php
    $isArabic = app()->getLocale() == 'ar';
@endphp

<div class="doctors-page">

    {{-- Page Header --}}
    <div class="doctors-header">
        <div class="row align-items-center">

            <div class="col-md-8">

                <div class="gold-text mb-2">
                    DENTAL ELITE · MEDICAL TEAM
                </div>

                <h2>
                    {{ $isArabic ? 'أطباؤنا' : __('messages.our_doctors') }}
                </h2>

                <p>
                    {{ $isArabic
                        ? 'تعرّف على الفريق الطبي المتخصص في عيادتك.'
                        : __('messages.doctors_page_description') }}
                </p>

            </div>

            <div class="col-md-4 text-md-end mt-4 mt-md-0">

                <a href="{{ route('doctors.create') }}" class="btn-add-doctor">
                    + {{ $isArabic ? 'إضافة طبيب جديد' : __('messages.add_new_doctor') }}
                </a>

            </div>

        </div>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- Doctors Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="doctors-section-title">
                {{ $isArabic ? 'الفريق الطبي' : __('messages.medical_team') }}
            </h4>

            <div class="doctors-section-subtitle">
                {{ $isArabic
                    ? 'تعرّف على الأطباء والمتخصصين لدينا'
                    : __('messages.meet_our_professionals') }}
            </div>
        </div>

        <span class="badge rounded-pill px-3 py-2"
            style="background:#F0E8D8;color:#8F713E;">
            {{ $doctors->total() }}
            {{ $isArabic ? 'أطباء' : __('messages.doctors') }}
        </span>

    </div>


    {{-- Doctors Cards --}}
    <div class="row g-4">

        @forelse($doctors as $doctor)

            <div class="col-xl-3 col-lg-4 col-md-6">

                <div class="doctor-card">

                    {{-- Doctor Photo --}}
                    @if($doctor->photo)

                        <img
                            src="{{ asset('storage/' . $doctor->photo) }}"
                            alt="{{ $doctor->full_name }}"
                            class="doctor-photo"
                        >

                    @else

                        <div class="doctor-photo-placeholder">
                            <span>✚</span>
                        </div>

                    @endif


                    <div class="doctor-card-body">

                        {{-- Doctor Name --}}
                        <h5 class="doctor-name">
                            {{ $doctor->full_name }}
                        </h5>

                        {{-- Specialty --}}
                        <div class="doctor-specialty">
                            {{ $doctor->specialty ?: ($isArabic ? 'طبيب أسنان' : __('messages.dentist')) }}
                        </div>

                        <div class="doctor-divider"></div>


                        {{-- Phone --}}
                        @if($doctor->phone)
                            <div class="doctor-detail">
                                <strong>
                                    {{ $isArabic ? 'الهاتف:' : 'Phone:' }}
                                </strong>
                                {{ $doctor->phone }}
                            </div>
                        @endif


                        {{-- Email --}}
                        @if($doctor->email)
                            <div class="doctor-detail">
                                <strong>
                                    {{ $isArabic ? 'البريد:' : 'Email:' }}
                                </strong>
                                {{ $doctor->email }}
                            </div>
                        @endif


                        {{-- Account Connection Status --}}
                        @if($doctor->user)

                            @if($doctor->user->is_active)
                                <div class="doctor-account-status account-active">
                                    ● {{ $isArabic ? 'حساب الدخول مفعّل' : 'Login Account Active' }}
                                </div>
                            @else
                                <div class="doctor-account-status account-inactive">
                                    ● {{ $isArabic ? 'حساب الدخول معطّل' : 'Login Account Inactive' }}
                                </div>
                            @endif

                        @else

                            <div class="doctor-account-status account-unlinked">
                                {{ $isArabic ? 'لا يوجد حساب دخول مرتبط' : 'No Linked Login Account' }}
                            </div>

                        @endif


                        {{-- View Profile --}}
                        <a
                            href="{{ route('doctors.show', $doctor->id) }}"
                            class="btn-view-profile"
                        >
                            {{ $isArabic ? 'عرض الملف الطبي' : __('messages.view_profile') }} →
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="doctors-empty">

                    <div class="doctors-empty-icon">✚</div>

                    <h5 class="text-dark fw-bold">
                        {{ $isArabic ? 'لا يوجد أطباء حالياً' : __('messages.no_doctors_yet') }}
                    </h5>

                    <p>
                        {{ $isArabic
                            ? 'ابدئي بإضافة أول طبيب إلى الفريق الطبي.'
                            : __('messages.add_first_doctor_description') }}
                    </p>

                    <a href="{{ route('doctors.create') }}" class="btn-add-doctor mt-2">
                        + {{ $isArabic ? 'إضافة طبيب جديد' : __('messages.add_new_doctor') }}
                    </a>

                </div>

            </div>

        @endforelse

    </div>


    {{-- Pagination --}}
    <div class="mt-4">
        {{ $doctors->links() }}
    </div>

</div>

@endsection
