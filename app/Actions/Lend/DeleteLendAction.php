<?php

namespace App\Actions\Lend;

use App\Models\Lend;

class DeleteLendAction
{
    /**
     * Execute the delete lend action.
     *
     * @param Lend $lend
     * @return bool
     */
    public function execute(Lend $lend): bool
    {
        return $lend->delete();
    }
}
