<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — OPLINK Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="panel-page">
<aside class="panel-sidebar">
    <a class="brand panel-brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">O</span><span>OPLINK <small>ADMIN</small></span></a>
    <nav>
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
        <a class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}">Orders</a>
        <a class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}">Products</a>
        <a class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">Users</a>
        <a class="{{ request()->routeIs('admin.tickets*') ? 'active' : '' }}" href="{{ route('admin.tickets') }}">Support tickets</a>
    </nav>
    <div class="panel-sidebar-bottom">
        <a href="{{ route('store.index') }}">View store</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
    </div>
</aside>
<main class="panel-main">
    <header class="panel-topbar"><span>{{ $title }}</span><span>{{ Auth::user()->name }}</span></header>
    @if(session('success'))<div class="success-banner">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="auth-errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    {{ $slot }}
</main>
</body>
</html>
