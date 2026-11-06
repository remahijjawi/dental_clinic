
@extends('layouts.app')

@section('content')

<style>
    .lab-form-page {
        padding: 25px;
        color: #263449;
    }

    .lab-form-header { margin-bottom: 25px; }

    .lab-form-header h2 {
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lab-form-header p {
        color: #8993a4;
        margin: 0;
    }

    .lab-form-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
        max-width: 1000px;
    }

    .lab-section-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        padding-bottom: 13px;
        margin: 10px 0 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .lab-form-page .form-label {
        color: #46536a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .lab-form-page .form-control {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 13px;
        min-height: 44px;
    }

    .lab-form-page .form-control:focus {
        border-color: #c6a45c;
        box-shadow: 0 0 0 3px rgba(198, 164, 92, .12);
    }

    .lab-form-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .lab-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .lab-btn-primary {
        background: #172b4d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .lab-btn-primary:hover {
        background: #243e68;
        color: white;
    }

    .lab-btn-secondary {
        background: #f1f3f6;
        color: #536176;
        border-radius: 8px;
        padding: 11px 22px;
        text-decoration: none;
        font-weight: 600;
    }

    .lab-btn-secondary:hover {
        background: #e5e8ed;
        color: #263449;
    }

    .lab-required { color: #c04a50; }

    .lab-form-page .form-check-input:checked {
        background-color: #c6a45c;
        border-color: #c6a45c;
    }

    @media (max-width: 768px) {
        .lab-form-page { padding: 15px; }
        .lab-form-card { padding: 18px; }
    }
</style>

<div class="lab-form-page">

    <div class="lab-form-header">
        <h2>
            <i class="fas fa-edit me-2" style="color:#c6a45c;"></i>
            {{ app()->getLocale() == 'ar' ? 'تعديل بيانات المختبر' : 'Edit Laboratory' }}
        </h2>

        <p>
            {{ app()->getLocale() == 'ar'
                ? 'يمكنك تحديث بيانات المختبر ومعلومات التواصل.'
                : 'Update laboratory details and contact information.' }}
        </p>
    </div>

    <div class="lab-form-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>
                    {{ app()->getLocale() == 'ar' ? 'يرجى تصحيح الأخطاء التالية:' : 'Please correct the following errors:' }}
                </strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laboratories.update', $laboratory->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h5 class="lab-section-title">
                <i class="fas fa-info-circle me-2" style="color:#c6a45c;"></i>
                {{ app()->getLocale() == 'ar' ? 'المعلومات الأساسية' : 'Basic Information' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'اسم المختبر' : 'Laboratory Name' }}
                        <span class="lab-required">*</span>
                    </label>

                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $laboratory->name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'الشخص المسؤول' : 'Contact Person' }}
                    </label>

                    <input type="text" name="contact_person" class="form-control"
                           value="{{ old('contact_person', $laboratory->contact_person) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'رقم الهاتف' : 'Phone Number' }}
                        <span class="lab-required">*</span>
                    </label>

                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $laboratory->phone) }}"
                           dir="ltr" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                    </label>

                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $laboratory->email) }}" dir="ltr">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'الموقع الإلكتروني' : 'Website' }}
                    </label>

                    <input type="url" name="website" class="form-control"
                           value="{{ old('website', $laboratory->website) }}" dir="ltr">
                </div>

            </div>

            <h5 class="lab-section-title mt-4">
                <i class="fas fa-map-marker-alt me-2" style="color:#c6a45c;"></i>
                {{ app()->getLocale() == 'ar' ? 'العنوان والموقع' : 'Address & Location' }}
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'المدينة' : 'City' }}
                    </label>

                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', $laboratory->city) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'رابط الموقع على الخريطة' : 'Map Location URL' }}
                    </label>

                    <input type="url" name="location_url" class="form-control"
                           value="{{ old('location_url', $laboratory->location_url) }}"
                           dir="ltr">
                </div>

                <div class="col-12">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'العنوان التفصيلي' : 'Full Address' }}
                    </label>

                    <textarea name="address" class="form-control">{{ old('address', $laboratory->address) }}</textarea>
                </div>

            </div>

            <h5 class="lab-section-title mt-4">
                <i class="fas fa-sticky-note me-2" style="color:#c6a45c;"></i>
                {{ app()->getLocale() == 'ar' ? 'ملاحظات وحالة المختبر' : 'Notes & Laboratory Status' }}
            </h5>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">
                        {{ app()->getLocale() == 'ar' ? 'ملاحظات' : 'Notes' }}
                    </label>

                    <textarea name="notes" class="form-control">{{ old('notes', $laboratory->notes) }}</textarea>
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input type="hidden" name="is_active" value="0">

                        <input class="form-check-input"
                               type="checkbox"
                               name="is_active"
                               value="1"
                               id="is_active"
                               {{ old('is_active', $laboratory->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label fw-semibold" for="is_active">
                            {{ app()->getLocale() == 'ar'
                                ? 'المختبر نشط ويمكن اختياره في طلبات المختبر'
                                : 'Laboratory is active and available for lab orders' }}
                        </label>
                    </div>
                </div>

            </div>

            <div class="lab-form-actions">

                <a href="{{ route('laboratories.index') }}" class="lab-btn-secondary">
                    {{ app()->getLocale() == 'ar' ? 'إلغاء' : 'Cancel' }}
                </a>

                <button type="submit" class="lab-btn-primary">
                    <i class="fas fa-save me-1"></i>
                    {{ app()->getLocale() == 'ar' ? 'حفظ التعديلات' : 'Save Changes' }}
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
