<?php

namespace App\Actions\Income;

use App\Models\Account;
use App\Models\Income;
use Illuminate\Support\Facades\DB;

class UpdateIncomeAction
{
    /**
     * Execute the update income action.
     *
     * @param Income $income
     * @param array $data
     * @return Income
     */
    public function execute(Income $income, array $data): Income
    {
        return DB::transaction(function () use ($income, $data) {
            $oldAccountId = $income->account_id;
            $oldAmount = $income->amount;
            $newAccountId = $data['account_id'] ?? $income->account_id;
            $newAmount = $data['amount'] ?? $income->amount;

            // Update the income
            $income->update([
                'category_id' => $data['category_id'] ?? $income->category_id,
                'account_id' => $newAccountId,
                'title' => $data['title'] ?? $income->title,
                'amount' => $newAmount,
                'date' => $data['date'] ?? $income->date,
                'notes' => $data['notes'] ?? $income->notes,
                'photo' => $data['photo'] ?? $income->photo,
            ]);

            // Handle account balance updates
            if ($oldAccountId != $newAccountId) {
                // Account changed: decrement old account, increment new account
                $oldAccount = Account::find($oldAccountId);
                if ($oldAccount) {
                    $oldAccount->decrement('balance', $oldAmount);
                }

                $newAccount = Account::find($newAccountId);
                $newAccount->increment('balance', $newAmount);
            } elseif ($oldAmount != $newAmount) {
                // Same account but amount changed
                $account = Account::find($newAccountId);
                $difference = $newAmount - $oldAmount;
                if ($difference > 0) {
                    $account->increment('balance', $difference);
                } else {
                    $account->decrement('balance', abs($difference));
                }
            }

            return $income->fresh();
        });
    }
}
