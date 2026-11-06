
@extends('layouts.app')

@section('title', __('messages.patient_profile') . ' | Dental Elite')

@section('content')

    {{-- Back Button --}}
    <div class="mb-4">
        <a href="{{ route('patients.index') }}" class="text-decoration-none text-muted">
            ← {{ __('messages.back_to_patients') }}
        </a>
    </div>

    {{-- Patient Header --}}
    <div class="content-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <small class="text-muted">{{ __('messages.patient_profile') }}</small>

                <h2 class="fw-bold mt-2 mb-1">
                    {{ $patient->full_name }}
                </h2>

               

                <div class="mt-2">
                    @if ($patient->is_active)
                        <span class="badge bg-success-subtle text-success">
                            {{ __('messages.active') }}
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">
                            {{ __('messages.inactive') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                @if (in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                    <a href="{{ route('patients.edit', $patient) }}"
                       class="gold-btn text-decoration-none">
                        <i class="bi bi-pencil-square me-1"></i>
                        {{ __('messages.edit_patient') }}
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['owner', 'doctor', 'admin']))
                    <a href="{{ route('patients.dental-studio', $patient->id) }}"
                       class="btn btn-dark">
                        <i class="bi bi-activity me-1"></i>
                        {{ __('messages.dental_studio') }}
                    </a>
                @endif

            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Personal Information --}}
        <div class="col-lg-6">
            <div class="content-card h-100">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-person me-2 text-warning"></i>
                    {{ __('messages.personal_information') }}
                </h5>

                <div class="patient-detail">
                    <strong>{{ __('messages.first_name') }}:</strong>
                    <span>{{ $patient->first_name }}</span>
                </div>

                <div class="patient-detail">
                    <strong>{{ __('messages.last_name') }}:</strong>
                    <span>{{ $patient->last_name }}</span>
                </div>

                <div class="patient-detail">
                    <strong>{{ __('messages.date_of_birth') }}:</strong>
                    <span>
                        {{ $patient->date_of_birth ? $patient->date_of_birth->format('d M Y') : '—' }}
                    </span>
                </div>

                <div class="patient-detail">
                    <strong>{{ __('messages.gender') }}:</strong>
                    <span>
                        @if ($patient->gender === 'male')
                            {{ __('messages.male') }}
                        @elseif($patient->gender === 'female')
                            {{ __('messages.female') }}
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="patient-detail border-0">
                    <strong>{{ __('messages.status') }}:</strong>
                    <span>
                        @if ($patient->is_active)
                            <span class="text-success">{{ __('messages.active') }}</span>
                        @else
                            <span class="text-secondary">{{ __('messages.inactive') }}</span>
                        @endif
                    </span>
                </div>

            </div>
        </div>

        {{-- Contact Information --}}
        <div class="col-lg-6">
            <div class="content-card h-100">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-telephone me-2 text-warning"></i>
                    {{ __('messages.contact_information') }}
                </h5>

                <div class="patient-detail">
                    <strong>{{ __('messages.phone') }}:</strong>
                    <span>{{ $patient->phone ?: '—' }}</span>
                </div>

                <div class="patient-detail">
                    <strong>{{ __('messages.email') }}:</strong>
                    <span>{{ $patient->email ?: '—' }}</span>
                </div>

                <div class="patient-detail border-0">
                    <strong>{{ __('messages.address') }}:</strong>
                    <span>{{ $patient->address ?: '—' }}</span>
                </div>

            </div>
        </div>

        {{-- Medical Information --}}
        <div class="col-12">
            <div class="content-card">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-clipboard2-pulse me-2 text-warning"></i>
                    {{ __('messages.medical_information') }}
                </h5>

                <div class="medical-detail mb-4">
                    <strong>{{ __('messages.medical_history') }}</strong>
                    <p class="text-muted mt-2 mb-0">
                        {{ $patient->medical_history ?: __('messages.no_information_added') }}
                    </p>
                </div>

                <div class="medical-detail mb-4">
                    <strong>{{ __('messages.allergies') }}</strong>
                    <p class="text-muted mt-2 mb-0">
                        {{ $patient->allergies ?: __('messages.no_information_added') }}
                    </p>
                </div>

                <div class="medical-detail">
                    <strong>{{ __('messages.additional_notes') }}</strong>
                    <p class="text-muted mt-2 mb-0">
                        {{ $patient->notes ?: __('messages.no_notes_added') }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- Patient Tool Usage: One Section Only --}}
    <div class="content-card mt-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-box-seam me-2 text-warning"></i>
                {{ app()->getLocale() == 'ar' ? 'الأدوات المستخدمة للمريض' : 'Tools Used for Patient' }}
            </h5>

            <p class="text-muted small mb-0">
                {{ app()->getLocale() == 'ar'
                    ? 'سجل طبي للأدوات والمواد المستخدمة خلال علاج المريض.'
                    : 'Medical record of tools and materials used during treatment.' }}
            </p>
        </div>

        {{-- Add Tool Usage --}}
        @if ($tools->count() > 0)

            <form action="{{ route('patients.tool-usages.store', $patient) }}"
                  method="POST" class="mb-4">

                @csrf

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ app()->getLocale() == 'ar' ? 'اختر الأداة' : 'Select Tool' }}
                        </label>

                        <select name="tool_id" class="form-select" required>
                            <option value="">
                                {{ app()->getLocale() == 'ar' ? 'اختر أداة من المخزون' : 'Choose a tool' }}
                            </option>

                            @foreach ($tools as $tool)
                                <option value="{{ $tool->id }}">
                                    {{ $tool->name }}
                                    — {{ app()->getLocale() == 'ar' ? 'المتوفر' : 'Available' }}:
                                    {{ $tool->quantity }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ app()->getLocale() == 'ar' ? 'الكمية المستخدمة' : 'Used Quantity' }}
                        </label>

                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="1"
                               value="1"
                               required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="gold-btn w-100">
                            <i class="bi bi-plus-circle me-1"></i>
                            {{ app()->getLocale() == 'ar' ? 'تسجيل الاستخدام' : 'Record Usage' }}
                        </button>
                    </div>

                </div>
            </form>

        @else

            <div class="alert alert-warning">
                {{ app()->getLocale() == 'ar'
                    ? 'لا توجد أدوات متوفرة حاليًا في المخزون.'
                    : 'No tools are currently available in inventory.' }}
            </div>

        @endif

        {{-- Usage History --}}
        <h6 class="fw-bold mb-3">
            {{ app()->getLocale() == 'ar' ? 'سجل الأدوات المستخدمة' : 'Usage History' }}
        </h6>

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>{{ app()->getLocale() == 'ar' ? 'الأداة' : 'Tool' }}</th>
                        <th>{{ app()->getLocale() == 'ar' ? 'الكمية' : 'Quantity' }}</th>
                        <th>{{ app()->getLocale() == 'ar' ? 'تاريخ الاستخدام' : 'Used At' }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($patient->toolUsages->sortByDesc('used_at') as $usage)

                        <tr>
                            <td class="fw-semibold">
                                {{ $usage->tool->name ?? '—' }}
                            </td>

                            <td>{{ $usage->quantity }}</td>

                            <td>
                                {{ $usage->used_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                {{ app()->getLocale() == 'ar'
                                    ? 'لم يتم تسجيل أدوات لهذا المريض بعد.'
                                    : 'No tools have been recorded for this patient yet.' }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection

@push('styles')
<style>
    .patient-detail {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(128, 128, 128, 0.15);
    }

    .patient-detail strong {
        flex-shrink: 0;
    }

    .patient-detail span {
        text-align: end;
        overflow-wrap: anywhere;
    }

    .medical-detail {
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(128, 128, 128, 0.15);
    }

    .medical-detail:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>
@endpush
