<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $household = $request->user()->household;
        $type = $request->query('type');

        abort_if($type !== null && ! in_array($type, ['income', 'expense', 'saving'], true), 404);

        return view('transactions.index', [
            'transactions' => $household->transactions()
                ->with(['category', 'user', 'member', 'savingsGoal'])
                ->when($type, fn ($query) => $query->where('type', $type))
                ->latest('occurred_on')
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'categories' => $household->categories()->orderBy('type')->orderBy('name')->get(),
            'goals' => $household->savingsGoals()->orderBy('name')->get(),
            'members' => $household->users()->orderBy('name')->get(['id', 'name']),
            'filter' => $type,
            'type' => $type ?? 'expense',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $household = $request->user()->household;
        $validated = $this->validateTransaction($request, $household);

        $household->transactions()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('transactions.index', ['type' => $validated['type']])
            ->with('status', ucfirst($validated['type']).' recorded.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $household = $request->user()->household;
        abort_unless($transaction->household_id === $household->id, 404);

        $type = $request->query('type', $transaction->type);
        abort_unless(in_array($type, ['income', 'expense', 'saving'], true), 404);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'members' => $household->users()->orderBy('name')->get(['id', 'name']),
            'categories' => $household->categories()->where('type', $type)->orderBy('name')->get(),
            'goals' => $household->savingsGoals()->orderBy('name')->get(),
            'type' => $type,
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $household = $request->user()->household;
        abort_unless($transaction->household_id === $household->id, 404);

        $validated = $this->validateTransaction($request, $household);

        $transaction->update([
            ...$validated,
            'member_id' => $validated['member_id'] ?? null,
            'savings_goal_id' => $validated['savings_goal_id'] ?? null,
        ]);

        return redirect()->route('transactions.index', ['type' => $validated['type']])->with('status', 'Record updated.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->household_id === $request->user()->household_id, 404);

        $type = $transaction->type;
        $transaction->delete();

        return redirect()->route('transactions.index', ['type' => $type])->with('status', 'Record deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTransaction(Request $request, Household $household): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['income', 'expense', 'saving'])],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('household_id', $household->id)->where('type', $request->input('type')),
            ],
            'member_id' => [
                'required_if:type,income',
                'nullable',
                Rule::exists('users', 'id')->where('household_id', $household->id),
            ],
            'savings_goal_id' => [
                'prohibited_unless:type,saving',
                'nullable',
                Rule::exists('savings_goals', 'id')->where('household_id', $household->id),
            ],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999999'],
            'description' => ['nullable', 'string', 'max:200'],
            'occurred_on' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'member_id.required_if' => 'Choose who earned this income.',
            'member_id.exists' => 'Choose someone from your household.',
        ]);
    }
}
