@extends('layouts.app')

@section('title', 'Customer Portal — BMS')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Welcome, {{ $user->name }}</h1>
        <p class="text-muted small mb-0">
            Customer Code: <span class="bms-mono fw-semibold text-dark">{{ $customer?->customer_code ?? 'N/A' }}</span>
            @if($customer)
                &middot; KYC:
                <span class="bms-badge {{ $customer->kyc_status === 'verified' ? 'bms-badge-success' : ($customer->kyc_status === 'rejected' ? 'bms-badge-danger' : 'bms-badge-warning') }} text-capitalize">
                    {{ $customer->kyc_status }}
                </span>
            @endif
        </p>
    </div>
    <div class="bms-card px-3 py-2">
        <span class="bms-kpi-label d-block">Total Portfolio Balance</span>
        <span class="h5 fw-bold text-success bms-num mb-0">BDT {{ number_format($totalBalance, 2) }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="bms-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">My Accounts</h2>
            @if($accounts->isEmpty())
                <p class="text-muted small mb-0">No bank accounts found for your profile.</p>
            @else
                <div class="row g-3">
                    @foreach($accounts as $account)
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border bg-light h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-uppercase small fw-semibold text-muted">{{ str_replace('_', ' ', $account->account_type) }}</span>
                                    <span class="bms-badge {{ $account->status === 'active' ? 'bms-badge-success' : 'bms-badge-danger' }} text-capitalize">{{ $account->status }}</span>
                                </div>
                                <div class="bms-mono small text-muted mb-2">{{ $account->account_number }}</div>
                                <div class="h5 fw-bold bms-num mb-0">{{ $account->currency }} {{ number_format($account->balance, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bms-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Recent Transactions</h2>
                <input type="search" class="form-control form-control-sm w-auto" placeholder="Filter..." data-table-filter="customer-txns">
            </div>
            <div class="table-responsive">
                <table class="table bms-table mb-0" id="customer-txns">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Account</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Balance After</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $txn)
                            <tr>
                                <td class="bms-mono small">{{ $txn->reference_no }}</td>
                                <td class="bms-mono small">{{ $txn->account?->account_number }}</td>
                                <td>
                                    <span class="bms-badge {{ in_array($txn->type, ['deposit', 'transfer_in']) ? 'bms-badge-success' : 'bms-badge-neutral' }} text-capitalize">
                                        {{ str_replace('_', ' ', $txn->type) }}
                                    </span>
                                </td>
                                <td class="text-end bms-num fw-semibold">
                                    {{ in_array($txn->type, ['deposit', 'transfer_in']) ? '+' : '-' }}{{ number_format($txn->amount, 2) }}
                                </td>
                                <td class="text-end bms-num">{{ number_format($txn->balance_after, 2) }}</td>
                                <td class="small text-muted">{{ $txn->created_at?->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No transactions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="bms-card p-4">
            <h2 class="h6 fw-bold mb-1">Fund Transfer</h2>
            <p class="text-muted small mb-3">Transfer funds instantly to any active BMS account.</p>

            <form method="POST" action="{{ route('customer.transfer') }}">
                @csrf
                <div class="mb-3">
                    <label for="from_account_id" class="form-label small fw-medium">From Account</label>
                    <select name="from_account_id" id="from_account_id" class="form-select" required>
                        @foreach($accounts->where('status', 'active') as $acc)
                            <option value="{{ $acc->id }}">
                                {{ $acc->account_number }} ({{ ucfirst(str_replace('_', ' ', $acc->account_type)) }} — {{ number_format($acc->balance, 2) }} {{ $acc->currency }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="to_account_number" class="form-label small fw-medium">Recipient Account Number</label>
                    <input type="text" name="to_account_number" id="to_account_number" class="form-control bms-mono" placeholder="e.g. BMS-10020001" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label small fw-medium">Amount (BDT)</label>
                    <input type="number" step="0.01" min="1" name="amount" id="amount" class="form-control bms-num" placeholder="0.00" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label small fw-medium">Note (Optional)</label>
                    <input type="text" name="description" id="description" class="form-control" placeholder="e.g. Monthly rent">
                </div>

                <button type="submit" class="btn btn-bms-accent w-100 py-2">
                    <i class="bi bi-send me-1"></i>Send Funds
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
