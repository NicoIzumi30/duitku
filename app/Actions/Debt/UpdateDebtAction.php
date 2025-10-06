<?php

namespace App\Actions\Debt;

use App\Models\Debt;

class UpdateDebtAction
{
    /**
     * Execute the update debt action.
     *
     * @param Debt $debt
     * @param array $data
     * @return Debt
     */
    public function execute(Debt $debt, array $data): Debt
    {
        $debt->update([
            'name' => $data['name'] ?? $debt->name,
            'amount' => $data['amount'] ?? $debt->amount,
            'creditor' => $data['creditor'] ?? $debt->creditor,
            'date' => $data['date'] ?? $debt->date,
            'due_date' => $data['due_date'] ?? $debt->due_date,
            'source' => $data['source'] ?? $debt->source,
            'notes' => $data['notes'] ?? $debt->notes,
            'photo' => $data['photo'] ?? $debt->photo,
        ]);

        return $debt->fresh();
    }
}
