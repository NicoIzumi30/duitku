<?php

namespace App\Actions\Debt;

use App\Models\Debt;

class MarkDebtAsPaidAction
{
    /**
     * Execute the mark debt as paid action.
     *
     * @param Debt $debt
     * @return Debt
     */
    public function execute(Debt $debt): Debt
    {
        $debt->update([
            'status' => 'paid',
        ]);

        return $debt->fresh();
    }
}
