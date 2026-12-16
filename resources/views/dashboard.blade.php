@extends('layouts.app')

@section('title', 'Overview')

@section('content')
@if ($seasonalTheme)
    <section class="theme-banner" aria-label="{{ $seasonalTheme['translation'] }}">
        <div><strong lang="sw">{{ $seasonalTheme['greeting'] }}</strong><span>{{ $seasonalTheme['translation'] }}</span></div>
        <div class="theme-icons">@foreach ($seasonalTheme['icons'] as $icon)@include('themes.icons.'.$icon)@endforeach</div>
    </section>
@endif
<div class="page-heading">
    <div>
        <p class="eyebrow">{{ now()->format('F Y') }} · HOUSEHOLD OVERVIEW</p>
        <h1>{{ $household->name }}</h1>
        <p class="muted">Welcome, {{ auth()->user()->name }}. Here’s how things are going this month.</p>
    </div>
    <a class="button button-primary" href="{{ route('transactions.index') }}">+ Add a record</a>
</div>

<section class="stats-grid" aria-label="This month's totals">
    <article class="stat-card stat-income">
        <span class="stat-icon">+</span>
        <p class="stat-label">Income this month</p>
        <p class="stat-value">{{ number_format($monthlyIncome) }} <small>TSh</small></p>
    </article>
    <article class="stat-card stat-expense">
        <span class="stat-icon">↘</span>
        <p class="stat-label">Expenses this month</p>
        <p class="stat-value">{{ number_format((float) $monthlyExpenses) }} <small>TSh</small></p>
    </article>
    <article class="stat-card stat-saving">
        <span class="stat-icon">↗</span>
        <p class="stat-label">Saved this month</p>
        <p class="stat-value">{{ number_format((float) $monthlySavings) }} <small>TSh</small></p>
    </article>
    <article class="stat-card stat-total">
        <span class="stat-icon">◎</span>
        <p class="stat-label">Remaining this month</p>
        <p class="stat-value">{{ number_format($monthlyIncome - $monthlyExpenses - $monthlySavings) }} <small>TSh</small></p>
        <small class="muted">Income minus expenses and savings</small>
    </article>
</section>

@php($people = collect($memberTotals)->where('isFamily', false))
@php($topIncome = $people->count() > 1 ? $people->max('income') : 0)
@php($topSpending = $people->count() > 1 ? $people->max('expense') : 0)
<section class="panel member-panel">
    <div class="section-heading">
        <div><p class="eyebrow">WHO BRINGS IN, WHO SPENDS</p><h2>By person</h2></div>
        <div class="filter-links"><a class="{{ $period === 'month' ? 'active' : '' }}" href="{{ route('dashboard') }}">This month</a><a class="{{ $period === 'all' ? 'active' : '' }}" href="{{ route('dashboard', ['period' => 'all']) }}">All time</a></div>
    </div>
    <div class="table-scroll">
        <table class="member-table">
            <thead><tr><th scope="col">Person</th><th scope="col">Income</th><th scope="col">Spending</th><th scope="col">Savings</th></tr></thead>
            <tbody>
                @foreach ($memberTotals as $row)
                    <tr>
                        <th scope="row">{{ $row['name'] }}</th>
                        <td>{{ number_format($row['income']) }}@if (! $row['isFamily'] && $topIncome > 0 && $row['income'] === $topIncome)<span class="badge">Top contributor</span>@endif</td>
                        <td>{{ number_format($row['expense']) }}@if (! $row['isFamily'] && $topSpending > 0 && $row['expense'] === $topSpending)<span class="badge badge-spend">Top spender</span>@endif</td>
                        <td>{{ number_format($row['saving']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="muted small">Amounts in TSh. Each person's spending is what was for them alone; shared costs are in the family row.</p>
</section>

<section class="content-grid">
    <article class="panel">
        <div class="section-heading">
            <div><p class="eyebrow">LATEST ACTIVITY</p><h2>Recent records</h2></div>
            <a class="text-link" href="{{ route('transactions.index') }}">View all →</a>
        </div>
        @if ($recentTransactions->isEmpty())
            <div class="empty-state"><span class="empty-icon">✦</span><h3>Your story starts here</h3><p>Add your first income, expense or savings entry to see your household activity.</p><a class="text-link" href="{{ route('transactions.index') }}">Add your first record →</a></div>
        @else
            <div class="record-list">
                @foreach ($recentTransactions as $transaction)
                    <div class="record-row">
                        <span class="record-icon {{ $transaction->type !== 'expense' ? 'positive' : 'negative' }}">{{ $transaction->type !== 'expense' ? '↗' : '↘' }}</span>
                        <div class="record-info">
                            <strong>{{ $transaction->description ?: $transaction->category->name }}</strong>
                            <span>{{ $transaction->type === 'saving' ? 'Savings' : ucfirst($transaction->type) }} · {{ $transaction->category->name }} · {{ $transaction->member->name ?? 'Family' }} · {{ $transaction->occurred_on->format('M j') }}</span>
                        </div>
                        <strong class="record-amount {{ $transaction->type !== 'expense' ? 'amount-positive' : '' }}">{{ $transaction->type === 'income' ? '+' : '−' }}{{ number_format((float) $transaction->amount) }} TSh</strong>
                    </div>
                @endforeach
            </div>
        @endif
    </article>

    <div class="side-stack">
        <article class="panel">
            <div class="section-heading">
                <div><p class="eyebrow">WORKING TOWARDS</p><h2>Savings goals</h2></div>
                <a class="text-link" href="{{ route('savings-goals.index') }}">All goals →</a>
            </div>
            <p class="muted small">Total savings recorded · {{ number_format($allTimeSavings) }} TSh</p>
            @forelse ($goals as $goal)
                @php($saved = (float) ($goal->savings_sum_amount ?? 0))
                @php($progress = min(100, $goal->target_amount > 0 ? ($saved / $goal->target_amount) * 100 : 0))
                <div class="goal-item">
                    <div class="goal-title"><strong>{{ $goal->name }}</strong><span>{{ number_format($progress) }}%</span></div>
                    <div class="progress-track"><span style="width: {{ $progress }}%"></span></div>
                    <div class="goal-foot"><span>{{ number_format($saved) }} TSh saved</span><span>of {{ number_format((float) $goal->target_amount) }} TSh</span></div>
                </div>
            @empty
                <p class="muted small">Set a goal to make your savings plan visible.</p>
                <a class="text-link" href="{{ route('savings-goals.index') }}">Create a savings goal →</a>
            @endforelse
        </article>

        <article class="panel household-panel">
            <div class="section-heading"><div><p class="eyebrow">SHARED LEDGER</p><h2>Your household</h2></div></div>
            <p class="muted small">Share this code with your wife so she can create her account and join this ledger.</p>
            <div class="invite-code"><code>{{ $household->join_code }}</code><button class="copy-button" type="button" data-copy="{{ $household->join_code }}">Copy</button></div>
            <div class="member-list">
                @foreach ($members as $member)
                    <div class="member-row"><span class="avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</span><span><strong>{{ $member->name }}</strong><small>{{ $member->email }}</small></span></div>
                @endforeach
            </div>
        </article>
    </div>
</section>
@endsection
