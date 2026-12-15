<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $household = $request->user()->household;
        $month = now()->startOfMonth();
        $monthlyTransactions = $household->transactions()
            ->whereBetween('occurred_on', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('dashboard', [
            'household' => $household,
            'monthlyIncome' => $monthlyTransactions['income'] ?? 0,
            'monthlyExpenses' => $monthlyTransactions['expense'] ?? 0,
            'monthlySavings' => $monthlyTransactions['saving'] ?? 0,
            'allTimeSavings' => $household->transactions()->where('type', 'saving')->sum('amount'),
            'recentTransactions' => $household->transactions()
                ->with(['category', 'user', 'savingsGoal'])
                ->latest('occurred_on')
                ->latest('id')
                ->limit(8)
                ->get(),
            'goals' => $household->savingsGoals()->withSum('savings', 'amount')->latest()->limit(3)->get(),
            'members' => $household->users()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }
}
