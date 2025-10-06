<?php

namespace App\Http\Controllers;

use App\Actions\Expense\DeleteExpenseAction;
use App\Actions\Expense\GetExpensesAction;
use App\Actions\Expense\StoreExpenseAction;
use App\Actions\Expense\UpdateExpenseAction;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function __construct(
        private GetExpensesAction $getExpensesAction,
        private StoreExpenseAction $storeExpenseAction,
        private UpdateExpenseAction $updateExpenseAction,
        private DeleteExpenseAction $deleteExpenseAction
    ) {}

    /**
     * Display a listing of expenses.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'date_from', 'date_to']);
        $expenses = $this->getExpensesAction->execute(Auth::user(), $filters);

        return view('expense.index', compact('expenses'));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create()
    {
        $categories = Auth::user()->categories()->where('type', 'expense')->get();
        $accounts = Auth::user()->accounts()->where('is_active', true)->get();
        return view('expense.create', compact('categories', 'accounts'));
    }

    /**
     * Store a newly created expense.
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

        $this->storeExpenseAction->execute(Auth::user(), $validated);

        return redirect()->route('expense.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    /**
     * Display the specified expense.
     */
    public function show(Expense $expense)
    {
        // Ensure user owns the expense
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        return view('expense.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Expense $expense)
    {
        // Ensure user owns the expense
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Auth::user()->categories()->where('type', 'expense')->get();
        $accounts = Auth::user()->accounts()->where('is_active', true)->get();
        return view('expense.edit', compact('expense', 'categories', 'accounts'));
    }

    /**
     * Update the specified expense.
     */
    public function update(Request $request, Expense $expense)
    {
        // Ensure user owns the expense
        if ($expense->user_id !== Auth::id()) {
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

        $this->updateExpenseAction->execute($expense, $validated);

        return redirect()->route('expense.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    /**
     * Remove the specified expense.
     */
    public function destroy(Expense $expense)
    {
        // Ensure user owns the expense
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteExpenseAction->execute($expense);

        return redirect()->route('expense.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }
}

