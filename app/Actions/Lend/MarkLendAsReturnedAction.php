<?php

namespace App\Actions\Lend;

use App\Models\Lend;

class MarkLendAsReturnedAction
{
    /**
     * Execute the mark lend as returned action.
     *
     * @param Lend $lend
     * @return Lend
     */
    public function execute(Lend $lend): Lend
    {
        $lend->update([
            'status' => 'returned',
        ]);

        return $lend->fresh();
    }
}
