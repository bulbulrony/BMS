<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AuditLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class BankingService
{
    public function deposit(Account $account, float $amount, User $actor, ?string $description = null, ?string $ip = null): Transaction
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Deposit amount must be greater than zero.');
        }

        return DB::transaction(function () use ($account, $amount, $actor, $description, $ip): Transaction {
            /** @var Account $locked */
            $locked = Account::whereKey($account->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'active') {
                throw new InvalidArgumentException('Target account is not active.');
            }

            $before = (float) $locked->balance;
            $after = round($before + $amount, 2);

            $locked->update(['balance' => $after]);

            $txn = Transaction::create([
                'reference_no' => $this->generateReference('DEP'),
                'account_id' => $locked->id,
                'performed_by' => $actor->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description ?: 'Cash deposit',
                'status' => 'completed',
            ]);

            $this->recordAudit($actor->id, 'transaction.deposit', 'Account', $locked->id, $ip, [
                'reference_no' => $txn->reference_no,
                'account_number' => $locked->account_number,
                'amount' => $amount,
                'balance_after' => $after,
            ]);

            return $txn;
        });
    }

    public function withdraw(Account $account, float $amount, User $actor, ?string $description = null, ?string $ip = null): Transaction
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Withdrawal amount must be greater than zero.');
        }

        return DB::transaction(function () use ($account, $amount, $actor, $description, $ip): Transaction {
            /** @var Account $locked */
            $locked = Account::whereKey($account->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'active') {
                throw new InvalidArgumentException('Account is not active.');
            }

            $before = (float) $locked->balance;
            if ($before < $amount) {
                throw new InvalidArgumentException('Insufficient account balance.');
            }

            $after = round($before - $amount, 2);
            $locked->update(['balance' => $after]);

            $txn = Transaction::create([
                'reference_no' => $this->generateReference('WDR'),
                'account_id' => $locked->id,
                'performed_by' => $actor->id,
                'type' => 'withdrawal',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description ?: 'Cash withdrawal',
                'status' => 'completed',
            ]);

            $this->recordAudit($actor->id, 'transaction.withdrawal', 'Account', $locked->id, $ip, [
                'reference_no' => $txn->reference_no,
                'account_number' => $locked->account_number,
                'amount' => $amount,
                'balance_after' => $after,
            ]);

            return $txn;
        });
    }

    /**
     * @return array{out: Transaction, in: Transaction}
     */
    public function transfer(Account $from, Account $to, float $amount, User $actor, ?string $description = null, ?string $ip = null): array
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Transfer amount must be greater than zero.');
        }

        if ($from->id === $to->id) {
            throw new InvalidArgumentException('Source and destination accounts cannot be the same.');
        }

        return DB::transaction(function () use ($from, $to, $amount, $actor, $description, $ip): array {
            // Lock in deterministic ID order to prevent deadlocks
            $ids = [$from->id, $to->id];
            sort($ids);
            $lockedAccounts = Account::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            /** @var Account $source */
            $source = $lockedAccounts->get($from->id);
            /** @var Account $destination */
            $destination = $lockedAccounts->get($to->id);

            if (! $source || ! $destination) {
                throw new InvalidArgumentException('One or both accounts could not be found.');
            }

            if ($source->status !== 'active' || $destination->status !== 'active') {
                throw new InvalidArgumentException('Both source and destination accounts must be active.');
            }

            $sourceBefore = (float) $source->balance;
            if ($sourceBefore < $amount) {
                throw new InvalidArgumentException('Insufficient funds in source account.');
            }

            $sourceAfter = round($sourceBefore - $amount, 2);
            $destBefore = (float) $destination->balance;
            $destAfter = round($destBefore + $amount, 2);

            $source->update(['balance' => $sourceAfter]);
            $destination->update(['balance' => $destAfter]);

            $baseRef = $this->generateReference('TRF');

            $outTxn = Transaction::create([
                'reference_no' => $baseRef.'-OUT',
                'account_id' => $source->id,
                'related_account_id' => $destination->id,
                'performed_by' => $actor->id,
                'type' => 'transfer_out',
                'amount' => $amount,
                'balance_before' => $sourceBefore,
                'balance_after' => $sourceAfter,
                'description' => $description ?: 'Transfer to '.$destination->account_number,
                'status' => 'completed',
            ]);

            $inTxn = Transaction::create([
                'reference_no' => $baseRef.'-IN',
                'account_id' => $destination->id,
                'related_account_id' => $source->id,
                'performed_by' => $actor->id,
                'type' => 'transfer_in',
                'amount' => $amount,
                'balance_before' => $destBefore,
                'balance_after' => $destAfter,
                'description' => $description ?: 'Transfer from '.$source->account_number,
                'status' => 'completed',
            ]);

            $this->recordAudit($actor->id, 'transaction.transfer', 'Account', $source->id, $ip, [
                'reference_no' => $baseRef,
                'from_account' => $source->account_number,
                'to_account' => $destination->account_number,
                'amount' => $amount,
            ]);

            return ['out' => $outTxn, 'in' => $inTxn];
        });
    }

    public function recordAudit(?int $userId, string $action, string $entityType, ?int $entityId, ?string $ip = null, array $metadata = []): AuditLog
    {
        return AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'ip_address' => $ip,
            'metadata' => $metadata,
        ]);
    }

    private function generateReference(string $prefix): string
    {
        return $prefix.'-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));
    }
}
