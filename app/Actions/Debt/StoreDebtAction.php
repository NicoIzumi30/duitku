<?php

namespace App\Actions\Debt;

use App\Models\Debt;
use App\Models\User;

class StoreDebtAction
{
    /**
     * Execute the store debt action.
     *
     * @param User $user
     * @param array $data
     * @return Debt
     */
    public function execute(User $user, array $data): Debt
    {
        return Debt::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'amount' => $data['amount'],
            'creditor' => $data['creditor'],
            'date' => $data['date'],
            'due_date' => $data['due_date'] ?? null,
            'source' => $data['source'] ?? null,
            'status' => 'ongoing',
            'notes' => $data['notes'] ?? null,
            'photo' => $data['photo'] ?? null,
        ]);
    }
}
