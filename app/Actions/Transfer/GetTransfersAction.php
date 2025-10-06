<?php

namespace App\Actions\Transfer;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetTransfersAction
{
    /**
     * Execute the get transfers action.
     *
     * @param User $user
     * @param array $filters
     * @return Collection
     */
    public function execute(User $user, array $filters = []): Collection
    {
        $query = Transfer::with(['fromAccount', 'toAccount'])
            ->where('user_id', $user->id);

        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('date', '<=', $filters['date_to']);
        }

        // Filter by from account
        if (!empty($filters['from_account_id'])) {
            $query->where('from_account_id', $filters['from_account_id']);
        }

        // Filter by to account
        if (!empty($filters['to_account_id'])) {
            $query->where('to_account_id', $filters['to_account_id']);
        }

        return $query->orderBy('date', 'desc')->get();
    }
}
