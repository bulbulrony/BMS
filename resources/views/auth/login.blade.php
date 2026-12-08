@extends('layouts.app')

@section('title', 'Sign In — Banking Management System')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="bms-card p-4 p-md-5">
            <div class="mb-4">
                <h1 class="h4 fw-bold mb-1">Sign in to BMS</h1>
                <p class="text-muted small mb-0">Enter your credentials to access your role dashboard.</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-medium">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@example.com" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn btn-bms-primary w-100 py-2">Sign In</button>
            </form>

            <div class="mt-4 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="bms-kpi-label mb-0">Demo Evaluation Accounts</span>
                    <span class="small text-muted">Click to fill</span>
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn text-start p-2 bms-demo-pill" data-demo-email="admin@bms-demo.com" data-demo-password="password123">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-dark">Administrator</span>
                            <span class="bms-mono small text-muted">admin@bms-demo.com</span>
                        </div>
                    </button>
                    <button type="button" class="btn text-start p-2 bms-demo-pill" data-demo-email="staff@bms-demo.com" data-demo-password="password123">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-dark">Bank Staff / Officer</span>
                            <span class="bms-mono small text-muted">staff@bms-demo.com</span>
                        </div>
                    </button>
                    <button type="button" class="btn text-start p-2 bms-demo-pill" data-demo-email="arifur@example.com" data-demo-password="password123">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-dark">Customer (Arifur Rahman)</span>
                            <span class="bms-mono small text-muted">arifur@example.com</span>
                        </div>
                    </button>
                </div>
                <div class="small text-muted mt-2">Default password for all demo accounts: <code class="text-dark">password123</code></div>
            </div>

            <div class="text-center mt-4 small text-muted">
                New customer? <a href="{{ route('register') }}" class="text-decoration-none fw-medium text-success">Create an account</a>
            </div>
        </div>
    </div>
</div>
@endsection
