@extends('layouts.app')

@section('title', 'Records')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">EVERYTHING IN ONE PLACE</p><h1>Household records</h1><p class="muted">Log income, expenses and savings so you can keep track together.</p></div>
</div>
<div class="record-layout">
    <section class="panel form-panel">
        <p class="eyebrow">NEW ENTRY</p>
        <h2>Add a record</h2>
        <div class="segmented">
            <a class="{{ $type === 'income' ? 'selected' : '' }}" href="{{ route('transactions.index', ['type' => 'income']) }}">Income</a>
            <a class="{{ $type === 'expense' ? 'selected' : '' }}" href="{{ route('transactions.index', ['type' => 'expense']) }}">Expense</a>
            <a class="{{ $type === 'saving' ? 'selected' : '' }}" href="{{ route('transactions.index', ['type' => 'saving']) }}">Savings</a>
        </div>
        @if ($categories->where('type', $type)->isEmpty())
            <div class="notice notice-info">Create a category for this record before recording an entry. <a class="text-link" href="{{ route('categories.index') }}">Manage categories</a></div>
        @endif
        <form method="post" action="{{ route('transactions.store') }}" class="stack-form">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <label>Amount <span class="field-hint">Tanzanian shillings (TSh)</span><input name="amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('amount') }}" placeholder="e.g. 25,000" required></label>
            <label>Category
                <select name="category_id" required>
                    <option value="">Choose a category</option>
                    @foreach ($categories->where('type', $type) as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            @include('transactions.member-select', ['selected' => $type === 'income' ? auth()->id() : null])
            @if ($type === 'saving' && $goals->isNotEmpty())
                <label>Savings goal <span class="field-hint">Optional</span>
                    <select name="savings_goal_id">
                        <option value="">Not linked to a goal</option>
                        @foreach ($goals as $goal)
                            <option value="{{ $goal->id }}" @selected(old('savings_goal_id') == $goal->id)>{{ $goal->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label>Description <span class="field-hint">Optional</span><input name="description" value="{{ old('description') }}" maxlength="200" placeholder="What was this for?"></label>
            <label>Date<input name="occurred_on" type="date" value="{{ old('occurred_on', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></label>
            <button class="button {{ $type === 'saving' ? 'button-green' : 'button-primary' }} button-wide" type="submit">Save {{ $type === 'saving' ? 'savings' : $type }}</button>
        </form>
    </section>

    <section class="panel records-panel">
        <div class="section-heading">
            <div><p class="eyebrow">SHARED WITH YOUR HOUSEHOLD</p><h2>{{ ['income' => 'Income', 'expense' => 'Expenses', 'saving' => 'Savings'][$filter] ?? 'All records' }}</h2></div>
            <div class="filter-links"><a class="{{ $filter === null ? 'active' : '' }}" href="{{ route('transactions.index') }}">All</a><a class="{{ $filter === 'income' ? 'active' : '' }}" href="{{ route('transactions.index', ['type' => 'income']) }}">Income</a><a class="{{ $filter === 'expense' ? 'active' : '' }}" href="{{ route('transactions.index', ['type' => 'expense']) }}">Expenses</a><a class="{{ $filter === 'saving' ? 'active' : '' }}" href="{{ route('transactions.index', ['type' => 'saving']) }}">Savings</a></div>
        </div>
        @if ($transactions->isEmpty())
            <div class="empty-state"><span class="empty-icon">✦</span><h3>No records yet</h3><p>Your household entries will appear here.</p></div>
        @else
            <div class="record-list">
                @foreach ($transactions as $transaction)
                    <div class="record-row">
                        <span class="record-icon {{ $transaction->type !== 'expense' ? 'positive' : 'negative' }}">{{ $transaction->type !== 'expense' ? '↗' : '↘' }}</span>
                        <div class="record-info">
                            <strong>{{ $transaction->description ?: $transaction->category->name }}</strong>
                            <span>{{ $transaction->type === 'saving' ? 'Savings' : ucfirst($transaction->type) }} · {{ $transaction->category->name }}@if ($transaction->savingsGoal) · {{ $transaction->savingsGoal->name }}@endif · {{ $transaction->member->name ?? 'Family' }} · {{ $transaction->occurred_on->format('M j, Y') }}@if ($transaction->user_id !== $transaction->member_id) · added by {{ $transaction->user->name }}@endif</span>
                        </div>
                        <div class="record-end">
                            <strong class="record-amount {{ $transaction->type !== 'expense' ? 'amount-positive' : '' }}">{{ $transaction->type === 'income' ? '+' : '−' }}{{ number_format((float) $transaction->amount) }} TSh</strong>
                            <a class="icon-button" href="{{ route('transactions.edit', $transaction) }}" aria-label="Edit record" title="Edit">✎</a>
                            <form method="post" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('delete')
                                <button class="icon-button" type="submit" aria-label="Delete record">×</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination">{{ $transactions->links() }}</div>
        @endif
    </section>
</div>
@endsection
