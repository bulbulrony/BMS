<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BankingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(private readonly BankingService $banking)
    {
    }

    public function dashboard(): View
    {
        $stats = [
            'users' => User::count(),
            'customers' => Customer::count(),
            'accounts' => Account::count(),
            'total_balance' => Account::sum('balance'),
            'transactions' => Transaction::count(),
        ];

        $users = User::latest('id')->get();
        $customers = Customer::with(['user', 'accounts'])->latest('id')->get();
        $accounts = Account::with('customer.user')->latest('id')->get();
        $transactions = Transaction::with(['account.customer.user', 'actor'])->latest('id')->limit(20)->get();
        $auditLogs = AuditLog::with('user')->latest('id')->limit(25)->get();

        return view('admin.dashboard', compact('stats', 'users', 'customers', 'accounts', 'transactions', 'auditLogs'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'staff'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $created = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        $this->banking->recordAudit($request->user()->id, 'admin.user_created', 'User', $created->id, $request->ip(), [
            'role' => $created->role,
            'email' => $created->email,
        ]);

        return back()->with('success', "Created {$created->role} user {$created->name}.");
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $this->banking->recordAudit($request->user()->id, 'admin.user_status_toggled', 'User', $user->id, $request->ip(), [
            'is_active' => $user->is_active,
        ]);

        return back()->with('success', "Updated status for {$user->name}.");
    }

    public function updateKycStatus(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'kyc_status' => ['required', Rule::in(['pending', 'verified', 'rejected'])],
        ]);

        $customer->update(['kyc_status' => $data['kyc_status']]);

        $this->banking->recordAudit($request->user()->id, 'admin.kyc_updated', 'Customer', $customer->id, $request->ip(), [
            'kyc_status' => $data['kyc_status'],
        ]);

        return back()->with('success', "KYC status for {$customer->customer_code} updated to {$data['kyc_status']}.");
    }

    public function updateAccountStatus(Request $request, Account $account): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'frozen', 'closed'])],
        ]);

        $account->update(['status' => $data['status']]);

        $this->banking->recordAudit($request->user()->id, 'admin.account_status_updated', 'Account', $account->id, $request->ip(), [
            'account_number' => $account->account_number,
            'status' => $data['status'],
        ]);

        return back()->with('success', "Account {$account->account_number} marked as {$data['status']}.");
    }
}
