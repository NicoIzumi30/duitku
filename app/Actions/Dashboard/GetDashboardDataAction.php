<?php

namespace App\Actions\Dashboard;

use App\Models\User;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Debt;
use App\Models\Lend;
use Illuminate\Support\Carbon;

class GetDashboardDataAction
{
    /**
     * Execute the dashboard data retrieval.
     *
     * @param User $user
     * @return array
     */
    public function execute(User $user): array
    {
        // Calculate Bank balance (initial + incomes - expenses)
        $totalIncome = Income::where('user_id', $user->id)->sum('amount');
        $totalExpense = Expense::where('user_id', $user->id)->sum('amount');
        $bankBalance = $user->initial_balance + $totalIncome - $totalExpense;

        // Calculate total debts (ongoing only)
        $totalDebts = Debt::where('user_id', $user->id)
            ->where('status', 'ongoing')
            ->sum('amount');

        // Calculate total lends (ongoing only)
        $totalLends = Lend::where('user_id', $user->id)
            ->where('status', 'ongoing')
            ->sum('amount');

        // Get expense data for last 7 days
        $last7Days = $this->getExpenseDataForPeriod($user, 7, 'day');

        // Get expense data for last 12 months
        $last12Months = $this->getExpenseDataForPeriod($user, 12, 'month');

        return [
            'bank_balance' => $bankBalance,
            'cash_balance' => 0, // Placeholder for cash calculation
            'total_debts' => $totalDebts,
            'total_lends' => $totalLends,
            'expense_7_days' => $last7Days,
            'expense_12_months' => $last12Months,
            'recent_transactions' => $this->getRecentTransactions($user, 5),
        ];
    }

    /**
     * Get expense data for a specific period.
     *
     * @param User $user
     * @param int $count
     * @param string $period (day|month)
     * @return array
     */
    private function getExpenseDataForPeriod(User $user, int $count, string $period): array
    {
        $data = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $date = Carbon::now()->sub($period . 's', $i);

            if ($period === 'day') {
                $startDate = $date->copy()->startOfDay();
                $endDate = $date->copy()->endOfDay();
                $label = $date->format('D');
            } else {
                $startDate = $date->copy()->startOfMonth();
                $endDate = $date->copy()->endOfMonth();
                $label = $date->format('M');
            }

            $total = Expense::where('user_id', $user->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $data[] = [
                'label' => $label,
                'value' => (float) $total,
            ];
        }

        return $data;
    }

    /**
     * Get recent transactions (incomes and expenses combined).
     *
     * @param User $user
     * @param int $limit
     * @return array
     */
    private function getRecentTransactions(User $user, int $limit): array
    {
        $incomes = Income::where('user_id', $user->id)
            ->latest('date')
            ->limit($limit)
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'type' => 'income',
                'title' => $item->title,
                'amount' => $item->amount,
                'date' => $item->date,
            ]);

        $expenses = Expense::where('user_id', $user->id)
            ->latest('date')
            ->limit($limit)
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'type' => 'expense',
                'title' => $item->title,
                'amount' => $item->amount,
                'date' => $item->date,
            ]);

        return $incomes->merge($expenses)
            ->sortByDesc('date')
            ->take($limit)
            ->values()
            ->toArray();
    }
}
