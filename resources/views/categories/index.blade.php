@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">MAKE IT YOURS</p><h1>Categories</h1><p class="muted">Organize records the way your household thinks about money.</p></div>
</div>
<div class="category-grid">
    @foreach (['income' => 'Income categories', 'expense' => 'Expense categories', 'saving' => 'Savings categories'] as $type => $heading)
        <section class="panel">
            <p class="eyebrow">{{ ['income' => 'MONEY COMING IN', 'expense' => 'MONEY GOING OUT', 'saving' => 'MONEY SET ASIDE'][$type] }}</p>
            <h2>{{ $heading }}</h2>
            <ul class="category-list">
                @forelse ($categories->where('type', $type) as $category)
                    <li><span class="category-dot {{ $type }}-dot"></span><span class="category-name">{{ $category->name }}</span>
                        <a class="icon-button" href="{{ route('categories.edit', $category) }}" aria-label="Edit {{ $category->name }}" title="Edit">✎</a>
                        <form method="post" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('delete')
                            <button class="icon-button" type="submit" aria-label="Delete {{ $category->name }}" title="Delete">×</button>
                        </form>
                    </li>
                @empty
                    <li class="muted">No categories yet.</li>
                @endforelse
            </ul>
            <form method="post" action="{{ route('categories.store') }}" class="inline-form">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <label class="sr-only" for="category-{{ $type }}">New {{ $type }} category</label>
                <input id="category-{{ $type }}" name="name" maxlength="50" placeholder="Add a category" required>
                <button class="button button-primary" type="submit">Add</button>
            </form>
        </section>
    @endforeach
</div>
@endsection
