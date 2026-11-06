@extends('layouts.app')

@section('content')
    @php
        $isArabic = app()->getLocale() == 'ar';
    @endphp

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="color:#17243b; font-weight:700;">
                    {{ $isArabic ? 'تعديل معلومات الطبيب' : 'Edit Doctor Information' }}
                </h2>
                <p class="text-muted">
                    {{ $isArabic ? 'تعديل بيانات الطبيب وحفظ التغييرات.' : 'Update the doctor information and save your changes.' }}
                </p>
            </div>

            <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">
                {{ __('messages.back_to_doctors') }}
            </a>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:16px; max-width:850px;">

            <div class="card-body p-4">

                <form action="{{ route('doctors.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">
                                {{ __('messages.doctor_full_name') }} *
                            </label>

                            <input type="text" name="full_name" class="form-control"
                                value="{{ old('full_name', $doctor->full_name) }}" required>

                            @error('full_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                {{ __('messages.specialty') }}
                            </label>

                            <input type="text" name="specialty" class="form-control"
                                value="{{ old('specialty', $doctor->specialty) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                {{ __('messages.phone_number') }}
                            </label>

                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $doctor->phone) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                {{ __('messages.email') }}
                            </label>

                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $doctor->email) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                {{ __('messages.doctor_photo') }}
                            </label>

                            @if ($doctor->photo)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $doctor->photo) }}" alt="Doctor Photo"
                                        style="width:120px;height:120px;object-fit:cover;border-radius:12px;">
                                </div>
                            @endif

                            <input type="file" name="photo" class="form-control" accept="image/*">

                            <small class="text-muted">
                                {{ $isArabic ? 'اتركي الحقل فارغاً للاحتفاظ بالصورة الحالية.' : 'Leave empty to keep the current photo.' }}
                            </small>

                            @error('photo')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                {{ __('messages.doctor_bio') }}
                            </label>

                            <textarea name="bio" class="form-control" rows="5">{{ old('bio', $doctor->bio) }}</textarea>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 mt-3">

                            <a href="{{ route('doctors.index') }}" class="btn btn-light">
                                {{ __('messages.cancel') }}
                            </a>

                            <button type="submit" class="btn text-white px-4" style="background:#b99a5b;">
                                {{ $isArabic ? 'حفظ التعديلات' : 'Save Changes' }}
                            </button>

                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
@endsection
