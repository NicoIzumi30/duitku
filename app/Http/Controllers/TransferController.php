<?php

namespace App\Http\Controllers;

use App\Actions\Transfer\CreateTransferAction;
use App\Actions\Transfer\GetTransfersAction;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransferController extends Controller
{
    public function __construct(
        private GetTransfersAction $getTransfersAction,
        private CreateTransferAction $createTransferAction
    ) {}

    /**
     * Display a listing of transfers.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'from_account_id', 'to_account_id']);
        $transfers = $this->getTransfersAction->execute(Auth::user(), $filters);

        return view('transfers.index', compact('transfers'));
    }

    /**
     * Show the form for creating a new transfer.
     */
    public function create()
    {
        // Get only active accounts for the user
        $accounts = Auth::user()->accounts()->where('is_active', true)->get();

        return view('transfers.create', compact('accounts'));
    }

    /**
     * Store a newly created transfer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => ['required', 'exists:accounts,id'],
            'to_account_id' => ['required', 'exists:accounts,id', 'different:from_account_id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'admin_fee' => ['nullable', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'to_account_id.different' => 'Akun tujuan harus berbeda dengan akun sumber.',
            'amount.min' => 'Jumlah transfer minimal Rp 1.',
        ]);

        try {
            $this->createTransferAction->execute(Auth::user(), $validated);

            return redirect()->route('transfers.index')
                ->with('success', 'Transfer berhasil dilakukan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified transfer.
     */
    public function show(Transfer $transfer)
    {
        // Ensure user owns the transfer
        if ($transfer->user_id !== Auth::id()) {
            abort(403);
        }

        $transfer->load(['fromAccount', 'toAccount']);

        return view('transfers.show', compact('transfer'));
    }
}
