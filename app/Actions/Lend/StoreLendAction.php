<?php

namespace App\Actions\Lend;

use App\Models\Lend;
use App\Models\User;

class StoreLendAction
{
    /**
     * Execute the store lend action.
     *
     * @param User $user
     * @param array $data
     * @return Lend
     */
    public function execute(User $user, array $data): Lend
    {
        return Lend::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'amount' => $data['amount'],
            'borrower' => $data['borrower'],
            'date' => $data['date'],
            'source' => $data['source'] ?? null,
            'status' => 'ongoing',
            'notes' => $data['notes'] ?? null,
            'photo' => $data['photo'] ?? null,
        ]);
    }
}
