<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | TripPlan</title>
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            color: #17324d;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, rgba(7, 43, 86, .92), rgba(28, 117, 202, .66)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1800&auto=format&fit=crop') center/cover fixed;
        }
        .auth-card {
            width: min(100%, 440px);
            padding: 38px;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 22px;
            background: rgba(255,255,255,.97);
            box-shadow: 0 24px 70px rgba(4, 28, 49, .28);
        }
        .brand { display:flex; align-items:center; gap:9px; margin-bottom:30px; color:#1769c2; font-size:22px; font-weight:800; text-decoration:none; }
        .brand-mark { display:grid; width:31px; height:31px; place-items:center; border-radius:9px; color:white; background:#1769c2; }
        .brand-mark svg { width:19px; height:19px; }
        .secondary-button { display:flex; width:100%; min-height:46px; align-items:center; justify-content:center; gap:9px; margin-top:12px; border:1px solid #d8e2ec; border-radius:10px; color:#0879df; background:#fff; font:inherit; font-size:14px; font-weight:700; text-decoration:none; cursor:pointer; }
        .secondary-button:hover { background:#f5faff; }
        .demo-note { margin:16px 0 0; color:#718096; text-align:center; font-size:12px; line-height:1.5; }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .subtitle { margin: 0 0 24px; color: #718096; line-height: 1.5; }
        label { display: block; margin: 16px 0 7px; font-size: 13px; font-weight: 700; }
        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d8e2ec;
            border-radius: 10px;
            color: #17324d;
            background: #fff;
            font: inherit;
        }
        input:focus { border-color: #1685dc; outline: 3px solid rgba(22,133,220,.14); }
        .password-input-wrap { position:relative; }
        .password-input-wrap input { padding-right:66px; }
        .password-toggle { position:absolute; top:50%; right:8px; min-width:48px; min-height:34px; padding:0 7px; transform:translateY(-50%); border:0; border-radius:7px; color:#0879df; background:#edf6ff; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
        .primary-button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: 0;
            border-radius: 10px;
            color: white;
            background: #1769c2;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .primary-button:hover { background: #12559e; }
        .auth-link { margin: 22px 0 0; color: #718096; text-align: center; font-size: 14px; }
        .auth-link a, .forgot-link { color: #0879df; font-weight: 700; text-decoration: none; }
        .forgot-link { display: block; margin-top: 12px; text-align: right; font-size: 13px; }
        .error-list { margin: 0 0 16px; padding: 12px 16px; border-radius: 10px; color: #9f2637; background: #fff0f1; font-size: 13px; }
        .field-error { margin: 7px 0 0; color: #9f2637; font-size: 12px; line-height: 1.4; }
        .success-message { margin-bottom: 16px; padding: 12px 14px; border-radius: 10px; color: #176b46; background: #e9f8f0; font-size: 13px; }
        @media (max-width: 480px) { body { padding: 16px; } .auth-card { padding: 28px 23px; } }
    </style>
</head>
<body>
    <main class="auth-card">
        <a class="brand" href="/" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span>TripPlan</a>
        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @if (session('status'))
            <p class="success-message">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.closest('.password-input-wrap')?.querySelector('input');
                if (!input) return;
                const isVisible = input.type === 'password';
                input.type = isVisible ? 'text' : 'password';
                button.textContent = isVisible ? 'Hide' : 'Show';
                button.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} password`);
                button.setAttribute('aria-pressed', String(isVisible));
            });
        });
    </script>
</body>
</html>

