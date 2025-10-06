<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetCategoriesAction
{
    /**
     * Execute the get categories action.
     *
     * @param User $user
     * @param string|null $type Filter by type (income|expense)
     * @return Collection
     */
    public function execute(User $user, ?string $type = null): Collection
    {
        $query = Category::where('user_id', $user->id);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->orderBy('name')->get();
    }
}
