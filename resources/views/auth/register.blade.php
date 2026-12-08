@extends('layouts.app')

@section('title', 'Open Customer Account — BMS')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-8 col-lg-6">
        <div class="bms-card p-4 p-md-5">
            <div class="mb-4">
                <h1 class="h4 fw-bold mb-1">Open a Customer Account</h1>
                <p class="text-muted small mb-0">Register to receive your customer code and instant savings account.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label small fw-medium">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-medium">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label small fw-medium">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+88017..." required>
                    </div>
                    <div class="col-md-6">
                        <label for="nid_number" class="form-label small fw-medium">National ID (NID)</label>
                        <input type="text" id="nid_number" name="nid_number" value="{{ old('nid_number') }}" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label for="address" class="form-label small fw-medium">Residential Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="date_of_birth" class="form-label small fw-medium">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label small fw-medium">Password</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label small fw-medium">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-bms-primary w-100 py-2 mt-4">Create Account</button>
            </form>

            <div class="text-center mt-3 small text-muted">
                Already registered? <a href="{{ route('login') }}" class="text-decoration-none fw-medium text-success">Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection
