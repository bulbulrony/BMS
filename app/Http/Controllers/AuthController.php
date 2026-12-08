<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\User;
use App\Services\BankingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly BankingService $banking)
    {
    }

    public function home(): View
    {
        $stats = [
            'customers' => Customer::count(),
            'accounts' => Account::where('status', 'active')->count(),
            'total_deposits' => Account::sum('balance'),
        ];

        return view('welcome', compact('stats'));
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $this->banking->recordAudit(null, 'auth.login_failed', 'User', null, $request->ip(), [
                'email' => $credentials['email'],
            ]);

            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is currently deactivated.',
            ])->onlyInput('email');
        }

        $this->banking->recordAudit($user->id, 'auth.login', 'User', $user->id, $request->ip(), [
            'role' => $user->role,
        ]);

        return $this->redirectByRole($user);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'nid_number' => ['required', 'string', 'max:40', 'unique:customers,nid_number'],
            'address' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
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
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'kyc_status' => 'pending',
            ]);

            Account::create([
                'customer_id' => $customer->id,
                'account_number' => 'BMS-'.($nextSeq * 10000 + 1),
                'account_type' => 'savings',
                'balance' => 0.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $this->banking->recordAudit($user->id, 'auth.registered', 'User', $user->id, $request->ip(), [
            'email' => $user->email,
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Welcome to BMS! Your customer profile and savings account are ready.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            $this->banking->recordAudit($user->id, 'auth.logout', 'User', $user->id, $request->ip());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been signed out.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
