<?php

namespace App\Http\Controllers;

use App\Actions\Account\DeleteAccountAction;
use App\Actions\Account\GetAccountsAction;
use App\Actions\Account\StoreAccountAction;
use App\Actions\Account\UpdateAccountAction;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function __construct(
        private GetAccountsAction $getAccountsAction,
        private StoreAccountAction $storeAccountAction,
        private UpdateAccountAction $updateAccountAction,
        private DeleteAccountAction $deleteAccountAction
    ) {}

    /**
     * Display a listing of accounts.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'type', 'is_active']);
        $accounts = $this->getAccountsAction->execute(Auth::user(), $filters);

        // Calculate total balance
        $totalBalance = $accounts->where('is_active', true)->sum('balance');

        return view('accounts.index', compact('accounts', 'totalBalance'));
    }

    /**
     * Show the form for creating a new account.
     */
    public function create()
    {
        return view('accounts.create');
    }

    /**
     * Store a newly created account.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:bank,cash,e-wallet'],
            'balance' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->storeAccountAction->execute(Auth::user(), $validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil dibuat!');
    }

    /**
     * Show the form for editing the specified account.
     */
    public function edit(Account $account)
    {
        // Ensure user owns the account
        if ($account->user_id !== Auth::id()) {
            abort(403);
        }

        return view('accounts.edit', compact('account'));
    }

    /**
     * Update the specified account.
     */
    public function update(Request $request, Account $account)
    {
        // Ensure user owns the account
        if ($account->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:bank,cash,e-wallet'],
            'balance' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->updateAccountAction->execute($account, $validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil diperbarui!');
    }

    /**
     * Remove the specified account (soft delete by setting is_active = false).
     */
    public function destroy(Account $account)
    {
        // Ensure user owns the account
        if ($account->user_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteAccountAction->execute($account);

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil dinonaktifkan!');
    }
}
