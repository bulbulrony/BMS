@extends('layouts.app')

@section('title', 'Administrator Console — BMS')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Administrator Console</h1>
        <p class="text-muted small mb-0">System-wide governance, staff provisioning, KYC approvals, account controls, and audit logs.</p>
    </div>
    <a href="{{ route('staff.dashboard') }}" class="btn btn-sm btn-outline-secondary">Open Teller Desk</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Users</div>
            <div class="bms-kpi-value">{{ number_format($stats['users']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Customers</div>
            <div class="bms-kpi-value">{{ number_format($stats['customers']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Accounts</div>
            <div class="bms-kpi-value">{{ number_format($stats['accounts']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Total Liquidity</div>
            <div class="bms-kpi-value text-success">BDT {{ number_format($stats['total_balance'], 2) }}</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Ledger Entries</div>
            <div class="bms-kpi-value">{{ number_format($stats['transactions']) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Provision Staff / Admin</h2>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-medium">Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Role</label>
                    <select name="role" class="form-select form-select-sm" required>
                        <option value="staff">Bank Staff / Officer</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-medium">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-bms-primary btn-sm w-100">Create User</button>
            </form>
        </div>

        <div class="bms-card p-4">
            <h2 class="h6 fw-bold mb-3">System Users</h2>
            <div class="d-grid gap-2">
                @foreach($users as $u)
                    <div class="p-2 border rounded-3 d-flex justify-content-between align-items-center bg-light">
                        <div>
                            <div class="fw-semibold small">{{ $u->name }}</div>
                            <div class="small text-muted">{{ $u->email }} &middot; <span class="text-capitalize">{{ $u->role }}</span></div>
                        </div>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $u->is_active ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                        @else
                            <span class="bms-badge bms-badge-neutral">You</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Customer KYC Management</h2>
            <div class="table-responsive">
                <table class="table bms-table mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Customer</th>
                            <th>NID</th>
                            <th>KYC Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $cust)
                            <tr>
                                <td class="bms-mono small">{{ $cust->customer_code }}</td>
                                <td>{{ $cust->user?->name }}</td>
                                <td class="bms-mono small">{{ $cust->nid_number }}</td>
                                <td>
                                    <span class="bms-badge {{ $cust->kyc_status === 'verified' ? 'bms-badge-success' : ($cust->kyc_status === 'rejected' ? 'bms-badge-danger' : 'bms-badge-warning') }} text-capitalize">
                                        {{ $cust->kyc_status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.customers.kyc', $cust) }}" class="d-inline-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="kyc_status" class="form-select form-select-sm w-auto">
                                            <option value="pending" @selected($cust->kyc_status === 'pending')>Pending</option>
                                            <option value="verified" @selected($cust->kyc_status === 'verified')>Verified</option>
                                            <option value="rejected" @selected($cust->kyc_status === 'rejected')>Rejected</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Account Controls</h2>
            <div class="table-responsive">
                <table class="table bms-table mb-0">
                    <thead>
                        <tr>
                            <th>Account #</th>
                            <th>Owner</th>
                            <th class="text-end">Balance</th>
                            <th>Status</th>
                            <th class="text-end">Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $acc)
                            <tr>
                                <td class="bms-mono small">{{ $acc->account_number }}</td>
                                <td>{{ $acc->customer?->user?->name }}</td>
                                <td class="text-end bms-num fw-semibold">{{ number_format($acc->balance, 2) }}</td>
                                <td>
                                    <span class="bms-badge {{ $acc->status === 'active' ? 'bms-badge-success' : 'bms-badge-danger' }} text-capitalize">{{ $acc->status }}</span>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.accounts.status', $acc) }}" class="d-inline-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm w-auto">
                                            <option value="active" @selected($acc->status === 'active')>Active</option>
                                            <option value="frozen" @selected($acc->status === 'frozen')>Frozen</option>
                                            <option value="closed" @selected($acc->status === 'closed')>Closed</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Apply</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bms-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Audit Logs</h2>
                <input type="search" class="form-control form-control-sm w-auto" placeholder="Filter logs..." data-table-filter="admin-audit-logs">
            </div>
            <div class="table-responsive">
                <table class="table bms-table mb-0" id="admin-audit-logs">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Actor</th>
                            <th>Action</th>
                            <th>Entity</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($auditLogs as $log)
                            <tr>
                                <td class="small text-muted">{{ $log->created_at?->format('d M H:i:s') }}</td>
                                <td class="small">{{ $log->user?->email ?? 'Guest/System' }}</td>
                                <td class="bms-mono small">{{ $log->action }}</td>
                                <td class="small">{{ $log->entity_type }} {{ $log->entity_id ? '#'.$log->entity_id : '' }}</td>
                                <td class="bms-mono small text-muted">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
