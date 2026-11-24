<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') | TripPlan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #18344f; background: #f2f5f9; font-family: 'Instrument Sans', Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        button, input, select, textarea { font-family:inherit; }
        :focus-visible { outline:3px solid rgba(8,121,223,.35); outline-offset:2px; }
        .app-shell { min-height:100vh; display:grid; grid-template-columns:258px minmax(0,1fr); background:#f4f8f7; }
        .app-sidebar { position:sticky; top:0; display:flex; height:100vh; flex-direction:column; gap:8px; padding:27px 18px 19px; border-right:1px solid #183c48; background:radial-gradient(circle at 0 0,rgba(56,189,170,.17),transparent 34%),linear-gradient(165deg,#153b49 0%,#102e3c 54%,#0d2937 100%); }
        .brand { display:inline-flex; align-items:center; gap:10px; margin:0 0 34px 8px; color:#f6fffd; font-size:22px; font-weight:800; letter-spacing:-.04em; text-decoration:none; }
        .brand-copy { display:grid; gap:3px; }
        .brand-copy small { color:#90b9b8; font-size:8px; font-weight:750; letter-spacing:.12em; }
        .topbar-brand .brand-copy small { display:none; }
        .brand-mark { display:grid; width:38px; height:38px; place-items:center; border:1px solid rgba(160,255,236,.28); border-radius:12px; color:#103b47; background:linear-gradient(145deg,#8af0d6,#3dc5ba); box-shadow:0 7px 17px rgba(25,210,184,.18); }
        .brand-mark svg { width:21px; height:21px; }
        .sidebar-section-label { margin:0 0 7px 11px; color:#76aaa9; font-size:10px; font-weight:800; letter-spacing:.13em; text-transform:uppercase; }
        .sidebar-nav { display:grid; gap:5px; }
        .sidebar-nav a { position:relative; display:flex; min-height:46px; align-items:center; gap:12px; padding:0 12px; border:1px solid transparent; border-radius:11px; color:#b2c9ce; font-size:13px; font-weight:650; text-decoration:none; transition:background .18s ease,color .18s ease,border-color .18s ease,transform .18s ease; }
        .sidebar-nav a:hover { transform:translateX(2px); color:#eafffa; border-color:rgba(154,234,220,.12); background:rgba(226,255,249,.07); }
        .sidebar-nav a.active { color:#dffff8; border-color:rgba(119,229,209,.14); background:linear-gradient(90deg,rgba(60,196,180,.2),rgba(60,196,180,.07)); box-shadow:inset 3px 0 #61dfc5; }
        .sidebar-nav-icon { display:grid; width:22px; height:22px; place-items:center; color:currentColor; }
        .sidebar-nav-icon svg { width:19px; height:19px; }
        .sidebar-create { display:flex; min-height:46px; align-items:center; justify-content:center; gap:8px; margin:19px 3px 25px; border:1px solid rgba(173,255,237,.24); border-radius:11px; color:#103943; background:linear-gradient(105deg,#8af0d6,#47cdbb); box-shadow:0 8px 20px rgba(32,198,172,.15); font-size:12px; font-weight:800; text-decoration:none; transition:transform .18s ease,box-shadow .18s ease; }
        .sidebar-create:hover { transform:translateY(-1px); box-shadow:0 10px 23px rgba(32,198,172,.24); }
        .sidebar-spacer { flex:1; }
        .sidebar-account { display:flex; align-items:center; gap:10px; padding:14px 8px 10px; border-top:1px solid rgba(204,238,234,.13); }
        .sidebar-avatar { display:grid; width:37px; height:37px; flex:none; place-items:center; border:1px solid rgba(149,240,220,.25); border-radius:13px; color:#dffff8; background:rgba(107,216,193,.15); font-size:12px; font-weight:800; }
        .sidebar-account-copy { min-width:0; }
        .sidebar-account-copy strong { display:block; overflow:hidden; color:#e5f3f2; font-size:12px; text-overflow:ellipsis; white-space:nowrap; }
        .sidebar-account-copy small { display:block; margin-top:3px; color:#86a8ad; font-size:10px; }
        .sidebar-logout { display:flex; min-height:38px; align-items:center; gap:11px; padding:0 10px; border:0; border-radius:9px; color:#9db9bd; background:transparent; font:inherit; font-size:12px; cursor:pointer; text-align:left; }
        .sidebar-logout:hover { color:#ffc5bf; background:rgba(248,113,113,.1); }
        .sidebar-logout svg { width:17px; height:17px; }
        .app-main { min-width:0; }
        .topbar { display:flex; min-height:82px; align-items:center; justify-content:space-between; gap:18px; padding:16px clamp(22px,3.4vw,52px); border-bottom:1px solid rgba(27,73,82,.08); background:rgba(250,253,252,.86); backdrop-filter:blur(14px); }
        .topbar-context { margin:0; color:#6f8295; font-size:13px; font-weight:600; }
        .topbar-context span { display:block; margin-bottom:4px; color:#9aa8b6; font-size:9px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .topbar-brand { display:none; }
        .top-actions { display:flex; align-items:center; gap:10px; }
        .logout-button { display:flex; min-height:38px; align-items:center; gap:8px; padding:0 12px; border:1px solid #e2e9f0; border-radius:9px; color:#64798d; background:white; font:inherit; font-size:12px; font-weight:650; cursor:pointer; }
        .logout-button:hover { color:#c43c4c; border-color:#f3cbd0; background:#fff8f8; }
        .logout-button svg { width:16px; height:16px; }
        .desktop-logout { display:none; }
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
        main { width:100%; max-width:1480px; min-height:calc(100vh - 82px); margin:0 auto; padding:clamp(27px,3.2vw,46px) clamp(22px,3.4vw,52px) 64px; background:radial-gradient(ellipse at 93% 0%,rgba(83,190,169,.08),transparent 27%),linear-gradient(180deg,#f5f9f8 0%,#f4f7fa 100%); line-height:1.55; }
        main h1, main h2, main h3 { letter-spacing:-.03em; }
        main h1 { color:#123a49; }
        .bottom-nav { display:none; }
        @media (max-width: 900px) {
            .app-shell { display:block; width:100%; padding-bottom:78px; }
            .app-sidebar { display:none; }
            .topbar { min-height:64px; gap:10px; padding:10px 16px; }
            .topbar-context { display:none; }
            .topbar-brand { display:inline-flex; margin:0; font-size:17px; }
            .brand-mark { width:29px; height:29px; border-radius:9px; }
            .brand-mark svg { width:18px; height:18px; }
            .logout-button { min-height:34px; padding:0 9px; font-size:10px; }
            .logout-button svg { width:14px; height:14px; }
            main { padding:20px 16px 28px; }
            .logout-dialog { padding:24px 18px; border-radius:17px; }
            .logout-dialog h2 { font-size:19px; }
            .logout-dialog p { font-size:12px; }
            .logout-dialog-actions button { min-height:42px; font-size:12px; }
            .bottom-nav {
                position: fixed; z-index: 10; right: 0; bottom: 0; left: 0;
                display: flex; justify-content: space-around; padding: 9px 6px calc(9px + env(safe-area-inset-bottom));
                border-top: 1px solid rgba(172,235,224,.12); border-radius:16px 16px 0 0; background:rgba(16,46,60,.97); box-shadow:0 -8px 25px rgba(11,39,52,.2); backdrop-filter:blur(16px);
            }
            .bottom-nav a { min-width:55px; color:#a3bec3; text-align:center; text-decoration:none; font-size:9px; font-weight:650; transition:color .15s ease; }
            .bottom-nav a span { display: block; margin-bottom: 4px; font-size: 17px; }
            .bottom-nav a span svg { width: 18px; height: 18px; vertical-align: middle; }
            .bottom-nav a.active { color:#73e4cc; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar">
            <a class="brand" href="{{ route('home') }}" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span><span class="brand-copy"><span>TripPlan</span><small>PHILIPPINE TRIP PLANNER</small></span></a>
            <p class="sidebar-section-label">Workspace</p>
            <nav class="sidebar-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m3.5 10 8.5-7 8.5 7v9.2a1.3 1.3 0 0 1-1.3 1.3h-5.1v-6.2h-4.2v6.2H4.8a1.3 1.3 0 0 1-1.3-1.3V10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>Home</a>
                <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore') || request()->routeIs('destinations.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.5 4.5M8.3 12.4l1.8-2 1.6 1.3 2.2-2.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Explore places</a>
                <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>My Trips</a>
                <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.5-3.4 2.9-5.2 6.5-5.2s6 1.8 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Profile</a>
                <a href="{{ route('settings.index') }}" @class(['active' => request()->routeIs('settings.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/><path d="m19.2 13.8 1.2.9-1.2 2.1-1.5-.5a7.4 7.4 0 0 1-1.6.9l-.3 1.6h-2.5l-.3-1.6a7.4 7.4 0 0 1-1.6-.9l-1.5.5-1.2-2.1 1.2-.9a7.6 7.6 0 0 1 0-1.8l-1.2-.9 1.2-2.1 1.5.5a7.4 7.4 0 0 1 1.6-.9l.3-1.6h2.5l.3 1.6a7.4 7.4 0 0 1 1.6.9l1.5-.5 1.2 2.1-1.2.9a7.6 7.6 0 0 1 0 1.8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span>Settings</a>
            </nav>
            <a class="sidebar-create" href="{{ route('trips.create') }}"><span aria-hidden="true">＋</span> Plan a new trip</a>
            <div class="sidebar-spacer"></div>
            <div class="sidebar-account">
                <span class="sidebar-avatar" aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</span>
                <div class="sidebar-account-copy"><strong>{{ auth()->user()->name }}</strong><small>TripPlan traveler</small></div>
            </div>
            <button class="sidebar-logout" type="button" data-open-logout><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10M13 8l4 4-4 4m4-4H8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Log out</button>
        </aside>
        <div class="app-main">
            <header class="topbar">
                <a class="brand topbar-brand" href="{{ route('home') }}" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span><span>TripPlan</span></a>
                <p class="topbar-context"><span>TRIPPLAN WORKSPACE</span>Plan your next adventure</p>
                <div class="top-actions"><button class="logout-button" type="button" data-open-logout><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10M13 8l4 4-4 4m4-4H8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Log out</button></div>
            </header>
            <main>@yield('content')</main>
        </div>
    </div>
    <nav class="bottom-nav" aria-label="Main navigation">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])><span>⌂</span>Home</a>
        <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore')])><span>◎</span>Explore</a>
        <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.*')])><span>▣</span>My Trips</a>
        <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.5-3.4 2.9-5.2 6.5-5.2s6 1.8 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Profile</a>
        <a href="{{ route('settings.index') }}" @class(['active' => request()->routeIs('settings.*')])><span aria-hidden="true">⚙</span>Settings</a>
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

