<?php

namespace App\Actions\Income;

use App\Models\Income;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetIncomesAction
{
    /**
     * Execute the get incomes action.
     *
     * @param User $user
     * @param array $filters
     * @return Collection
     */
    public function execute(User $user, array $filters = []): Collection
    {
        $query = Income::with('category')
            ->where('user_id', $user->id);

        // Filter by search
        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        // Filter by category
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('date', '<=', $filters['date_to']);
        }

        return $query->orderBy('date', 'desc')->get();
    }
}
