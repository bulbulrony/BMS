<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BankingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class StaffController extends Controller
{
    public function __construct(private readonly BankingService $banking)
    {
    }

    public function dashboard(): View
    {
        $stats = [
            'customers' => Customer::count(),
            'active_accounts' => Account::where('status', 'active')->count(),
            'total_deposits' => Account::sum('balance'),
            'today_txns' => Transaction::whereDate('created_at', today())->count(),
        ];

        $customers = Customer::with(['user', 'accounts'])->latest('id')->get();
        $accounts = Account::with('customer.user')->orderBy('account_number')->get();
        $transactions = Transaction::with(['account.customer.user', 'actor'])->latest('id')->limit(20)->get();

        return view('staff.dashboard', compact('stats', 'customers', 'accounts', 'transactions'));
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'nid_number' => ['required', 'string', 'max:40', 'unique:customers,nid_number'],
            'address' => ['required', 'string', 'max:255'],
            'account_type' => ['required', Rule::in(['savings', 'checking', 'fixed_deposit'])],
            'initial_deposit' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
        ]);

        $created = DB::transaction(function () use ($data, $request): Account {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'is_active' => true,
            ]);

            $nextSeq = (Customer::max('id') ?? 0) + 1001;
            $customer = Customer::create([
                'user_id' => $user->id,
                'customer_code' => 'CUS-'.$nextSeq,
                'phone' => $data['phone'],
                'address' => $data['address'],
                'nid_number' => $data['nid_number'],
                'kyc_status' => 'verified',
            ]);

            $account = Account::create([
                'customer_id' => $customer->id,
                'account_number' => 'BMS-'.($nextSeq * 10000 + 1),
                'account_type' => $data['account_type'],
                'balance' => 0.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]);

            $this->banking->recordAudit($request->user()->id, 'staff.customer_onboarded', 'Customer', $customer->id, $request->ip(), [
                'customer_code' => $customer->customer_code,
                'account_number' => $account->account_number,
            ]);

            return $account;
        });

        $initial = (float) ($data['initial_deposit'] ?? 0);
        if ($initial > 0) {
            $this->banking->deposit($created, $initial, $request->user(), 'Initial opening deposit', $request->ip());
        }

        return back()->with('success', "Onboarded customer with account {$created->account_number}.");
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'account_type' => ['required', Rule::in(['savings', 'checking', 'fixed_deposit'])],
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $suffix = $customer->accounts()->count() + 1;
        $num = 'BMS-'.((1000 + $customer->id) * 10000 + $suffix);

        while (Account::where('account_number', $num)->exists()) {
            $suffix++;
            $num = 'BMS-'.((1000 + $customer->id) * 10000 + $suffix);
        }

        $account = Account::create([
            'customer_id' => $customer->id,
            'account_number' => $num,
            'account_type' => $data['account_type'],
            'balance' => 0.00,
            'currency' => 'BDT',
            'status' => 'active',
        ]);

        $this->banking->recordAudit($request->user()->id, 'staff.account_opened', 'Account', $account->id, $request->ip(), [
            'account_number' => $account->account_number,
        ]);

        return back()->with('success', "Opened {$account->account_type} account {$account->account_number}.");
    }

    public function processTransaction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'operation' => ['required', Rule::in(['deposit', 'withdrawal', 'transfer'])],
            'account_id' => ['required', 'exists:accounts,id'],
            'to_account_number' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:1', 'max:10000000'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $account = Account::findOrFail($data['account_id']);
        $amount = (float) $data['amount'];

        try {
            if ($data['operation'] === 'deposit') {
                $txn = $this->banking->deposit($account, $amount, $request->user(), $data['description'] ?? null, $request->ip());

                return back()->with('success', "Deposited BDT ".number_format($amount, 2)." to {$account->account_number} ({$txn->reference_no}).");
            }

            if ($data['operation'] === 'withdrawal') {
                $txn = $this->banking->withdraw($account, $amount, $request->user(), $data['description'] ?? null, $request->ip());

                return back()->with('success', "Withdrew BDT ".number_format($amount, 2)." from {$account->account_number} ({$txn->reference_no}).");
            }

            $destination = Account::where('account_number', trim((string) $data['to_account_number']))->first();
            if (! $destination) {
                return back()->with('error', 'Destination account number was not found.');
            }

            $result = $this->banking->transfer($account, $destination, $amount, $request->user(), $data['description'] ?? null, $request->ip());

            return back()->with('success', "Transferred BDT ".number_format($amount, 2)." to {$destination->account_number} ({$result['out']->reference_no}).");
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
