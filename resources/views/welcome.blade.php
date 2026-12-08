@extends('layouts.app')

@section('title', 'Banking Management System — Modern Core Banking')

@section('content')
<div class="py-4 py-lg-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-7">
            <span class="bms-badge bms-badge-success mb-3">
                <i class="bi bi-shield-check me-1"></i>ACID-Compliant Core Banking
            </span>
            <h1 class="display-5 fw-bold tracking-tight mb-3" style="letter-spacing: -0.03em;">
                Minimalistic, secure banking operations built for clarity.
            </h1>
            <p class="lead text-muted mb-4">
                Manage customer onboarding, KYC verification, multi-account ledgers, atomic fund transfers, and complete audit trails from one clean interface.
            </p>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn btn-bms-primary btn-lg px-4">
                        Open Dashboard <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-bms-primary btn-lg px-4">
                        Sign In to Portal <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">
                        Open Customer Account
                    </a>
                @endauth
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bms-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <span class="bms-kpi-label mb-0">Live System Snapshot</span>
                    <span class="bms-badge bms-badge-success">Operational</span>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="bms-kpi-label mb-1">Customers</div>
                            <div class="bms-kpi-value">{{ number_format($stats['customers']) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="bms-kpi-label mb-1">Active Accounts</div>
                            <div class="bms-kpi-value">{{ number_format($stats['accounts']) }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="bms-kpi-label mb-1">Total Managed Deposits</div>
                            <div class="bms-kpi-value text-success">BDT {{ number_format($stats['total_deposits'], 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4 pt-3">
        <div class="col-md-4">
            <div class="bms-card p-4 h-100">
                <div class="mb-3 text-success fs-4"><i class="bi bi-lock"></i></div>
                <h5 class="fw-semibold mb-2">Role-Based Access Control</h5>
                <p class="text-muted small mb-0">
                    Dedicated portals and middleware guards for Administrators, Bank Staff / Tellers, and Customers.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bms-card p-4 h-100">
                <div class="mb-3 text-success fs-4"><i class="bi bi-arrow-left-right"></i></div>
                <h5 class="fw-semibold mb-2">Atomic Ledger Transactions</h5>
                <p class="text-muted small mb-0">
                    Deposits, withdrawals, and transfers execute inside <code>DB::transaction</code> with row locks and before/after balances.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bms-card p-4 h-100">
                <div class="mb-3 text-success fs-4"><i class="bi bi-journal-check"></i></div>
                <h5 class="fw-semibold mb-2">Immutable Audit Trail</h5>
                <p class="text-muted small mb-0">
                    Every sign-in, KYC update, account status change, and financial mutation is recorded in <code>audit_logs</code>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
