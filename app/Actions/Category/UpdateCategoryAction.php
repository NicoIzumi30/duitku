<?php

namespace App\Actions\Category;

use App\Models\Category;

class UpdateCategoryAction
{
    /**
     * Execute the update category action.
     *
     * @param Category $category
     * @param array $data
     * @return Category
     */
    public function execute(Category $category, array $data): Category
    {
        $category->update([
            'name' => $data['name'] ?? $category->name,
            'color' => $data['color'] ?? $category->color,
            'type' => $data['type'] ?? $category->type,
        ]);

        return $category->fresh();
    }
}
