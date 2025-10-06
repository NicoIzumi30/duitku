<?php

namespace App\Http\Controllers;

use App\Actions\Debt\DeleteDebtAction;
use App\Actions\Debt\GetDebtsAction;
use App\Actions\Debt\MarkDebtAsPaidAction;
use App\Actions\Debt\StoreDebtAction;
use App\Actions\Debt\UpdateDebtAction;
use App\Models\Account;
use App\Models\Debt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DebtController extends Controller
{
    public function __construct(
        private GetDebtsAction $getDebtsAction,
        private StoreDebtAction $storeDebtAction,
        private UpdateDebtAction $updateDebtAction,
        private DeleteDebtAction $deleteDebtAction,
        private MarkDebtAsPaidAction $markDebtAsPaidAction
    ) {}

    /**
     * Display a listing of debts.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $debts = $this->getDebtsAction->execute(Auth::user(), $filters);

        return view('debts.index', compact('debts'));
    }

    /**
     * Show the form for creating a new debt.
     */
    public function create()
    {
        $accounts = Account::where('user_id', Auth::id())->get();
        return view('debts.create', compact('accounts'));
    }

    /**
     * Store a newly created debt.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'creditor' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after:date'],
            'account_id' => ['nullable', 'uuid', 'exists:accounts,id'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->storeDebtAction->execute(Auth::user(), $validated);

        return redirect()->route('debts.index')
            ->with('success', 'Hutang berhasil ditambahkan!');
    }

    /**
     * Display the specified debt.
     */
    public function show(Debt $debt)
    {
        // Ensure user owns the debt
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        return view('debts.show', compact('debt'));
    }

    /**
     * Show the form for editing the specified debt.
     */
    public function edit(Debt $debt)
    {
        // Ensure user owns the debt
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        $accounts = Account::where('user_id', Auth::id())->get();
        return view('debts.edit', compact('debt', 'accounts'));
    }

    /**
     * Update the specified debt.
     */
    public function update(Request $request, Debt $debt)
    {
        // Ensure user owns the debt
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'creditor' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after:date'],
            'account_id' => ['nullable', 'uuid', 'exists:accounts,id'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->updateDebtAction->execute($debt, $validated);

        return redirect()->route('debts.index')
            ->with('success', 'Hutang berhasil diperbarui!');
    }

    /**
     * Mark the debt as paid.
     */
    public function markAsPaid(Debt $debt)
    {
        // Ensure user owns the debt
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        $this->markDebtAsPaidAction->execute($debt);

        return redirect()->route('debts.index')
            ->with('success', 'Hutang berhasil dilunasi!');
    }

    /**
     * Remove the specified debt.
     */
    public function destroy(Debt $debt)
    {
        // Ensure user owns the debt
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteDebtAction->execute($debt);

        return redirect()->route('debts.index')
            ->with('success', 'Hutang berhasil dihapus!');
    }
}

