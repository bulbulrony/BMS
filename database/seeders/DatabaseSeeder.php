<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $admin = User::updateOrCreate(
            ['email' => 'admin@bms-demo.com'],
            [
                'name' => 'Md. Bulbul Hasan',
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@bms-demo.com'],
            [
                'name' => 'Nusrat Jahan',
                'password' => $password,
                'role' => 'staff',
                'is_active' => true,
            ]
        );

        $arifurUser = User::updateOrCreate(
            ['email' => 'arifur@example.com'],
            [
                'name' => 'Arifur Rahman',
                'password' => $password,
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        $farhanaUser = User::updateOrCreate(
            ['email' => 'farhana@example.com'],
            [
                'name' => 'Farhana Yasmin',
                'password' => $password,
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        $tanvirUser = User::updateOrCreate(
            ['email' => 'tanvir@example.com'],
            [
                'name' => 'Tanvir Ahmed',
                'password' => $password,
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        $arifur = Customer::updateOrCreate(
            ['customer_code' => 'CUS-1001'],
            [
                'user_id' => $arifurUser->id,
                'phone' => '+8801711-223344',
                'address' => 'House 14, Road 6, Dhanmondi, Dhaka',
                'nid_number' => '1995269100011',
                'date_of_birth' => '1995-04-18',
                'kyc_status' => 'verified',
            ]
        );

        $farhana = Customer::updateOrCreate(
            ['customer_code' => 'CUS-1002'],
            [
                'user_id' => $farhanaUser->id,
                'phone' => '+8801812-334455',
                'address' => 'Sector 7, Uttara, Dhaka',
                'nid_number' => '1997269100022',
                'date_of_birth' => '1997-09-12',
                'kyc_status' => 'verified',
            ]
        );

        $tanvir = Customer::updateOrCreate(
            ['customer_code' => 'CUS-1003'],
            [
                'user_id' => $tanvirUser->id,
                'phone' => '+8801913-445566',
                'address' => 'Agrabad C/A, Chattogram',
                'nid_number' => '1993269100033',
                'date_of_birth' => '1993-11-05',
                'kyc_status' => 'pending',
            ]
        );

        $accArifurSav = Account::updateOrCreate(
            ['account_number' => 'BMS-10010001'],
            [
                'customer_id' => $arifur->id,
                'account_type' => 'savings',
                'balance' => 125500.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]
        );

        $accArifurChk = Account::updateOrCreate(
            ['account_number' => 'BMS-10010002'],
            [
                'customer_id' => $arifur->id,
                'account_type' => 'checking',
                'balance' => 34250.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]
        );

        $accFarhanaSav = Account::updateOrCreate(
            ['account_number' => 'BMS-10020001'],
            [
                'customer_id' => $farhana->id,
                'account_type' => 'savings',
                'balance' => 88400.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]
        );

        $accTanvirFd = Account::updateOrCreate(
            ['account_number' => 'BMS-10030001'],
            [
                'customer_id' => $tanvir->id,
                'account_type' => 'fixed_deposit',
                'balance' => 250000.00,
                'currency' => 'BDT',
                'status' => 'active',
            ]
        );

        if (Transaction::count() === 0) {
            Transaction::create([
                'reference_no' => 'TXN-20260001',
                'account_id' => $accArifurSav->id,
                'performed_by' => $staff->id,
                'type' => 'deposit',
                'amount' => 140000.00,
                'balance_before' => 0.00,
                'balance_after' => 140000.00,
                'description' => 'Initial savings deposit at Dhanmondi Branch',
                'status' => 'completed',
            ]);

            Transaction::create([
                'reference_no' => 'TXN-20260002',
                'account_id' => $accArifurSav->id,
                'performed_by' => $staff->id,
                'type' => 'withdrawal',
                'amount' => 4500.00,
                'balance_before' => 140000.00,
                'balance_after' => 135500.00,
                'description' => 'Counter cash withdrawal',
                'status' => 'completed',
            ]);

            Transaction::create([
                'reference_no' => 'TXN-20260003-OUT',
                'account_id' => $accArifurSav->id,
                'related_account_id' => $accFarhanaSav->id,
                'performed_by' => $arifurUser->id,
                'type' => 'transfer_out',
                'amount' => 10000.00,
                'balance_before' => 135500.00,
                'balance_after' => 125500.00,
                'description' => 'Transfer to BMS-10020001',
                'status' => 'completed',
            ]);

            Transaction::create([
                'reference_no' => 'TXN-20260003-IN',
                'account_id' => $accFarhanaSav->id,
                'related_account_id' => $accArifurSav->id,
                'performed_by' => $arifurUser->id,
                'type' => 'transfer_in',
                'amount' => 10000.00,
                'balance_before' => 78400.00,
                'balance_after' => 88400.00,
                'description' => 'Transfer from BMS-10010001',
                'status' => 'completed',
            ]);

            Transaction::create([
                'reference_no' => 'TXN-20260004',
                'account_id' => $accArifurChk->id,
                'performed_by' => $staff->id,
                'type' => 'deposit',
                'amount' => 34250.00,
                'balance_before' => 0.00,
                'balance_after' => 34250.00,
                'description' => 'Checking account opening deposit',
                'status' => 'completed',
            ]);
        }

        if (AuditLog::count() === 0) {
            AuditLog::create([
                'user_id' => $admin->id,
                'action' => 'system.seeded',
                'entity_type' => 'System',
                'entity_id' => null,
                'ip_address' => '127.0.0.1',
                'metadata' => ['note' => 'Initial BMS evaluation dataset seeded'],
            ]);

            AuditLog::create([
                'user_id' => $staff->id,
                'action' => 'account.opened',
                'entity_type' => 'Account',
                'entity_id' => $accArifurSav->id,
                'ip_address' => '127.0.0.1',
                'metadata' => ['account_number' => 'BMS-10010001'],
            ]);
        }
    }
}
