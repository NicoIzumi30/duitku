<?php

namespace App\Actions\Lend;

use App\Models\Lend;

class UpdateLendAction
{
    /**
     * Execute the update lend action.
     *
     * @param Lend $lend
     * @param array $data
     * @return Lend
     */
    public function execute(Lend $lend, array $data): Lend
    {
        $lend->update([
            'name' => $data['name'] ?? $lend->name,
            'amount' => $data['amount'] ?? $lend->amount,
            'borrower' => $data['borrower'] ?? $lend->borrower,
            'date' => $data['date'] ?? $lend->date,
            'source' => $data['source'] ?? $lend->source,
            'notes' => $data['notes'] ?? $lend->notes,
            'photo' => $data['photo'] ?? $lend->photo,
        ]);

        return $lend->fresh();
    }
}
