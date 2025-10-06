<?php

namespace App\Actions\Income;

use App\Models\Account;
use App\Models\Income;
use Illuminate\Support\Facades\DB;

class DeleteIncomeAction
{
    /**
     * Execute the delete income action.
     *
     * @param Income $income
     * @return bool
     */
    public function execute(Income $income): bool
    {
        return DB::transaction(function () use ($income) {
            // Decrement account balance before deleting
            if ($income->account_id) {
                $account = Account::find($income->account_id);
                if ($account) {
                    $account->decrement('balance', $income->amount);
                }
            }

            return $income->delete();
        });
    }
}
