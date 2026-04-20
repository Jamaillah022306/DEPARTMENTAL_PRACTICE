<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌾 Rice Selling System - @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

{{-- ===== NAVIGATION ===== --}}
<nav class="navbar">
    <div class="nav-brand">🌾 RiceAdmin</div>
    <ul class="nav-links">
        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a></li>
        <li><a href="{{ route('rice.index') }}" class="{{ request()->routeIs('rice.*') ? 'active' : '' }}">🍚 Rice Menu</a></li>
        <li><a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">📦 Orders</a></li>
        <li><a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">💳 Payments</a></li>
    </ul>
    <form method="POST" action="{{ route('logout') }}" style="margin:0">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</nav>

{{-- ===== MAIN CONTENT ===== --}}
<main class="container">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <ul>@foreach($errors->all() as $e)<li>⚠ {{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
