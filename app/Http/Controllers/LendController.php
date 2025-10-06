<?php

namespace App\Http\Controllers;

use App\Actions\Lend\DeleteLendAction;
use App\Actions\Lend\GetLendsAction;
use App\Actions\Lend\MarkLendAsReturnedAction;
use App\Actions\Lend\StoreLendAction;
use App\Actions\Lend\UpdateLendAction;
use App\Models\Lend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LendController extends Controller
{
    public function __construct(
        private GetLendsAction $getLendsAction,
        private StoreLendAction $storeLendAction,
        private UpdateLendAction $updateLendAction,
        private DeleteLendAction $deleteLendAction,
        private MarkLendAsReturnedAction $markLendAsReturnedAction
    ) {}

    /**
     * Display a listing of lends.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $lends = $this->getLendsAction->execute(Auth::user(), $filters);

        return view('lends.index', compact('lends'));
    }

    /**
     * Show the form for creating a new lend.
     */
    public function create()
    {
        return view('lends.create');
    }

    /**
     * Store a newly created lend.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'borrower' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'source' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->storeLendAction->execute(Auth::user(), $validated);

        return redirect()->route('lends.index')
            ->with('success', 'Piutang berhasil ditambahkan!');
    }

    /**
     * Display the specified lend.
     */
    public function show(Lend $lend)
    {
        // Ensure user owns the lend
        if ($lend->user_id !== Auth::id()) {
            abort(403);
        }

        return view('lends.show', compact('lend'));
    }

    /**
     * Show the form for editing the specified lend.
     */
    public function edit(Lend $lend)
    {
        // Ensure user owns the lend
        if ($lend->user_id !== Auth::id()) {
            abort(403);
        }

        return view('lends.edit', compact('lend'));
    }

    /**
     * Update the specified lend.
     */
    public function update(Request $request, Lend $lend)
    {
        // Ensure user owns the lend
        if ($lend->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'borrower' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'source' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'],
        ]);

        $this->updateLendAction->execute($lend, $validated);

        return redirect()->route('lends.index')
            ->with('success', 'Piutang berhasil diperbarui!');
    }

    /**
     * Mark the lend as returned.
     */
    public function markAsReturned(Lend $lend)
    {
        // Ensure user owns the lend
        if ($lend->user_id !== Auth::id()) {
            abort(403);
        }

        $this->markLendAsReturnedAction->execute($lend);

        return redirect()->route('lends.index')
            ->with('success', 'Piutang berhasil dikembalikan!');
    }

    /**
     * Remove the specified lend.
     */
    public function destroy(Lend $lend)
    {
        // Ensure user owns the lend
        if ($lend->user_id !== Auth::id()) {
            abort(403);
        }

        $this->deleteLendAction->execute($lend);

        return redirect()->route('lends.index')
            ->with('success', 'Piutang berhasil dihapus!');
    }
}

