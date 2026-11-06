
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="content-card">

        <h3 class="mb-2">Edit Employee</h3>
        <p class="text-muted mb-4">
            Update employee information and account password.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('team.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Employee Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $user->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $user->email) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="doctor"
                        {{ old('role', $user->role) == 'doctor' ? 'selected' : '' }}>
                        Doctor
                    </option>

                    <option value="secretary"
                        {{ old('role', $user->role) == 'secretary' ? 'selected' : '' }}>
                        Secretary
                    </option>
                </select>
            </div>

            <hr>

            <h5 class="mb-3">Change Password</h5>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Leave empty to keep current password">
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm New Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control">
            </div>

            <button type="submit" class="gold-btn">
                Save Changes
            </button>

            <a href="{{ route('team.index') }}"
               class="btn btn-outline-secondary ms-2">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection
