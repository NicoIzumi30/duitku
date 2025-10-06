<?php

namespace App\Actions\Expense;

use App\Models\Account;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StoreExpenseAction
{
    /**
     * Execute the store expense action.
     *
     * @param User $user
     * @param array $data
     * @return Expense
     */
    public function execute(User $user, array $data): Expense
    {
        return DB::transaction(function () use ($user, $data) {
            // Create the expense
            $expense = Expense::create([
                'user_id' => $user->id,
                'category_id' => $data['category_id'] ?? null,
                'account_id' => $data['account_id'],
                'title' => $data['title'],
                'amount' => $data['amount'],
                'date' => $data['date'],
                'notes' => $data['notes'] ?? null,
                'photo' => $data['photo'] ?? null,
            ]);

            // Update account balance (decrement for expense)
            $account = Account::find($data['account_id']);
            $account->decrement('balance', $data['amount']);

            return $expense;
        });
    }
}
