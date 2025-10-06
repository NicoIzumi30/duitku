<?php

namespace App\Actions\Auth;

use App\Models\User;

class UpdateOnboardingAction
{
    /**
     * Execute the update onboarding action.
     *
     * @param User $user
     * @param array $data
     * @return User
     */
    public function execute(User $user, array $data): User
    {
        $user->update([
            'initial_balance' => $data['initial_balance'] ?? 0,
            'main_account' => $data['main_account'] ?? null,
            'monthly_income' => $data['monthly_income'] ?? null,
            'monthly_expense' => $data['monthly_expense'] ?? null,
            'financial_goals' => $data['financial_goals'] ?? null,
            'has_completed_onboarding' => true,
        ]);

        return $user->fresh();
    }
}
