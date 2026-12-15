@extends('layouts.app')

@section('title', 'Edit record')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">FIX A MISTAKE</p><h1>Edit record</h1></div>
</div>
<section class="panel edit-panel">
    <div class="segmented">
        @foreach (['income' => 'Income', 'expense' => 'Expense', 'saving' => 'Savings'] as $value => $label)
            <a class="{{ $type === $value ? 'selected' : '' }}" href="{{ route('transactions.edit', ['transaction' => $transaction, 'type' => $value]) }}">{{ $label }}</a>
        @endforeach
    </div>
    @if ($categories->isEmpty())
        <div class="notice notice-info">Create a category for this type before saving. <a class="text-link" href="{{ route('categories.index') }}">Manage categories</a></div>
    @endif
    <form method="post" action="{{ route('transactions.update', $transaction) }}" class="stack-form">
        @csrf @method('put')
        <input type="hidden" name="type" value="{{ $type }}">
        <label>Amount <span class="field-hint">Tanzanian shillings (TSh)</span><input name="amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('amount', $transaction->amount) }}" required></label>
        <label>Category
            <select name="category_id" required>
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        @include('transactions.member-select', ['selected' => $transaction->member_id ?? ($type === 'income' ? $transaction->user_id : null)])
        @if ($type === 'saving' && $goals->isNotEmpty())
            <label>Savings goal <span class="field-hint">Optional</span>
                <select name="savings_goal_id">
                    <option value="">Not linked to a goal</option>
                    @foreach ($goals as $goal)
                        <option value="{{ $goal->id }}" @selected(old('savings_goal_id', $transaction->savings_goal_id) == $goal->id)>{{ $goal->name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Description <span class="field-hint">Optional</span><input name="description" value="{{ old('description', $transaction->description) }}" maxlength="200" placeholder="What was this for?"></label>
        <label>Date<input name="occurred_on" type="date" value="{{ old('occurred_on', $transaction->occurred_on->toDateString()) }}" max="{{ now()->toDateString() }}" required></label>
        <button class="button button-primary button-wide" type="submit">Save changes</button>
        <a class="button button-quiet" href="{{ route('transactions.index', ['type' => $transaction->type]) }}">Cancel</a>
    </form>
</section>
@endsection
