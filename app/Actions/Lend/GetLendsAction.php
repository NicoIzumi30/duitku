<?php

namespace App\Actions\Lend;

use App\Models\Lend;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetLendsAction
{
    /**
     * Execute the get lends action.
     *
     * @param User $user
     * @param array $filters
     * @return Collection
     */
    public function execute(User $user, array $filters = []): Collection
    {
        $query = Lend::where('user_id', $user->id);

        // Filter by search
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('borrower', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('date', 'desc')->get();
    }
}
