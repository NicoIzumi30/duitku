<?php

namespace App\Actions\Expense;

use App\Models\Account;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class DeleteExpenseAction
{
    /**
     * Execute the delete expense action.
     *
     * @param Expense $expense
     * @return bool
     */
    public function execute(Expense $expense): bool
    {
        return DB::transaction(function () use ($expense) {
            // Increment account balance before deleting (refund)
            if ($expense->account_id) {
                $account = Account::find($expense->account_id);
                if ($account) {
                    $account->increment('balance', $expense->amount);
                }
            }

            return $expense->delete();
        });
    }
}
