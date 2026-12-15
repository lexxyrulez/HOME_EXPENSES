<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        return view('savings-goals.index', [
            'goals' => $request->user()->household->savingsGoals()
                ->withSum('savings', 'amount')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'integer', 'min:1', 'max:999999999999999'],
            'target_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $request->user()->household->savingsGoals()->create($validated);

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal added.');
    }

    public function edit(Request $request, SavingsGoal $savingsGoal): View
    {
        abort_unless($savingsGoal->household_id === $request->user()->household_id, 404);

        return view('savings-goals.edit', ['goal' => $savingsGoal]);
    }

    public function update(Request $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        abort_unless($savingsGoal->household_id === $request->user()->household_id, 404);

        // Past dates stay valid here so a goal whose target date has passed can still be corrected.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'integer', 'min:1', 'max:999999999999999'],
            'target_date' => ['nullable', 'date'],
        ]);

        $savingsGoal->update($validated);

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal updated.');
    }

    public function destroy(Request $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        abort_unless($savingsGoal->household_id === $request->user()->household_id, 404);

        $savingsGoal->delete();

        return redirect()->route('savings-goals.index')->with('status', 'Savings goal deleted. Its savings records were kept.');
    }
}
