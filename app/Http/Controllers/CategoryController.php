<?php

namespace App\Http\Controllers;

use App\Actions\Category\GetCategoriesAction;
use App\Actions\Category\StoreCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function __construct(
        private GetCategoriesAction $getCategoriesAction,
        private StoreCategoryAction $storeCategoryAction,
        private UpdateCategoryAction $updateCategoryAction
    ) {}

    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $type = $request->query('type'); // Filter by type if provided

        $categories = $this->getCategoriesAction->execute(Auth::user(), $type);

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:income,expense'],
        ]);

        $this->storeCategoryAction->execute(Auth::user(), $validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dibuat!');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        // Ensure user owns the category
        if ($category->user_id !== Auth::id()) {
            abort(403);
        }

        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category)
    {
        // Ensure user owns the category
        if ($category->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:income,expense'],
        ]);

        $this->updateCategoryAction->execute($category, $validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }
}

