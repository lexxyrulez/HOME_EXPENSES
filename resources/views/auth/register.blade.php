@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<section class="auth-card auth-card-wide">
    <p class="eyebrow">A CLEARER PICTURE, TOGETHER</p>
    <h1>Create your household account</h1>
    <p class="muted">Start a shared ledger, or join one with the code your partner shared.</p>
    <form method="post" action="{{ route('register') }}" class="stack-form" data-household-form>
        @csrf
        <label>Your name<input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></label>
        <label>Email address<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <div class="form-grid">
            <label>Password<input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
            <label>Confirm password<input name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></label>
        </div>
        <div class="form-divider"><span>Choose how to join</span></div>
        <label>Household name <span class="field-hint">Create a new shared ledger</span>
            <input name="household_name" value="{{ old('household_name') }}" maxlength="100" placeholder="e.g. The Mushi family" data-household-name>
        </label>
        <div class="or-label">or</div>
        <label>Join code <span class="field-hint">Enter a code from an existing member</span>
            <input name="join_code" value="{{ old('join_code') }}" maxlength="10" minlength="10" placeholder="10-character code" autocomplete="off" data-join-code>
        </label>
        <button class="button button-primary button-wide" type="submit">Create account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</section>
@endsection
