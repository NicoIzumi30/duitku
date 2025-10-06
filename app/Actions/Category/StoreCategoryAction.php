<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Models\User;

class StoreCategoryAction
{
    /**
     * Execute the store category action.
     *
     * @param User $user
     * @param array $data
     * @return Category
     */
    public function execute(User $user, array $data): Category
    {
        return Category::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'color' => $data['color'] ?? '#3b82f6',
            'type' => $data['type'],
        ]);
    }
}
