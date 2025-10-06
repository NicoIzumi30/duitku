<?php

namespace App\Actions\Debt;

use App\Models\Debt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetDebtsAction
{
    /**
     * Execute the get debts action.
     *
     * @param User $user
     * @param array $filters
     * @return Collection
     */
    public function execute(User $user, array $filters = []): Collection
    {
        $query = Debt::where('user_id', $user->id);

        // Filter by search
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('creditor', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('date', 'desc')->get();
    }
}
