<?php

namespace App\Actions\Transfer;

use App\Models\Account;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateTransferAction
{
    /**
     * Execute the create transfer action.
     * This will create a transfer and update both account balances in a database transaction.
     *
     * @param User $user
     * @param array $data
     * @return Transfer
     * @throws \Exception
     */
    public function execute(User $user, array $data): Transfer
    {
        return DB::transaction(function () use ($user, $data) {
            // Get both accounts
            $fromAccount = Account::where('id', $data['from_account_id'])
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $toAccount = Account::where('id', $data['to_account_id'])
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Calculate total amount to deduct (amount + admin fee)
            $totalDeduction = $data['amount'] + ($data['admin_fee'] ?? 0);

            // Check if from_account has sufficient balance
            if ($fromAccount->balance < $totalDeduction) {
                throw new \Exception('Insufficient balance in source account. Available: Rp ' . number_format($fromAccount->balance, 0, ',', '.') . ', Required: Rp ' . number_format($totalDeduction, 0, ',', '.'));
            }

            // Update balances
            $fromAccount->decrement('balance', $totalDeduction);
            $toAccount->increment('balance', $data['amount']);

            // Create transfer record
            return Transfer::create([
                'user_id' => $user->id,
                'from_account_id' => $data['from_account_id'],
                'to_account_id' => $data['to_account_id'],
                'amount' => $data['amount'],
                'admin_fee' => $data['admin_fee'] ?? 0,
                'date' => $data['date'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
