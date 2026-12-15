@extends('layouts.app')

@section('title', 'Edit savings goal')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">FIX A MISTAKE</p><h1>Edit savings goal</h1></div>
</div>
<section class="panel edit-panel">
    <form method="post" action="{{ route('savings-goals.update', $goal) }}" class="stack-form">
        @csrf @method('put')
        <label>Goal name<input name="name" value="{{ old('name', $goal->name) }}" maxlength="100" required></label>
        <label>Target amount <span class="field-hint">Tanzanian shillings (TSh)</span><input name="target_amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('target_amount', $goal->target_amount) }}" required></label>
        <label>Target date <span class="field-hint">Optional</span><input name="target_date" type="date" value="{{ old('target_date', $goal->target_date?->toDateString()) }}"></label>
        <button class="button button-primary button-wide" type="submit">Save changes</button>
        <a class="button button-quiet" href="{{ route('savings-goals.index') }}">Cancel</a>
    </form>
</section>
@endsection
