<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Banking Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/bms.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bms-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark text-decoration-none" href="{{ route('home') }}">
                <span class="bms-brand-mark">B</span>
                <span>BMS <span class="text-muted fw-normal fs-6 d-none d-sm-inline">Core Banking</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#bmsNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="bmsNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    @auth
                        <li class="nav-item">
                            <span class="bms-badge bms-badge-neutral text-capitalize">
                                <i class="bi bi-person-badge me-1"></i>{{ auth()->user()->role }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-dark fw-medium small">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            @php
                                $dashRoute = match(auth()->user()->role) {
                                    'admin' => route('admin.dashboard'),
                                    'staff' => route('staff.dashboard'),
                                    default => route('customer.dashboard'),
                                };
                            @endphp
                            <a href="{{ $dashRoute }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a href="{{ route('staff.dashboard') }}" class="btn btn-sm btn-outline-secondary">Teller Desk</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-bms-primary">Sign Out</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary">Sign In</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-sm btn-bms-primary">Open Account</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm d-flex align-items-center justify-content-between" role="alert">
                    <div><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center justify-content-between" role="alert">
                    <div><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Please check the following:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
            <span>Banking Management System (BMS) &middot; Md. Bulbul Hasan (ID: 093241510003)</span>
            <span>Laravel &bull; Bootstrap 5 &bull; MySQL</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/bms.js') }}"></script>
</body>
</html>
