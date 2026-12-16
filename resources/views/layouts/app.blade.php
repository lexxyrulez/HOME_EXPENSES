<!doctype html>
<html lang="en" @if ($seasonalTheme) class="themed" data-season="{{ $seasonalTheme['key'] }}" style="--green:{{ $seasonalTheme['main'] }};--green-dark:{{ $seasonalTheme['main'] }};--green-light:{{ $seasonalTheme['page'] }};--theme-accent:{{ $seasonalTheme['accent'] }};background:{{ $seasonalTheme['page'] }}" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $seasonalTheme['main'] ?? '#183c35' }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
    <script defer src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}"></script>
</head>
<body>
    @if ($seasonalTheme['snow'] ?? false)
        <div class="snow" aria-hidden="true">@for ($flake = 0; $flake < 12; $flake++)<i></i>@endfor</div>
    @endif
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">H @if ($seasonalTheme)<span class="brand-decoration">@include('themes.icons.'.$seasonalTheme['logo'])</span>@endif</span>
            <span>{{ config('app.name') }}</span>
        </a>
        @auth
            <nav class="nav-links" aria-label="Main navigation">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview</a>
                <a class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Records</a>
                <a class="{{ request()->routeIs('savings-goals.*') ? 'active' : '' }}" href="{{ route('savings-goals.index') }}">Savings goals</a>
                <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a>
            </nav>
            <div class="top-actions">
                <button class="button button-quiet install-button" type="button" hidden>Install app</button>
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="button button-quiet" type="submit">Log out</button></form>
            </div>
        @endauth
    </header>

    <main class="page">
        @if (session('status'))
            <div class="notice notice-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>Please check the form:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="footer">Your household finances, together · {{ now()->format('Y') }}</footer>
</body>
</html>
