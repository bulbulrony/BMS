<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankingManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_and_login_page_render_cleanly(): void
    {
        $this->get('/')->assertOk()->assertSee('ACID-Compliant Core Banking');
        $this->get('/login')->assertOk()->assertSee('Demo Evaluation Accounts');
        $this->get('/register')->assertOk()->assertSee('Open a Customer Account');
    }

    public function test_role_based_login_and_access_control(): void
    {
        $admin = User::where('email', 'admin@bms-demo.com')->firstOrFail();
        $staff = User::where('email', 'staff@bms-demo.com')->firstOrFail();
        $customer = User::where('email', 'arifur@example.com')->firstOrFail();

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('staff.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('customer.dashboard'))->assertOk();

        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('staff.dashboard'))->assertOk();
    }

    public function test_staff_deposit_and_withdrawal_update_balances_and_audit_logs(): void
    {
        $staff = User::where('email', 'staff@bms-demo.com')->firstOrFail();
        $account = Account::where('account_number', 'BMS-10010001')->firstOrFail();
        $initial = (float) $account->balance;

        $this->actingAs($staff)
            ->post(route('staff.transactions.store'), [
                'operation' => 'deposit',
                'account_id' => $account->id,
                'amount' => 5000,
                'description' => 'Test deposit',
            ])
            ->assertRedirect();

        $account->refresh();
        $this->assertEquals($initial + 5000.00, (float) $account->balance);

        $this->actingAs($staff)
            ->post(route('staff.transactions.store'), [
                'operation' => 'withdrawal',
                'account_id' => $account->id,
                'amount' => 2000,
                'description' => 'Test withdrawal',
            ])
            ->assertRedirect();

        $account->refresh();
        $this->assertEquals($initial + 3000.00, (float) $account->balance);

        $this->assertTrue(AuditLog::where('action', 'transaction.deposit')->exists());
        $this->assertTrue(AuditLog::where('action', 'transaction.withdrawal')->exists());
    }

    public function test_customer_transfer_is_atomic_and_rejects_insufficient_funds(): void
    {
        $customer = User::where('email', 'arifur@example.com')->firstOrFail();
        $from = Account::where('account_number', 'BMS-10010001')->firstOrFail();
        $to = Account::where('account_number', 'BMS-10020001')->firstOrFail();

        $fromStart = (float) $from->balance;
        $toStart = (float) $to->balance;

        // Valid transfer
        $this->actingAs($customer)
            ->post(route('customer.transfer'), [
                'from_account_id' => $from->id,
                'to_account_number' => $to->account_number,
                'amount' => 1500,
                'description' => 'Test transfer',
            ])
            ->assertSessionHas('success');

        $from->refresh();
        $to->refresh();
        $this->assertEquals($fromStart - 1500.00, (float) $from->balance);
        $this->assertEquals($toStart + 1500.00, (float) $to->balance);

        // Overdraft rejection
        $this->actingAs($customer)
            ->post(route('customer.transfer'), [
                'from_account_id' => $from->id,
                'to_account_number' => $to->account_number,
                'amount' => 500000,
            ])
            ->assertSessionHas('error');

        $from->refresh();
        $to->refresh();
        $this->assertEquals($fromStart - 1500.00, (float) $from->balance);
        $this->assertEquals($toStart + 1500.00, (float) $to->balance);
    }
}
