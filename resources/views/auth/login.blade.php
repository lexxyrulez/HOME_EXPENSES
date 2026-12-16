@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<section class="auth-card">
    <p class="eyebrow">WELCOME BACK</p>
    <h1>Log in to your home</h1>
    <p class="muted">Pick up where your household left off.</p>
    <form method="post" action="{{ route('login') }}" class="stack-form">
        @csrf
        <label>Email address<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus></label>
        <label>Password<input name="password" type="password" required autocomplete="current-password"></label>
        <label class="check-row"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
        <button class="button button-primary button-wide" type="submit">Log in</button>
    </form>
    <p class="auth-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
    <div class="install-panel" data-install-panel hidden>
        <button class="button button-quiet button-wide install-button" type="button" hidden>Install app</button>
        <p class="install-help" data-browser-install-help role="status" hidden>Open your browser menu and choose <strong>Install app</strong> or <strong>Add to Home screen</strong>. If you don’t see it, the app may already be installed, or you can open this page in Chrome or Edge.</p>
        <p class="install-help" data-ios-install-help hidden>To install on your iPhone or iPad, tap <strong>Share</strong> in your browser, then <strong>Add to Home Screen</strong>.</p>
    </div>
</section>
@endsection
