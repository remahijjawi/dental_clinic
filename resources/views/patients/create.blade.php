
@extends('layouts.app')

@section('title', __('messages.add_new_patient') . ' | Dental Elite')

@section('content')

<div class="mb-4">
    <a href="{{ route('patients.index') }}" class="text-decoration-none text-muted">
        ← {{ __('messages.back_to_patients') }}
    </a>

    <h2 class="fw-bold mt-3 mb-1">
        {{ __('messages.add_new_patient') }}
    </h2>

    <p class="text-muted">
        {{ __('messages.create_patient_profile') }}
    </p>
</div>

<form action="{{ route('patients.store') }}" method="POST">
    @csrf

    {{-- Personal Information --}}
    <div class="content-card mb-4">
        <h5 class="fw-bold mb-4">
            01. {{ __('messages.personal_information') }}
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.first_name') }} *</label>
                <input
                    type="text"
                    name="first_name"
                    class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name') }}"
                    maxlength="100"
                    required
                >
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.last_name') }} *</label>
                <input
                    type="text"
                    name="last_name"
                    class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name') }}"
                    maxlength="100"
                    required
                >
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.date_of_birth') }}</label>
                <input
                    type="date"
                    name="date_of_birth"
                    class="form-control @error('date_of_birth') is-invalid @enderror"
                    value="{{ old('date_of_birth') }}"
                    max="{{ date('Y-m-d') }}"
                >
                @error('date_of_birth')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.gender') }}</label>

                <select
                    name="gender"
                    class="form-select @error('gender') is-invalid @enderror"
                >
                    <option value="">{{ __('messages.select_gender') }}</option>

                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                        {{ __('messages.male') }}
                    </option>

                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                        {{ __('messages.female') }}
                    </option>
                </select>

                @error('gender')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- Contact Information --}}
    <div class="content-card mb-4">
        <h5 class="fw-bold mb-4">
            02. {{ __('messages.contact_information') }}
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.phone_number') }} *</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}"
                    maxlength="30"
                    required
                >

                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('messages.email_address') }}</label>

                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    maxlength="255"
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">{{ __('messages.address') }}</label>

                <textarea
                    name="address"
                    rows="3"
                    class="form-control @error('address') is-invalid @enderror"
                >{{ old('address') }}</textarea>

                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- Medical Information --}}
    <div class="content-card mb-4">
        <h5 class="fw-bold mb-4">
            03. {{ __('messages.medical_information') }}
        </h5>

        <div class="mb-3">
            <label class="form-label">{{ __('messages.medical_history') }}</label>

            <textarea
                name="medical_history"
                rows="3"
                class="form-control @error('medical_history') is-invalid @enderror"
                placeholder="{{ __('messages.medical_history_placeholder') }}"
            >{{ old('medical_history') }}</textarea>

            @error('medical_history')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('messages.allergies') }}</label>

            <textarea
                name="allergies"
                rows="2"
                class="form-control @error('allergies') is-invalid @enderror"
                placeholder="{{ __('messages.allergies_placeholder') }}"
            >{{ old('allergies') }}</textarea>

            @error('allergies')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="form-label">{{ __('messages.additional_notes') }}</label>

            <textarea
                name="notes"
                rows="3"
                class="form-control @error('notes') is-invalid @enderror"
                placeholder="{{ __('messages.additional_notes_placeholder') }}"
            >{{ old('notes') }}</textarea>

            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Buttons --}}
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="{{ route('patients.index') }}" class="btn btn-light border px-4">
            {{ __('messages.cancel') }}
        </a>

        <button type="submit" class="gold-btn">
            <i class="bi bi-person-plus me-1"></i>
            {{ __('messages.save_patient') }}
        </button>

    </div>

</form>

@endsection
