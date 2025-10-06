<?php

namespace App\Actions\Debt;

use App\Models\Debt;

class DeleteDebtAction
{
    /**
     * Execute the delete debt action.
     *
     * @param Debt $debt
     * @return bool
     */
    public function execute(Debt $debt): bool
    {
        return $debt->delete();
    }
}
