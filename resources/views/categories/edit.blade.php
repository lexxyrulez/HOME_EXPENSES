@extends('layouts.app')

@section('title', 'Edit category')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">FIX A MISTAKE</p><h1>Edit category</h1></div>
</div>
<section class="panel edit-panel">
    <form method="post" action="{{ route('categories.update', $category) }}" class="stack-form">
        @csrf @method('put')
        <label>Category name<input name="name" value="{{ old('name', $category->name) }}" maxlength="50" required></label>
        <button class="button button-primary button-wide" type="submit">Save changes</button>
        <a class="button button-quiet" href="{{ route('categories.index') }}">Cancel</a>
    </form>
</section>
@endsection
