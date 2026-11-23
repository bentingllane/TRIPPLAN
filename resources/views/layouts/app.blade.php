<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') | TripPlan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #17324d; background: #eef3f7; font-family: Arial, sans-serif; }
        a { color: inherit; }
        .app-shell { width: min(100%, 1440px); min-height: 100vh; margin: 0 auto; padding: 28px 56px 80px; background: #f4f6f8; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 30px; margin-bottom: 42px; padding-bottom: 22px; border-bottom: 1px solid #e5ebf0; }
        .brand { color: #18344f; font-size: 24px; font-weight: 800; text-decoration: none; }
        .brand { display:inline-flex; align-items:center; gap:10px; }
        .brand-mark { display:grid; width:34px; height:34px; place-items:center; border-radius:10px; color:#fff; background:#0879df; }
        .brand-mark svg { width:21px; height:21px; }
        .desktop-nav { display: flex; align-items: center; gap: 34px; }
        .desktop-nav a { color: #61758a; text-decoration: none; font-size: 15px; font-weight: 600; }
        .desktop-nav a:hover, .desktop-nav a.active { color: #0879df; }
        .top-actions { display: flex; align-items: center; gap: 15px; }
        .user-greeting { margin-top: 5px; color: #7b8794; font-size: 13px; }
        .icon-link { color: #244561; font-size: 23px; text-decoration: none; }
        .logout-button { padding: 11px 16px; border: 1px solid #dfe7ee; border-radius: 9px; color: #496176; background: white; font-size: 14px; cursor: pointer; }
        .logout-modal[hidden] { display:none !important; }
        .logout-modal { position:fixed; z-index:50; inset:0; display:grid; place-items:center; padding:24px; }
        .logout-backdrop { position:absolute; inset:0; background:rgba(24,52,79,.48); backdrop-filter:blur(3px); }
        .logout-dialog { position:relative; width:min(100%,500px); padding:34px; border-radius:22px; background:#fff; box-shadow:0 25px 80px rgba(20,45,70,.25); text-align:center; }
        .logout-icon { display:grid; width:58px; height:58px; place-items:center; margin:0 auto 16px; border-radius:50%; color:#0879df; background:#e8f3ff; }
        .logout-icon svg { width:27px; height:27px; }
        .logout-dialog h2 { margin:0 0 10px; color:#17324d; font-size:24px; }
        .logout-dialog p { max-width:360px; margin:0 auto 20px; color:#8190a0; font-size:14px; line-height:1.55; }
        .logout-dialog-actions { display:grid; gap:10px; }
        .logout-dialog-actions form { margin:0; }
        .logout-dialog-actions button { width:100%; min-height:48px; border:0; border-radius:10px; font:inherit; font-size:14px; font-weight:700; cursor:pointer; }
        .confirm-logout { color:#fff; background:#0879df; }
        .stay-logged-in { color:#0879df; background:#e8f3ff; }
        .logout-trigger { color:#d53b4d; }
        main { width: 100%; max-width: 1280px; margin: 0 auto; }
        .bottom-nav { display: none; }
        @media (max-width: 900px) {
            .app-shell { width: min(100%, 430px); padding: 18px 16px 88px; }
            .topbar { margin-bottom: 20px; padding-bottom: 0; border-bottom: 0; }
            .brand { font-size: 17px; }
            .brand-mark { width:27px; height:27px; border-radius:8px; }
            .brand-mark svg { width:17px; height:17px; }
            .desktop-nav { display: none; }
            .user-greeting { display: none; }
            .logout-button { padding: 7px 10px; font-size: 12px; }
            .logout-dialog { padding:24px 18px; border-radius:17px; }
            .logout-dialog h2 { font-size:19px; }
            .logout-dialog p { font-size:12px; }
            .logout-dialog-actions button { min-height:42px; font-size:12px; }
            .bottom-nav {
                position: fixed; z-index: 10; right: 0; bottom: 0; left: 0;
                display: flex; justify-content: space-around; padding: 10px 6px calc(10px + env(safe-area-inset-bottom));
                border-top: 1px solid #e9eef3; background: rgba(255,255,255,.97);
            }
            .bottom-nav a { min-width: 55px; color: #77889a; text-align: center; text-decoration: none; font-size: 10px; }
            .bottom-nav a span { display: block; margin-bottom: 4px; font-size: 18px; }
            .bottom-nav a span svg { width: 18px; height: 18px; vertical-align: middle; }
            .bottom-nav a.active { color: #0879df; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <div>
                <a class="brand" href="{{ route('home') }}" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span><span>TripPlan</span></a>
                <div class="user-greeting">Good day, {{ Str::before(auth()->user()->name, ' ') }}!</div>
            </div>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore')])>Explore</a>
                <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.index')])>My Trips</a>
                <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])>Profile</a>
            </nav>
            <div class="top-actions">
                <a class="icon-link" href="#notifications" aria-label="Notifications">♧</a>
                <button class="logout-button" type="button" data-open-logout>Log out</button>
            </div>
        </header>
        <main>@yield('content')</main>
    </div>
    <nav class="bottom-nav" aria-label="Main navigation">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])><span>⌂</span>Home</a>
        <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore')])><span>◎</span>Explore</a>
        <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.index')])><span>▣</span>My Trips</a>
        <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.5-3.4 2.9-5.2 6.5-5.2s6 1.8 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Profile</a>
    </nav>
    <div class="logout-modal" id="logout-modal" hidden>
        <div class="logout-backdrop" data-close-logout></div>
        <section class="logout-dialog" role="dialog" aria-modal="true" aria-labelledby="logout-title" aria-describedby="logout-description">
            <div class="logout-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M13 8l4 4-4 4M8 12h9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
            <h2 id="logout-title">Log out of TripPlan?</h2>
            <p id="logout-description">Your trips are safely saved. Log back in anytime to keep the adventure going.</p>
            <div class="logout-dialog-actions">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="confirm-logout" type="submit">Log out</button></form>
                <button class="stay-logged-in" id="stay-logged-in" type="button">Stay logged in</button>
            </div>
        </section>
    </div>
    @stack('scripts')
    <script>
        const logoutModal = document.getElementById('logout-modal');
        const stayLoggedInButton = document.getElementById('stay-logged-in');
        let logoutTrigger = null;

        function closeLogoutModal() {
            logoutModal.hidden = true;
            logoutTrigger?.focus();
        }

        document.querySelectorAll('[data-open-logout]').forEach((button) => button.addEventListener('click', () => {
            logoutTrigger = button;
            logoutModal.hidden = false;
            stayLoggedInButton.focus();
        }));
        stayLoggedInButton.addEventListener('click', closeLogoutModal);
        document.querySelector('[data-close-logout]').addEventListener('click', closeLogoutModal);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !logoutModal.hidden) {
                closeLogoutModal();
            }
        });
    </script>
</body>
</html>

