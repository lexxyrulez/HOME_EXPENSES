<?php

namespace App\Http\Controllers;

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
}
