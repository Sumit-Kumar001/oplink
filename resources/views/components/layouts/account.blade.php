<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — OPLINK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="account-page">
<header class="dashboard-header">
    <a class="brand" href="{{ route('store.index') }}"><span class="brand-mark">O</span><span>OPLINK</span></a>
    <nav><a href="{{ route('store.index') }}">Continue shopping</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form></nav>
</header>
<div class="account-layout">
    <aside class="account-sidebar">
        <p class="eyebrow">MY ACCOUNT</p>
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview & purchases</a>
        <a class="{{ request()->routeIs('account.profile') ? 'active' : '' }}" href="{{ route('account.profile') }}">Profile & KYC</a>
        <a class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}">Support tickets</a>
    </aside>
    <main class="account-content">
        @if(session('success'))<div class="success-banner">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="auth-errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        {{ $slot }}
    </main>
</div>
</body>
</html>
