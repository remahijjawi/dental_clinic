
@extends('layouts.app')

@section('title', __('messages.patients') . ' | Dental Elite')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">{{ __('messages.patients') }}</h2>
        <p class="text-muted mb-0">
            {{ __('messages.manage_patient_records') }}
        </p>
    </div>

    @if(in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
        <a href="{{ route('patients.create') }}" class="gold-btn text-decoration-none">
            + {{ __('messages.add_new_patient') }}
        </a>
    @endif
</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">{{ __('messages.patient_directory') }}</h5>
            <small class="text-muted">
                {{ __('messages.total_patients') }} {{ $patients->total() }}
            </small>
        </div>

        <form action="{{ route('patients.index') }}" method="GET"
              class="d-flex gap-2 flex-wrap">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="{{ __('messages.search_patients') }}"
                value="{{ $search ?? '' }}"
            >

            <button type="submit" class="gold-btn">
                <i class="bi bi-search"></i>
                {{ __('messages.search') }}
            </button>

            <a href="{{ route('patients.index') }}"
               class="btn btn-outline-secondary">
                {{ __('messages.reset') }}
            </a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr class="text-muted">
                    <th>{{ __('messages.patient') }}</th>
                    
                    <th>{{ __('messages.phone') }}</th>
                    <th>{{ __('messages.email') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>

            <tbody>

                @forelse($patients as $patient)

                    <tr>
                        <td>
                            <strong>{{ $patient->full_name }}</strong>
                        </td>

                        

                        <td>{{ $patient->phone }}</td>

                        <td>{{ $patient->email ?? '—' }}</td>

                        <td>
                            @if($patient->is_active)
                                <span class="badge bg-success-subtle text-success">
                                    {{ __('messages.active') }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ __('messages.inactive') }}
                                </span>
                            @endif
                        </td>

                        <td class="text-nowrap">

                            <a href="{{ route('patients.show', $patient) }}"
                               class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-eye"></i>
                                {{ __('messages.view') }}
                            </a>

                            @if(in_array(auth()->user()->role, ['owner', 'secretary', 'admin']))
                                <a href="{{ route('patients.edit', $patient) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                    {{ __('messages.edit') }}
                                </a>
                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted"></i>

                            <h6 class="text-muted mt-3">
                                {{ __('messages.no_patients_found') }}
                            </h6>

                            <small class="text-muted">
                                {{ __('messages.add_first_patient') }}
                            </small>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $patients->links() }}
    </div>

</div>

@endsection
