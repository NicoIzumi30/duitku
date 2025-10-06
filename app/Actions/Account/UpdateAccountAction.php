<?php

namespace App\Actions\Account;

use App\Models\Account;

class UpdateAccountAction
{
    /**
     * Execute the update account action.
     *
     * @param Account $account
     * @param array $data
     * @return Account
     */
    public function execute(Account $account, array $data): Account
    {
        $account->update([
            'name' => $data['name'],
            'type' => $data['type'],
            'balance' => $data['balance'],
            'color' => $data['color'] ?? $account->color,
            'is_active' => $data['is_active'] ?? $account->is_active,
        ]);

        return $account->fresh();
    }
}
