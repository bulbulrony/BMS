<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use App\Services\BankingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CustomerController extends Controller
{
    public function __construct(private readonly BankingService $banking)
    {
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $customer = $user->customer;
        $accounts = $customer ? $customer->accounts()->orderBy('id')->get() : collect();
        $accountIds = $accounts->pluck('id');

        $transactions = Transaction::with(['account', 'relatedAccount'])
            ->whereIn('account_id', $accountIds)
            ->latest('id')
            ->limit(25)
            ->get();

        $totalBalance = $accounts->sum('balance');

        return view('customer.dashboard', compact('user', 'customer', 'accounts', 'transactions', 'totalBalance'));
    }

    public function transfer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'from_account_id' => ['required', 'exists:accounts,id'],
            'to_account_number' => ['required', 'string', 'max:24'],
            'amount' => ['required', 'numeric', 'min:1', 'max:5000000'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return back()->with('error', 'No customer profile is linked to your account.');
        }

        $source = $customer->accounts()->where('id', $data['from_account_id'])->first();
        if (! $source) {
            return back()->with('error', 'You can only transfer from your own accounts.');
        }

        $destination = Account::where('account_number', trim($data['to_account_number']))->first();
        if (! $destination) {
            return back()->with('error', 'Recipient account number was not found.');
        }

        try {
            $result = $this->banking->transfer(
                $source,
                $destination,
                (float) $data['amount'],
                $user,
                $data['description'] ?? null,
                $request->ip()
            );

            return back()->with('success', "Transfer completed ({$result['out']->reference_no}).");
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
