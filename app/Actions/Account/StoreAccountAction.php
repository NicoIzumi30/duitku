<?php

namespace App\Actions\Account;

use App\Models\Account;
use App\Models\User;

class StoreAccountAction
{
    /**
     * Execute the store account action.
     *
     * @param User $user
     * @param array $data
     * @return Account
     */
    public function execute(User $user, array $data): Account
    {
        return Account::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'type' => $data['type'],
            'balance' => $data['balance'] ?? 0,
            'color' => $data['color'] ?? '#3b82f6',
            'is_active' => $data['is_active'] ?? true,
        ]);
    }
}
