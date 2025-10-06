<?php

namespace App\Http\Controllers;

use App\Actions\Auth\UpdateOnboardingAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function __construct(
        private UpdateOnboardingAction $updateOnboardingAction
    ) {}

    /**
     * Show the onboarding form.
     */
    public function index()
    {
        // Redirect to home if already completed onboarding
        if (Auth::user()->has_completed_onboarding) {
            return redirect()->route('home');
        }

        return view('onboarding.index');
    }

    /**
     * Handle onboarding submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'initial_balance' => ['required', 'numeric', 'min:0'],
            'main_account' => ['required', 'string', 'in:Bank,Cash'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'monthly_expense' => ['nullable', 'numeric', 'min:0'],
            'financial_goals' => ['nullable', 'array'],
        ]);

        $this->updateOnboardingAction->execute(Auth::user(), $validated);

        return redirect()->route('home')->with('success', 'Selamat datang! Akun Anda berhasil diatur.');
    }
}
