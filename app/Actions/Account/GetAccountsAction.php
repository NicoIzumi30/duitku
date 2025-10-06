<?php

namespace App\Actions\Account;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetAccountsAction
{
    /**
     * Execute the get accounts action.
     *
     * @param User $user
     * @param array $filters
     * @return Collection
     */
    public function execute(User $user, array $filters = []): Collection
    {
        $query = Account::where('user_id', $user->id);

        // Filter by search
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('account_number', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Filter by type
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        // Filter by active status
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
