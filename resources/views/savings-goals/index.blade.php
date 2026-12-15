@extends('layouts.app')

@section('title', 'Savings goals')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">SMALL STEPS ADD UP</p><h1>Savings goals</h1><p class="muted">Give your household savings a purpose and watch the progress grow.</p></div>
</div>
<div class="record-layout">
    <section class="panel form-panel">
        <p class="eyebrow">PLAN AHEAD</p><h2>Set a new goal</h2>
        <form method="post" action="{{ route('savings-goals.store') }}" class="stack-form">
            @csrf
            <label>Goal name<input name="name" value="{{ old('name') }}" maxlength="100" placeholder="e.g. Family holiday" required></label>
            <label>Target amount <span class="field-hint">Tanzanian shillings (TSh)</span><input name="target_amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('target_amount') }}" placeholder="e.g. 1,000,000" required></label>
            <label>Target date <span class="field-hint">Optional</span><input name="target_date" type="date" value="{{ old('target_date') }}" min="{{ now()->toDateString() }}"></label>
            <button class="button button-green button-wide" type="submit">Create goal</button>
        </form>
    </section>
    <section class="panel">
        <p class="eyebrow">YOUR HOUSEHOLD'S PLANS</p><h2>Progress</h2>
        @forelse ($goals as $goal)
            @php($saved = (float) ($goal->savings_sum_amount ?? 0))
            @php($progress = min(100, $goal->target_amount > 0 ? ($saved / $goal->target_amount) * 100 : 0))
            <article class="goal-card">
                <div class="goal-title"><strong>{{ $goal->name }}</strong><span>{{ number_format($progress) }}%</span></div>
                <div class="progress-track"><span style="width: {{ $progress }}%"></span></div>
                <div class="goal-foot"><span>{{ number_format($saved) }} TSh saved</span><span>Target {{ number_format((float) $goal->target_amount) }} TSh</span></div>
                @if ($goal->target_date)<p class="goal-date">Target date: {{ $goal->target_date->format('M j, Y') }}</p>@endif
                @if ($saved >= $goal->target_amount)<span class="badge">Goal reached</span>@endif
                <div class="goal-actions">
                    <a class="icon-button" href="{{ route('savings-goals.edit', $goal) }}" aria-label="Edit {{ $goal->name }}" title="Edit">✎</a>
                    <form method="post" action="{{ route('savings-goals.destroy', $goal) }}" onsubmit="return confirm('Delete this goal? Its savings records will be kept.')">
                        @csrf @method('delete')
                        <button class="icon-button" type="submit" aria-label="Delete {{ $goal->name }}" title="Delete">×</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state"><span class="empty-icon">◎</span><h3>Nothing planned yet</h3><p>Create your first goal, then link savings entries to it.</p></div>
        @endforelse
    </section>
</div>
@endsection
