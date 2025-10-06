<?php

namespace App\Http\Controllers;

use App\Actions\Income\DeleteIncomeAction;
use App\Actions\Income\GetIncomesAction;
use App\Actions\Income\StoreIncomeAction;
use App\Actions\Income\UpdateIncomeAction;
use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    public function __construct(
        private GetIncomesAction $getIncomesAction,
        private StoreIncomeAction $storeIncomeAction,
        private UpdateIncomeAction $updateIncomeAction,
        private DeleteIncomeAction $deleteIncomeAction
    ) {}

    /**
     * Display a listing of incomes.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'date_from', 'date_to']);
        $incomes = $this->getIncomesAction->execute(Auth::user(), $filters);

        return view('income.index', compact('incomes'));
    }

    /**
     * Show the form for creating a new income.
     */
    public function create()
    {
        $categories = Auth::user()->categories()->where('type', 'income')->get();
        $accounts = Auth::user()->accounts()->where('is_active', true)->get();
        return view('income.create', compact('categories', 'accounts'));
    }

    /**
     * Store a newly created income.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'account_id' => ['required', 'exists:accounts,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->storeIncomeAction->execute(Auth::user(), $validated);

        return redirect()->route('income.index')
            ->with('success', 'Pemasukan berhasil ditambahkan!');
    }

    /**
     * Display the specified income.
     */
    public function show(Income $income)
    {
        // Ensure user owns the income
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        return view('income.show', compact('income'));
    }

    /**
     * Show the form for editing the specified income.
     */
    public function edit(Income $income)
    {
        // Ensure user owns the income
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Auth::user()->categories()->where('type', 'income')->get();
        $accounts = Auth::user()->accounts()->where('is_active', true)->get();
        return view('income.edit', compact('income', 'categories', 'accounts'));
    }

    /**
     * Update the specified income.
     */
    public function update(Request $request, Income $income)
    {
        // Ensure user owns the income
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'account_id' => ['required', 'exists:accounts,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->updateIncomeAction->execute($income, $validated);

        return redirect()->route('income.index')
            ->with('success', 'Pemasukan berhasil diperbarui!');
    }

    /**
     * Remove the specified income.
     */
    public function destroy(Income $income)
    {
        // Ensure user owns the income
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteIncomeAction->execute($income);

        return redirect()->route('income.index')
            ->with('success', 'Pemasukan berhasil dihapus!');
    }
}

