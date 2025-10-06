<?php

namespace App\Actions\Expense;

use App\Models\Account;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class UpdateExpenseAction
{
    /**
     * Execute the update expense action.
     *
     * @param Expense $expense
     * @param array $data
     * @return Expense
     */
    public function execute(Expense $expense, array $data): Expense
    {
        return DB::transaction(function () use ($expense, $data) {
            $oldAccountId = $expense->account_id;
            $oldAmount = $expense->amount;
            $newAccountId = $data['account_id'] ?? $expense->account_id;
            $newAmount = $data['amount'] ?? $expense->amount;

            // Update the expense
            $expense->update([
                'category_id' => $data['category_id'] ?? $expense->category_id,
                'account_id' => $newAccountId,
                'title' => $data['title'] ?? $expense->title,
                'amount' => $newAmount,
                'date' => $data['date'] ?? $expense->date,
                'notes' => $data['notes'] ?? $expense->notes,
                'photo' => $data['photo'] ?? $expense->photo,
            ]);

            // Handle account balance updates
            if ($oldAccountId != $newAccountId) {
                // Account changed: increment old account (refund), decrement new account
                $oldAccount = Account::find($oldAccountId);
                if ($oldAccount) {
                    $oldAccount->increment('balance', $oldAmount);
                }

                $newAccount = Account::find($newAccountId);
                $newAccount->decrement('balance', $newAmount);
            } elseif ($oldAmount != $newAmount) {
                // Same account but amount changed
                $account = Account::find($newAccountId);
                $difference = $newAmount - $oldAmount;
                if ($difference > 0) {
                    // Expense increased, decrement more
                    $account->decrement('balance', $difference);
                } else {
                    // Expense decreased, refund the difference
                    $account->increment('balance', abs($difference));
                }
            }

            return $expense->fresh();
        });
    }
}
