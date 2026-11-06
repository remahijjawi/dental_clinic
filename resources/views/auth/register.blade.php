
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow p-4">
                <h2 class="text-center mb-2">Create Your Clinic Account</h2>
                <p class="text-center text-muted mb-4">
                    Join Dental Elite
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <label class="form-label">Clinic Name</label>
                    <input type="text" name="clinic_name"
                        class="form-control mb-3"
                        value="{{ old('clinic_name') }}" required>

                    <label class="form-label">Owner Name</label>
                    <input type="text" name="name"
                        class="form-control mb-3"
                        value="{{ old('name') }}" required>

                    <label class="form-label">Email Address</label>
                    <input type="email" name="email"
                        class="form-control mb-3"
                        value="{{ old('email') }}" required>

                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone"
                        class="form-control mb-3"
                        value="{{ old('phone') }}">

                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control mb-3" required>

                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="form-control mb-4" required>

                    <button type="submit" class="btn btn-dark w-100">
                        Create Account
                    </button>
                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
