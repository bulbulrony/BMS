@extends('layouts.app')

@section('title', 'Staff Teller Desk — BMS')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Bank Staff & Teller Desk</h1>
        <p class="text-muted small mb-0">Onboard customers, open accounts, and process counter deposits, withdrawals, and transfers.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Customers</div>
            <div class="bms-kpi-value">{{ number_format($stats['customers']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Active Accounts</div>
            <div class="bms-kpi-value">{{ number_format($stats['active_accounts']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Total Deposits</div>
            <div class="bms-kpi-value text-success">BDT {{ number_format($stats['total_deposits'], 2) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bms-card p-3">
            <div class="bms-kpi-label mb-1">Today's Txns</div>
            <div class="bms-kpi-value">{{ number_format($stats['today_txns']) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Teller Transaction</h2>
            <form method="POST" action="{{ route('staff.transactions.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="teller-operation" class="form-label small fw-medium">Operation</label>
                    <select name="operation" id="teller-operation" class="form-select" required>
                        <option value="deposit">Cash Deposit</option>
                        <option value="withdrawal">Cash Withdrawal</option>
                        <option value="transfer">Account-to-Account Transfer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="account_id" class="form-label small fw-medium">Primary / Source Account</label>
                    <select name="account_id" id="account_id" class="form-select" required>
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}">
                                {{ $acc->account_number }} — {{ $acc->customer?->user?->name }} ({{ number_format($acc->balance, 2) }} {{ $acc->currency }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 d-none" id="teller-destination-group">
                    <label for="to_account_number" class="form-label small fw-medium">Destination Account Number</label>
                    <input type="text" name="to_account_number" id="to_account_number" class="form-control bms-mono" placeholder="BMS-10020001">
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label small fw-medium">Amount (BDT)</label>
                    <input type="number" step="0.01" min="1" name="amount" id="amount" class="form-control bms-num" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-medium">Description</label>
                    <input type="text" name="description" id="description" class="form-control" placeholder="Branch counter reference">
                </div>

                <button type="submit" class="btn btn-bms-accent w-100 py-2">Process Transaction</button>
            </form>
        </div>

        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Open Additional Account</h2>
            <form method="POST" action="{{ route('staff.accounts.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="customer_id" class="form-label small fw-medium">Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->customer_code }} — {{ $cust->user?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="new_account_type" class="form-label small fw-medium">Account Type</label>
                    <select name="account_type" id="new_account_type" class="form-select" required>
                        <option value="savings">Savings</option>
                        <option value="checking">Checking</option>
                        <option value="fixed_deposit">Fixed Deposit</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-bms-primary w-100">Open Account</button>
            </form>
        </div>

        <div class="bms-card p-4">
            <h2 class="h6 fw-bold mb-1">Onboard New Customer</h2>
            <p class="text-muted small mb-3">Default login password: <code>password123</code></p>
            <form method="POST" action="{{ route('staff.customers.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Full Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="nid_number" class="form-control form-control-sm" placeholder="NID Number" required>
                    </div>
                    <div class="col-12">
                        <input type="text" name="address" class="form-control form-control-sm" placeholder="Address" required>
                    </div>
                    <div class="col-md-6">
                        <select name="account_type" class="form-select form-select-sm" required>
                            <option value="savings">Savings</option>
                            <option value="checking">Checking</option>
                            <option value="fixed_deposit">Fixed Deposit</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="number" step="0.01" min="0" name="initial_deposit" class="form-control form-control-sm" placeholder="Initial Deposit">
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-secondary btn-sm w-100 mt-3">Onboard Customer</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="bms-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Customer Accounts</h2>
                <input type="search" class="form-control form-control-sm w-auto" placeholder="Search accounts..." data-table-filter="staff-accounts">
            </div>
            <div class="table-responsive">
                <table class="table bms-table mb-0" id="staff-accounts">
                    <thead>
                        <tr>
                            <th>Account #</th>
                            <th>Holder</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $acc)
                            <tr>
                                <td class="bms-mono small fw-semibold">{{ $acc->account_number }}</td>
                                <td>{{ $acc->customer?->user?->name }}</td>
                                <td class="text-capitalize small">{{ str_replace('_', ' ', $acc->account_type) }}</td>
                                <td>
                                    <span class="bms-badge {{ $acc->status === 'active' ? 'bms-badge-success' : 'bms-badge-danger' }} text-capitalize">{{ $acc->status }}</span>
                                </td>
                                <td class="text-end bms-num fw-semibold">{{ number_format($acc->balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bms-card p-4">
            <h2 class="h6 fw-bold mb-3">Recent Ledger Activity</h2>
            <div class="table-responsive">
                <table class="table bms-table mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Account</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th>By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $txn)
                            <tr>
                                <td class="bms-mono small">{{ $txn->reference_no }}</td>
                                <td class="bms-mono small">{{ $txn->account?->account_number }}</td>
                                <td class="text-capitalize small">{{ str_replace('_', ' ', $txn->type) }}</td>
                                <td class="text-end bms-num fw-semibold">{{ number_format($txn->amount, 2) }}</td>
                                <td class="small text-muted">{{ $txn->actor?->name ?? 'System' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
