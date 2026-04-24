<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Selling — @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:       #1D6A4A;
            --brand-light: #E8F5EE;
            --brand-mid:   #2D8F63;
            --accent:      #F59E0B;
            --bg:          #F7F8F5;
            --surface:     #FFFFFF;
            --border:      #E4E7E0;
            --text:        #1C1F1A;
            --muted:       #6B7466;
            --danger:      #DC2626;
            --danger-bg:   #FEF2F2;
            --success:     #16A34A;
            --success-bg:  #F0FDF4;
            --nav-w:       240px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--nav-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: var(--brand);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .brand-text {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: var(--brand);
            letter-spacing: -0.3px;
        }

        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            margin-top: 1px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .nav-section {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--brand-light);
            color: var(--brand);
        }

        .nav-item.active {
            background: var(--brand-light);
            color: var(--brand);
        }

        .nav-item .nav-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .user-avatar {
            width: 32px; height: 32px;
            background: var(--brand);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
        }

        .user-role {
            font-size: 11px;
            color: var(--muted);
        }

        .btn-logout {
            width: 100%;
            padding: 8px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-logout:hover {
            background: var(--danger-bg);
            border-color: #FECACA;
            color: var(--danger);
        }

        /* ── Main ── */
        .main-wrap {
            margin-left: var(--nav-w);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
        }

        .topbar-date {
            font-size: 13px;
            color: var(--muted);
        }

        .page-content {
            padding: 32px;
            flex: 1;
        }

        /* ── Alerts ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #BBF7D0;
            color: #15803D;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid #FECACA;
            color: var(--danger);
        }

        .alert ul { margin: 0; padding-left: 16px; }
        .alert li { margin-top: 4px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
            <div>
                <div class="brand-text">Rice Selling</div>
            </div>
        </a>
    </div>

    <nav class="nav-section">
        <div class="nav-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class</span> Dashboard
        </a>
        <a href="{{ route('rice.index') }}" class="nav-item {{ request()->routeIs('rice.*') ? 'active' : '' }}">
            <span class</span> Rice Menu
        </a>
        <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <span class</span> Orders
        </a>
        <a href="{{ route('payments.index') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <span class</span> Payments
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div>
                <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="user-role">Admin</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sign out</button>
        </form>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
        <span class="topbar-date">{{ now()->format('l, F j, Y') }}</span>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class={{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul>@foreach($errors->all() as $e)<li>⚠ {{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>