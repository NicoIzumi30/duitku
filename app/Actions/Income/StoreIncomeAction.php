<?php

namespace App\Actions\Income;

use App\Models\Account;
use App\Models\Income;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StoreIncomeAction
{
    /**
     * Execute the store income action.
     *
     * @param User $user
     * @param array $data
     * @return Income
     */
    public function execute(User $user, array $data): Income
    {
        return DB::transaction(function () use ($user, $data) {
            // Create the income
            $income = Income::create([
                'user_id' => $user->id,
                'category_id' => $data['category_id'] ?? null,
                'account_id' => $data['account_id'],
                'title' => $data['title'],
                'amount' => $data['amount'],
                'date' => $data['date'],
                'notes' => $data['notes'] ?? null,
                'photo' => $data['photo'] ?? null,
            ]);

            // Update account balance (increment for income)
            $account = Account::find($data['account_id']);
            $account->increment('balance', $data['amount']);

            return $income;
        });
    }
}
