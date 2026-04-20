<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Rice Selling System</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            min-height: 100vh;
            background: #e8f0ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 1.5rem;
        }

        .login-card {
            display: flex;
            width: 100%;
            max-width: 680px;
            min-height: 460px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,0.13);
            background: #fff;
            margin: auto;
        }

        /* ── Sidebar ── */
        .login-sidebar {
            width: 230px;
            min-width: 230px;
            background: #0F6E56;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.75rem;
            gap: 1.1rem;
        }

        .sidebar-icon-wrap {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.25rem;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            text-align: center;
            line-height: 1.35;
            letter-spacing: -0.3px;
        }

        .sidebar-tagline {
            font-size: 12.5px;
            color: rgba(255,255,255,0.68);
            text-align: center;
            line-height: 1.65;
        }

        .sidebar-divider {
            width: 36px;
            height: 2px;
            background: rgba(255,255,255,0.25);
            border-radius: 2px;
            margin-top: 0.25rem;
        }

        /* ── Main form area ── */
        .login-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.75rem 2.25rem;
        }

        .login-heading {
            font-size: 28px;
            font-weight: 700;
            color: #111;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }

        .login-subheading {
            font-size: 13px;
            color: #999;
            margin-bottom: 2rem;
        }

        /* ── Alert messages ── */
        .alert-error {
            background: #fff0f0;
            border: 1px solid #f5c1c1;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 1.25rem;
            font-size: 13px;
            color: #a32d2d;
        }

        .alert-error ul {
            padding-left: 1rem;
            margin: 0;
        }

        .alert-success {
            background: #f0faf5;
            border: 1px solid #9fe1cb;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 1.25rem;
            font-size: 13px;
            color: #0F6E56;
        }

        /* ── Fields ── */
        .field {
            margin-bottom: 1rem;
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #888;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .field-input {
            width: 100%;
            height: 44px;
            border-radius: 9px;
            border: 1.5px solid #e0e0e0;
            background: #f7faf8;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            color: #111;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            outline: none;
        }

        .field-input:focus {
            border-color: #1D9E75;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(29,158,117,0.13);
        }

        .field-input.is-invalid {
            border-color: #e24b4a;
            background: #fff8f8;
        }

        /* ── Remember me ── */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0.35rem 0 1.5rem;
        }

        .remember-row input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #0F6E56;
            cursor: pointer;
        }

        .remember-row label {
            font-size: 13px;
            color: #777;
            cursor: pointer;
            user-select: none;
        }

        /* ── Submit button ── */
        .btn-login {
            width: 100%;
            height: 46px;
            background: #0F6E56;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-login:hover  { background: #0a5a45; }
        .btn-login:active { transform: scale(0.98); }

        /* ── Responsive ── */
        @media (max-width: 520px) {
            .login-sidebar { display: none; }
            .login-main { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<div class="login-card">

    {{-- ── Sidebar ── --}}
    <div class="login-sidebar">


        <div class="sidebar-title">Rice Selling</div>
        <div class="sidebar-tagline">Manage inventory, orders &amp; payments in one place.</div>

    </div>

    {{-- ── Main Form ── --}}
    <div class="login-main">

        <h1 class="login-heading">Welcome back</h1>
        <p class="login-subheading">Sign in to your administrator account</p>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Session Status --}}
        @if (session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            {{-- Email --}}
            <div class="field">
                <label class="field-label" for="email">Email address</label>
                <input
                    class="field-input @error('email') is-invalid @enderror"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                />
            </div>

            {{-- Password --}}
            <div class="field">
                <label class="field-label" for="password">Password</label>
                <input
                    class="field-input @error('password') is-invalid @enderror"
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />
            </div>

            {{-- Remember Me --}}
            <div class="remember-row">
                <input type="checkbox" id="remember_me" name="remember" />
                <label for="remember_me">Remember me</label>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-login">Sign in</button>

        </form>
    </div>

</div>

</body>
</html>