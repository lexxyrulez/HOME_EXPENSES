<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $household = $request->user()->household;
        $month = now();
        $monthlyTransactions = $household->transactions()
            ->whereMonth('occurred_on', $month->month)
            ->whereYear('occurred_on', $month->year);

        return view('dashboard', [
            'household' => $household,
            'monthlyExpenses' => (clone $monthlyTransactions)->where('type', 'expense')->sum('amount'),
            'monthlySavings' => (clone $monthlyTransactions)->where('type', 'saving')->sum('amount'),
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
