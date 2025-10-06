<?php

namespace App\Actions\Account;

use App\Models\Account;

class DeleteAccountAction
{
    /**
     * Execute the delete account action (soft delete by setting is_active = false).
     *
     * @param Account $account
     * @return Account
     */
    public function execute(Account $account): Account
    {
        $account->update(['is_active' => false]);

        return $account->fresh();
    }
}
