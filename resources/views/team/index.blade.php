
@extends('layouts.app')

@section('title', 'Team Management')

@section('content')

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold">Team Management</h2>
        <p class="text-muted">
            Manage your clinic employees and their accounts.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    {{-- Add Employee Form --}}
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-4">Add New Employee</h5>

        <form action="{{ route('team.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter employee name"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter employee email"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="doctor">Doctor</option>
                        <option value="secretary">Secretary</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Create password"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm password"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="gold-btn">
                + Add Employee
            </button>

        </form>

    </div>


    {{-- Team Members Table --}}
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Clinic Team</h5>

            <span class="text-muted">
                Total Employees: {{ $team->count() }}
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee Name</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($team as $index => $member)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $member->name }}
                            </td>

                            <td>
                                {{ $member->email }}
                            </td>

                            <td>
                                @if($member->role == 'doctor')
                                    <span class="badge bg-primary">Doctor</span>
                                @else
                                    <span class="badge bg-secondary">Secretary</span>
                                @endif
                            </td>

                            {{-- Account Status --}}
                            <td>
                                @if($member->is_active)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>

                                <a
                                    href="{{ route('team.edit', $member->id) }}"
                                    class="btn btn-sm btn-outline-dark mb-1"
                                >
                                    Edit
                                </a>

                                {{-- Activate / Deactivate --}}
                                <form
                                    action="{{ route('team.toggle-status', $member->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to change this employee account status?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    @if($member->is_active)
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-warning mb-1"
                                        >
                                            Deactivate
                                        </button>
                                    @else
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-success mb-1"
                                        >
                                            Activate
                                        </button>
                                    @endif

                                </form>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('team.destroy', $member->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger mb-1"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No employees added yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
