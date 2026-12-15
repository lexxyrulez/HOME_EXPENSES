<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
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

        $members = $household->users()->orderBy('name')->get(['id', 'name', 'email']);
        $period = $request->query('period') === 'all' ? 'all' : 'month';

        return view('dashboard', [
            'household' => $household,
            'monthlyIncome' => $monthlyTransactions['income'] ?? 0,
            'monthlyExpenses' => $monthlyTransactions['expense'] ?? 0,
            'monthlySavings' => $monthlyTransactions['saving'] ?? 0,
            'allTimeSavings' => $household->transactions()->where('type', 'saving')->sum('amount'),
            'recentTransactions' => $household->transactions()
                ->with(['category', 'user', 'member', 'savingsGoal'])
                ->latest('occurred_on')
                ->latest('id')
                ->limit(8)
                ->get(),
            'goals' => $household->savingsGoals()->withSum('savings', 'amount')->latest()->limit(3)->get(),
            'members' => $members,
            'period' => $period,
            'memberTotals' => $this->memberTotals($household, $members, $period),
        ]);
    }

    /**
     * Totals for each member, followed by the family's shared totals.
     *
     * @param  Collection<int, User>  $members
     * @return list<array{name: string, income: float, expense: float, saving: float, isFamily: bool}>
     */
    private function memberTotals(Household $household, Collection $members, string $period): array
    {
        $totals = $household->transactions()
            ->when($period === 'month', fn ($query) => $query->whereBetween('occurred_on', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ]))
            ->selectRaw('member_id, type, SUM(amount) as total')
            ->groupBy('member_id', 'type')
            ->get();

        $row = function (?int $memberId, string $name) use ($totals): array {
            $amounts = $totals->where('member_id', '===', $memberId)->pluck('total', 'type');

            return [
                'name' => $name,
                'income' => (float) ($amounts['income'] ?? 0),
                'expense' => (float) ($amounts['expense'] ?? 0),
                'saving' => (float) ($amounts['saving'] ?? 0),
                'isFamily' => $memberId === null,
            ];
        };

        return [
            ...$members->map(fn (User $member) => $row($member->id, $member->name))->values()->all(),
            $row(null, 'Family (shared)'),
        ];
    }
}
