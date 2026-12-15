<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('tripplan-theme') || 'light';
        } catch (error) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>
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
        .topbar { position:relative; z-index:30; display:flex; min-height:82px; align-items:center; justify-content:space-between; gap:18px; padding:16px clamp(22px,3.4vw,52px); border-bottom:1px solid rgba(27,73,82,.08); background:rgba(250,253,252,.86); backdrop-filter:blur(14px); }
        .topbar-context { margin:0; color:#6f8295; font-size:13px; font-weight:600; }
        .topbar-context span { display:block; margin-bottom:4px; color:#9aa8b6; font-size:9px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .topbar-brand { display:none; }
        .top-actions { display:flex; align-items:center; gap:10px; }
        .theme-toggle { display:inline-flex; min-height:38px; align-items:center; justify-content:center; gap:8px; padding:0 12px; border:1px solid #dce8e8; border-radius:9px; color:#355867; background:#f7fbfa; font:inherit; font-size:12px; font-weight:700; cursor:pointer; transition:background .15s ease,border-color .15s ease; }
        .theme-toggle:hover { border-color:#9bcac2; background:#ecf7f4; }
        .theme-toggle svg { width:16px; height:16px; }
        .notification-menu { position:relative; }
        .notification-trigger { position:relative; display:grid; width:38px; height:38px; place-items:center; border:1px solid #dce8e8; border-radius:9px; color:#355867; background:#f7fbfa; cursor:pointer; list-style:none; }
        .notification-trigger::-webkit-details-marker { display:none; }
        .notification-trigger svg { width:18px; height:18px; }
        .notification-count { position:absolute; top:-6px; right:-6px; display:grid; min-width:18px; height:18px; place-items:center; padding:0 4px; border:2px solid #fafdfe; border-radius:99px; color:#fff; background:#e24658; font-size:9px; font-weight:800; }
        .notification-panel { position:absolute; z-index:20; top:calc(100% + 10px); right:0; width:min(360px,calc(100vw - 32px)); overflow:hidden; border:1px solid #dce8e8; border-radius:13px; background:#fff; box-shadow:0 18px 46px rgba(16,46,60,.18); }
        .notification-panel-heading { display:flex; align-items:center; justify-content:space-between; padding:13px 15px; border-bottom:1px solid #edf2f1; color:#183b49; font-size:12px; font-weight:800; }
        .notification-panel-heading span { color:#829397; font-size:10px; font-weight:600; }
        .notification-empty { margin:0; padding:20px 15px; color:#819397; font-size:12px; text-align:center; }
        .notification-item { display:grid; width:100%; gap:5px; padding:13px 15px; border:0; border-bottom:1px solid #edf2f1; color:#294b58; background:#fff; font:inherit; text-align:left; cursor:pointer; }
        .notification-item:hover { background:#f3faf8; }
        .notification-item.unread { background:#eefaf7; }
        .notification-item strong { font-size:11px; line-height:1.45; }
        .notification-item span,.notification-item small { color:#748d92; font-size:10px; line-height:1.4; }
        .notification-item small { color:#9aa9ab; }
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
            .top-actions { gap:6px; }
            .theme-toggle { min-height:34px; gap:5px; padding:0 8px; font-size:10px; }
            .theme-toggle svg { width:14px; height:14px; }
            .notification-trigger { width:34px; height:34px; }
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
            .bottom-nav a { flex:1; min-width:0; color:#a3bec3; text-align:center; text-decoration:none; font-size:9px; font-weight:650; transition:color .15s ease; }
            .bottom-nav a span { display: block; margin-bottom: 4px; font-size: 17px; }
            .bottom-nav a span svg { width: 18px; height: 18px; vertical-align: middle; }
            .bottom-nav a.active { color:#73e4cc; }
        }
    html[data-theme="dark"] { color-scheme:dark; }
    html[data-theme="dark"] body { color:#d9e6e8; background:#0c1720; }
    html[data-theme="dark"] .app-shell { background:#0c1720; }
    html[data-theme="dark"] .topbar { border-color:rgba(173,219,218,.1); background:rgba(16,35,45,.96); }
    html[data-theme="dark"] .topbar-context { color:#aec2c5; }
    html[data-theme="dark"] .topbar-context span { color:#77989d; }
    html[data-theme="dark"] main { color:#d9e6e8; background:radial-gradient(ellipse at 93% 0%,rgba(83,190,169,.08),transparent 27%),linear-gradient(180deg,#101e27 0%,#0d1822 100%); }
    html[data-theme="dark"] main h1,html[data-theme="dark"] main h2,html[data-theme="dark"] main h3 { color:#e4f0f1; }
    html[data-theme="dark"] main p,html[data-theme="dark"] main label { color:#b4c8ca; }
    html[data-theme="dark"] main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-list"]) { border-color:#2a414b; background-color:#142630; color:#d9e6e8; }
    html[data-theme="dark"] main :is(input,select,textarea) { border-color:#38525d; color:#e0ebed; background-color:#10212a; }
    html[data-theme="dark"] main :is(input,select,textarea)::placeholder { color:#829ba0; }
    html[data-theme="dark"] main :is(.search-form,.community-home-search) { border-color:#38525d; background:#10212a; }
    html[data-theme="dark"] main .search-form input,html[data-theme="dark"] main .community-home-search input { border:0; background:transparent; }
    html[data-theme="dark"] main :is(.recommended-image,.cover,.share-cover) { background-color:#203842; }
    html[data-theme="dark"] main :is(.home-section-heading p,.recommended-region-heading span,.recommended-summary,.community-home-meta,.crew-subtitle,.crew-status,.style,.settings-aside-card p,.settings-card-heading p,.share-intro p,.invite-note) { color:#91a9ad; }
    html[data-theme="dark"] main :is(.recommended-copy h3 a,.community-home-card h3 a) { color:#e0ebed; }
    html[data-theme="dark"] .theme-toggle,html[data-theme="dark"] .notification-trigger,html[data-theme="dark"] .notification-panel { border-color:#2a414b; color:#d9e6e8; background:#142630; }
    html[data-theme="dark"] .theme-toggle:hover,html[data-theme="dark"] .notification-item:hover { background:#1c3540; }
    html[data-theme="dark"] .notification-panel-heading { border-color:#2a414b; color:#e1eeee; }
    html[data-theme="dark"] .notification-item { border-color:#263e48; color:#d5e4e5; background:#142630; }
    html[data-theme="dark"] .notification-item.unread { background:#18343c; }
    html[data-theme="dark"] .notification-item span,html[data-theme="dark"] .notification-item small,html[data-theme="dark"] .notification-panel-heading span,html[data-theme="dark"] .notification-empty { color:#91a9ad; }
    html[data-theme="dark"] .logout-button { border-color:#2a414b; color:#c6d7d9; background:#142630; }
    html[data-theme="dark"] .logout-dialog { background:#142630; }
    html[data-theme="dark"] .logout-dialog h2 { color:#e4f0f1; }
    html[data-theme="dark"] .logout-dialog p { color:#a9bec1; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar">
            <a class="brand" href="{{ route('home') }}" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span><span class="brand-copy"><span>TripPlan</span><small>PHILIPPINE TRIP PLANNER</small></span></a>
            <p class="sidebar-section-label">Workspace</p>
            <nav class="sidebar-nav" aria-label="Main navigation">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'staff' ? route('staff.dashboard') : route('home')) }}" @class(['active' => request()->routeIs('home') || request()->routeIs('admin.dashboard') || request()->routeIs('staff.dashboard')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m3.5 10 8.5-7 8.5 7v9.2a1.3 1.3 0 0 1-1.3 1.3h-5.1v-6.2h-4.2v6.2H4.8a1.3 1.3 0 0 1-1.3-1.3V10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>Home</a>
                @if (auth()->user()->role === 'user')
                    <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore') || request()->routeIs('destinations.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.5 4.5M8.3 12.4l1.8-2 1.6 1.3 2.2-2.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Explore places</a>
                    <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>My Trips</a>
                @endif
                <a href="{{ route('profile') }}" @class(['active' => request()->routeIs('profile')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.5-3.4 2.9-5.2 6.5-5.2s6 1.8 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Profile</a>
                <a href="{{ route('settings.index') }}" @class(['active' => request()->routeIs('settings.*')])><span class="sidebar-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/><path d="m19.2 13.8 1.2.9-1.2 2.1-1.5-.5a7.4 7.4 0 0 1-1.6.9l-.3 1.6h-2.5l-.3-1.6a7.4 7.4 0 0 1-1.6-.9l-1.5.5-1.2-2.1 1.2-.9a7.6 7.6 0 0 1 0-1.8l-1.2-.9 1.2-2.1 1.5.5a7.4 7.4 0 0 1 1.6-.9l.3-1.6h2.5l.3 1.6a7.4 7.4 0 0 1 1.6.9l1.5-.5 1.2 2.1-1.2.9a7.6 7.6 0 0 1 0 1.8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span>Settings</a>
                <a href="{{ route('support.index') }}" @class(['active' => request()->routeIs('support.*')])><span class="sidebar-nav-icon" aria-hidden="true">?</span>{{ auth()->user()->role === 'user' ? 'Help & support' : 'Support inbox' }}</a>
                <a href="{{ route('audit-logs.index') }}" @class(['active' => request()->routeIs('audit-logs.*') || request()->routeIs('admin.audit-logs.*')])><span class="sidebar-nav-icon" aria-hidden="true">⌑</span>{{ auth()->user()->isAdmin() ? 'Audit log' : 'My activity' }}</a>
                @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
                    <div class="sidebar-nav-heading">Workspace tools</div>
                    <a href="{{ route('staff.destinations.index') }}" @class(['active' => request()->routeIs('staff.destinations.*')])><span class="sidebar-nav-icon" aria-hidden="true">⌖</span>Manage destinations</a>
                    <a href="{{ route('staff.community.index') }}" @class(['active' => request()->routeIs('staff.community.*')])><span class="sidebar-nav-icon" aria-hidden="true">▤</span>Community review</a>
                @endif
                @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
                    <div class="sidebar-nav-heading">Administration</div>
                    <a href="{{ route('admin.itineraries.index') }}" @class(['active' => request()->routeIs('admin.itineraries.*')])><span class="sidebar-nav-icon" aria-hidden="true">▤</span>User itineraries</a>
                    <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])><span class="sidebar-nav-icon" aria-hidden="true">♙</span>Manage users</a>
                    <a href="{{ route('admin.security.intrusion-alerts.index') }}" @class(['active' => request()->routeIs('admin.security.intrusion-alerts.*')])><span class="sidebar-nav-icon" aria-hidden="true">⚠</span>Intrusion alerts</a>
                    <a href="{{ route('admin.backups.index') }}" @class(['active' => request()->routeIs('admin.backups.*')])><span class="sidebar-nav-icon" aria-hidden="true">▣</span>Backup &amp; restore</a>
                @endif
            </nav>
            @if (auth()->user()->role === 'user')
                <a class="sidebar-create" href="{{ route('trips.create') }}"><span aria-hidden="true">＋</span> Plan a new trip</a>
            @endif
            <div class="sidebar-spacer"></div>
            <div class="sidebar-account">
                <span class="sidebar-avatar" aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</span>
                <div class="sidebar-account-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></div>
            </div>
            <button class="sidebar-logout" type="button" data-open-logout><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10M13 8l4 4-4 4m4-4H8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Log out</button>
        </aside>
        <div class="app-main">
            <header class="topbar">
                <a class="brand topbar-brand" href="{{ route('home') }}" aria-label="TripPlan home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M21 3 14.2 21l-3.1-7.1L4 10.8 21 3Z" fill="currentColor"/><path d="m11.1 13.9 4.3-4.3" stroke="#0879df" stroke-width="1.5" stroke-linecap="round"/></svg></span><span>TripPlan</span></a>
                <p class="topbar-context">
                    @if (auth()->user()->role === 'admin')<span>ADMIN WORKSPACE</span>Accounts &amp; operations
                    @elseif (auth()->user()->role === 'staff')<span>STAFF WORKSPACE</span>Destinations, community &amp; support
                    @else
                        <span>TRIPPLAN WORKSPACE</span>Your trips, all in one place
                    @endif
                </p>
                <div class="top-actions">
                    <details class="notification-menu">
                        <summary class="notification-trigger" aria-label="Notifications{{ $unreadNotificationCount ? ', '.$unreadNotificationCount.' unread' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @if ($unreadNotificationCount > 0)<span class="notification-count">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>@endif
                        </summary>
                        <div class="notification-panel">
                            <div class="notification-panel-heading">Notifications <span>{{ $unreadNotificationCount }} unread</span></div>
                            @forelse ($topbarNotifications as $notification)
                                <form method="POST" action="{{ route('notifications.open', $notification->id) }}">
                                    @csrf
                                    <button class="notification-item{{ $notification->read_at ? '' : ' unread' }}" type="submit">
                                        @if ($notification->type === \App\Notifications\TripInvitationNotification::class)
                                            <strong>{{ $notification->data['inviter_name'] ?? 'A TripPlan traveler' }} invited you to {{ ($notification->data['role'] ?? 'viewer') === 'editor' ? 'edit' : 'view' }} an itinerary</strong>
                                            <span>{{ $notification->data['trip_name'] ?? 'Shared itinerary' }} · {{ ($notification->data['role'] ?? 'viewer') === 'editor' ? 'Can edit' : 'Can view' }}</span>
                                        @elseif ($notification->type === \App\Notifications\AccountApprovalNotification::class && ($notification->data['event'] ?? '') === 'account_registration_pending')
                                            <strong>New account awaiting approval</strong>
                                            <span>{{ $notification->data['account_name'] }} · {{ $notification->data['account_email'] }}</span>
                                        @elseif ($notification->type === \App\Notifications\AccountApprovalNotification::class && ($notification->data['event'] ?? '') === 'account_approved')
                                            <strong>Your account has been approved</strong>
                                            <span>You now have {{ ucfirst($notification->data['role'] ?? 'user') }} access.</span>
                                        @elseif ($notification->type === \App\Notifications\AccountApprovalNotification::class && ($notification->data['event'] ?? '') === 'account_rejected')
                                            <strong>Your account request was declined</strong>
                                            <span>Contact the Admin if you think this was a mistake.</span>
                                        @elseif ($notification->type === \App\Notifications\AccountApprovalNotification::class && in_array(($notification->data['event'] ?? ''), ['account_reactivated', 'account_restored'], true))
                                            <strong>Your account is active again</strong>
                                            <span>You can sign in as {{ ucfirst($notification->data['role'] ?? 'user') }}.</span>
                                        @elseif ($notification->type === \App\Notifications\AccountApprovalNotification::class && ($notification->data['event'] ?? '') === 'account_restored_inactive')
                                            <strong>Your account data was restored</strong>
                                            <span>It still needs Admin approval before you can sign in.</span>
                                        @elseif ($notification->type === \App\Notifications\IntrusionAlertNotification::class)
                                            <strong>Intrusion alert: repeated failed logins</strong>
                                            <span>{{ $notification->data['attempts'] }} failed attempts for {{ $notification->data['email'] }} from {{ $notification->data['ip_address'] }}.</span>
                                        @else
                                            <strong>TripPlan account notification</strong>
                                            <span>Open to view the latest update.</span>
                                        @endif
                                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                                    </button>
                                </form>
                            @empty
                                <p class="notification-empty">No notifications yet.</p>
                            @endforelse
                        </div>
                    </details>
                    <button class="theme-toggle" type="button" id="theme-toggle" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.2 15.3A8.4 8.4 0 0 1 8.7 3.8a8.5 8.5 0 1 0 11.5 11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Dark mode</span>
                    </button>
                    <button class="logout-button" type="button" data-open-logout><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10M13 8l4 4-4 4m4-4H8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Log out</button>
                </div>
            </header>
            <main>@yield('content')</main>
        </div>
    </div>
    <nav class="bottom-nav" aria-label="Main navigation">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'staff' ? route('staff.dashboard') : route('home')) }}" @class(['active' => request()->routeIs('home') || request()->routeIs('admin.dashboard') || request()->routeIs('staff.dashboard')])><span>⌂</span>Home</a>
        @if (auth()->user()->role === 'user')
            <a href="{{ route('explore') }}" @class(['active' => request()->routeIs('explore')])><span>◎</span>Explore</a>
            <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.*')])><span>▣</span>My Trips</a>
            <a href="{{ route('audit-logs.index') }}" @class(['active' => request()->routeIs('audit-logs.*')])><span>⌑</span>Activity</a>
        @else
            <a href="{{ route('staff.destinations.index') }}" @class(['active' => request()->routeIs('staff.destinations.*')])><span>⌖</span>Destinations</a>
            <a href="{{ route('staff.community.index') }}" @class(['active' => request()->routeIs('staff.community.*')])><span>▤</span>Community</a>
            @if (auth()->user()->role === 'staff')<a href="{{ route('admin.dashboard') }}"><span>⚙</span>Admin</a>@endif
            @if (auth()->user()->isAdmin())<a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])><span>♙</span>Accounts</a>@endif
            <a href="{{ route('audit-logs.index') }}" @class(['active' => request()->routeIs('audit-logs.*')])><span>⌑</span>Activity</a>
            <a href="{{ route('support.index') }}" @class(['active' => request()->routeIs('support.*')])><span>?</span>Support</a>
        @endif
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
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.closest('.settings-password-wrap')?.querySelector('input')
                    ?? button.closest('.password-input-wrap')?.querySelector('input');
                if (!input) return;
                const isVisible = input.type === 'password';
                input.type = isVisible ? 'text' : 'password';
                button.textContent = isVisible ? 'Hide' : 'Show';
                button.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} password`);
                button.setAttribute('aria-pressed', String(isVisible));
            });
        });
    </script>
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
        const themeToggle = document.getElementById('theme-toggle');
        const themeToggleLabel = themeToggle.querySelector('span');

        function updateThemeToggle() {
            const isDarkMode = document.documentElement.dataset.theme === 'dark';
            themeToggle.setAttribute('aria-pressed', String(isDarkMode));
            themeToggleLabel.textContent = isDarkMode ? 'Light mode' : 'Dark mode';
        }

        updateThemeToggle();
        themeToggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = nextTheme;

            try {
                localStorage.setItem('tripplan-theme', nextTheme);
            } catch (error) {
                // The active theme still applies if browser storage is unavailable.
            }

            updateThemeToggle();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !logoutModal.hidden) {
                closeLogoutModal();
            }
        });
    </script>
    <style>
        :root {
            --tp-blue-950:#0b2545;
            --tp-blue-900:#123b68;
            --tp-blue-700:#1769c2;
            --tp-blue-600:#1d7fe2;
            --tp-blue-100:#eaf3fc;
            --tp-page:#eef5fb;
            --tp-surface:#ffffff;
            --tp-border:#d7e5f2;
            --tp-text:#17324d;
            --tp-muted:#6c8197;
        }
        body { color:var(--tp-text); background:var(--tp-page); }
        .app-shell { background:var(--tp-page); }
        .app-sidebar { border-right-color:#12385d; background:radial-gradient(circle at 0 0,rgba(66,151,236,.2),transparent 34%),linear-gradient(165deg,#123b68 0%,#0d3158 54%,#092746 100%); }
        .brand-mark { color:#0b3965; background:linear-gradient(145deg,#a6dcff,#4c9eea); box-shadow:0 7px 17px rgba(36,126,222,.2); }
        .sidebar-nav a.active { background:linear-gradient(90deg,rgba(75,157,236,.28),rgba(75,157,236,.08)); box-shadow:inset 3px 0 #68b7ff; }
        .sidebar-create { color:#0b3153; background:linear-gradient(105deg,#a4dcff,#4d9fe9); box-shadow:0 8px 20px rgba(38,126,219,.18); }
        .topbar { border-bottom-color:#dbe7f2; background:rgba(255,255,255,.9); }
        .theme-toggle,.notification-trigger { border-color:var(--tp-border); color:#315a7d; background:#f8fbff; }
        .theme-toggle:hover { border-color:#9fc7e9; background:var(--tp-blue-100); }
        .logout-button { border-color:var(--tp-border); background:var(--tp-surface); }
        main { background:radial-gradient(ellipse at 93% 0%,rgba(66,145,224,.12),transparent 27%),linear-gradient(180deg,#f5f9fe 0%,var(--tp-page) 100%); }
        main h1,main h2,main h3 { color:var(--tp-blue-950); }
        main :is(.ops-hero,.staff-welcome) { background:linear-gradient(115deg,#103d70,#1769a8 68%,#2a91b2); }
        main :is(.traveler-welcome) { border-color:#cfe1f0; background:linear-gradient(120deg,#fff 0%,#f1f7fd 70%,#e2f0fc 100%); }
        main :is(.ops-panel-head a,.ops-link,.staff-tool span:last-child,.traveler-section-head a,.traveler-trip a) { color:var(--tp-blue-700); }
        main :is(.ops-metric-icon,.ops-activity-icon,.ops-action-icon,.staff-tool-icon) { color:var(--tp-blue-700); background:var(--tp-blue-100); }
        main :is(.traveler-primary) { background:var(--tp-blue-700); }
        main :is(.traveler-primary):hover { background:#12559e; }
        main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"],[class*="-list"]) { border-color:var(--tp-border); }
        main :is(input,select,textarea) { border-color:#c9dceb; color:var(--tp-text); background:#fff; }
        main :is(button,.primary-button,.user-role-filter button,.user-role-action button,.user-approval-actions button) { background-color:var(--tp-blue-700); }
        main :is(button,.primary-button,.user-role-filter button,.user-role-action button,.user-approval-actions button):hover { background-color:#12559e; }
        .bottom-nav { background:rgba(9,39,70,.98); }
        html[data-theme="dark"] body { background:#091a2d; }
        html[data-theme="dark"] .app-shell { background:#091a2d; }
        html[data-theme="dark"] .app-sidebar { background:radial-gradient(circle at 0 0,rgba(48,128,220,.24),transparent 34%),linear-gradient(165deg,#0d3158 0%,#0a294a 54%,#071e37 100%); }
        html[data-theme="dark"] .topbar { border-bottom-color:#1b3c5d; background:rgba(10,30,51,.96); }
        html[data-theme="dark"] main { background:radial-gradient(ellipse at 93% 0%,rgba(46,126,217,.15),transparent 27%),linear-gradient(180deg,#0d2238 0%,#091a2d 100%); }
        html[data-theme="dark"] main :is(.ops-hero,.staff-welcome) { background:linear-gradient(115deg,#0d3158,#155c85 68%,#217e9c) !important; }
        html[data-theme="dark"] main :is(.ops-hero p,.staff-welcome p) { color:#d6ecff !important; }
        html[data-theme="dark"] main :is(.traveler-primary,.primary-button) { background:#247ed8 !important; }
        html[data-theme="dark"] main :is(.traveler-primary,.primary-button):hover { background:#3d94e7 !important; }
        html[data-theme="dark"] main :is(article,[class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"]):not(.ops-hero):not(.staff-welcome):not(.security-banner):not(.user-management-alert):not(.user-management-status):not(.traveler-saved) {
            border-color:#2b4651 !important;
            background-color:#142630 !important;
            color:#d9e6e8 !important;
        }
        html[data-theme="dark"] main :is(table,thead,tbody,tr,th,td) {
            border-color:#2b4651 !important;
        }
        html[data-theme="dark"] main :is(th) {
            color:#b9cccf !important;
            background-color:#192f3a !important;
        }
        html[data-theme="dark"] main :is(td,p,label,small,time,figcaption,blockquote,dd,dt) {
            color:#b9cccf;
        }
        html[data-theme="dark"] main :is(h1,h2,h3,h4,strong) {
            color:#e4f0f1;
        }
        html[data-theme="dark"] main :is(input,select,textarea) {
            border-color:#385661 !important;
            color:#e0ebed !important;
            background-color:#10212a !important;
        }
        html[data-theme="dark"] main :is(input,select,textarea)::placeholder {
            color:#91a9ad !important;
        }
        html[data-theme="dark"] main :is(.ops-metric,.ops-panel,.ops-action,.staff-stat,.staff-tool,.traveler-stat,.traveler-trip,.traveler-empty,.user-role-card,.user-table-wrap) {
            border-color:#2b4651 !important;
            background-color:#142630 !important;
            color:#d9e6e8 !important;
        }
        html[data-theme="dark"] main :is(.ops-metric strong,.staff-stat strong,.traveler-stat strong,.user-role-card strong,.user-table td,.ops-action,.staff-tool,.traveler-trip) {
            color:#e0ebed !important;
        }
        html[data-theme="dark"] main :is(.ops-metric-top,.ops-activity small,.ops-activity time,.ops-action small,.ops-action-arrow,.staff-stat span,.staff-tool p,.traveler-welcome p,.traveler-trip p,.user-management-heading p,.user-role-card span,.user-table-count,.user-account-current) {
            color:#a9bec1 !important;
        }
        html[data-theme="dark"] main :is(.ops-panel-head,.ops-activity,.user-table th,.user-table td) {
            border-color:#2b4651 !important;
        }
        html[data-theme="dark"] main :is(.ops-panel-head a,.ops-link,.staff-tool span:last-child,.traveler-shortcuts a:hover,.traveler-section-head a,.traveler-trip a) {
            color:#71d9c4 !important;
        }
        html[data-theme="dark"] main :is(.ops-action:hover,.staff-tool:hover,.traveler-shortcuts a:hover) {
            border-color:#3c796f !important;
            background-color:#1b3540 !important;
        }
        html[data-theme="dark"] main :is(.user-role-filter select,.user-role-action select,.user-approval-actions select,.user-account-controls select) {
            border-color:#385661 !important;
            color:#e0ebed !important;
            background-color:#10212a !important;
        }
        html[data-theme="dark"] main :is(.user-role-admin) { color:#a9d2ff !important; background:#173653 !important; }
        html[data-theme="dark"] main :is(.user-role-staff,.user-role-pending) { color:#f5d38a !important; background:#49391c !important; }
        html[data-theme="dark"] main :is(.user-role-user) { color:#9be3c2 !important; background:#163d32 !important; }
        html[data-theme="dark"] main :is(.user-role-rejected) { color:#ffb7be !important; background:#48252b !important; }
        html[data-theme="dark"] main :is(.security-banner.is-clear) { border-color:#28644e !important; background:#163a30 !important; color:#a6e4c4 !important; }
        html[data-theme="dark"] main :is(.security-banner.has-intrusions,.intrusion-entry,.user-management-alert) { border-color:#70404a !important; background:#3a242b !important; color:#ffc0c5 !important; }
        html[data-theme="dark"] main :is(.intrusion-entry code) { color:#ffd6d8 !important; background:#512d35 !important; }
        html[data-theme="dark"] main :is(.intrusion-entry time) { color:#e2aeb3 !important; }
        html[data-theme="dark"] main :is(.intrusion-entry button,.user-approval-actions .reject,.user-account-controls button.danger) { border-color:#8a4b54 !important; color:#ffc0c5 !important; background:#482a31 !important; }
        html[data-theme="dark"] main :is(.user-management-status,.traveler-saved) { border-color:#28644e !important; color:#a6e4c4 !important; background:#163a30 !important; }
        html[data-theme="dark"] main :is(.traveler-welcome) { border-color:#2b5559 !important; background:linear-gradient(120deg,#172a32 0%,#173a3c 70%,#1b4b46 100%) !important; }
        html[data-theme="dark"] main :is(.traveler-welcome-copy small) { color:#71d9c4 !important; }
        html[data-theme="dark"] main :is(.traveler-shortcuts a) { border-color:#2b4651 !important; color:#c5d8da !important; background:#142630 !important; }
        html[data-theme="dark"] main :is(.ops-hero,.staff-welcome) { color:#f5ffff !important; }
        .app-shell { grid-template-columns:280px minmax(0,1fr); }
        .app-sidebar { gap:10px; padding:30px 20px 21px; overflow-y:auto; scrollbar-width:thin; scrollbar-color:rgba(135,201,255,.3) transparent; }
        .brand { margin-bottom:38px; }
        .sidebar-nav { gap:6px; }
        .sidebar-nav-heading { margin:18px 11px 3px; color:#83c2f7; font-size:9px; font-weight:850; letter-spacing:.14em; text-transform:uppercase; }
        .sidebar-nav a { min-height:43px; border-radius:12px; }
        .sidebar-nav a.active { box-shadow:inset 3px 0 #71bbff,0 8px 18px rgba(0,0,0,.1); }
        .sidebar-create { min-height:49px; margin:20px 3px 24px; border-radius:13px; }
        .sidebar-account { margin-top:8px; padding:16px 8px 11px; }
        .sidebar-avatar { border-color:rgba(160,218,255,.42); background:rgba(85,164,231,.2); }
        .topbar { min-height:88px; padding-inline:clamp(28px,4vw,62px); box-shadow:0 1px 0 rgba(25,92,155,.04); }
        .topbar::after { position:absolute; right:0; bottom:-1px; left:0; height:2px; background:linear-gradient(90deg,transparent,#4a9be6 35%,#8bd8ff 65%,transparent); content:""; opacity:.42; }
        .topbar-context { position:relative; padding-left:14px; color:#355b7d; line-height:1.35; }
        .topbar-context::before { position:absolute; top:3px; bottom:3px; left:0; width:3px; border-radius:99px; background:#2b86d7; content:""; }
        .topbar-context span { color:#4385b9; }
        .top-actions { gap:9px; padding:5px; border:1px solid #dce9f5; border-radius:14px; background:rgba(247,251,255,.84); }
        .theme-toggle,.notification-trigger,.logout-button { min-height:38px; border-radius:10px; }
        .notification-trigger { width:38px; }
        main { max-width:1560px; padding:clamp(32px,4vw,56px) clamp(28px,4vw,62px) 72px; }
        main { position:relative; isolation:isolate; overflow:hidden; }
        main::before { position:absolute; z-index:0; top:0; right:0; bottom:0; left:0; background:radial-gradient(circle at 92% 8%,rgba(104,185,242,.2) 0,rgba(104,185,242,0) 22%),radial-gradient(circle at 4% 76%,rgba(65,143,222,.08) 0,rgba(65,143,222,0) 20%); content:""; pointer-events:none; }
        main::after { position:absolute; z-index:0; top:72px; right:-110px; width:330px; height:330px; border:1px dashed rgba(42,132,211,.16); border-radius:50%; content:""; pointer-events:none; }
        main > * { position:relative; z-index:1; }
        main > :first-child { animation:tp-page-enter .38s ease both; }
        main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"],[class*="-list"]) { box-shadow:0 12px 28px rgba(19,72,120,.055); }
        main :is(.ops-hero,.staff-welcome,.traveler-welcome) { position:relative; overflow:hidden; }
        main :is(.ops-hero,.staff-welcome,.traveler-welcome)::before { position:absolute; top:-115px; right:-40px; width:245px; height:245px; border:1px solid rgba(255,255,255,.18); border-radius:50%; box-shadow:0 0 0 28px rgba(255,255,255,.045),0 0 0 58px rgba(255,255,255,.03); content:""; pointer-events:none; }
        main :is(.ops-hero,.staff-welcome,.traveler-welcome) > * { position:relative; z-index:1; }
        main :is(.traveler-stat,.traveler-trip,.traveler-empty,.traveler-shortcuts a,.staff-tool,.ops-action) { transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
        main :is(.traveler-stat,.traveler-trip,.traveler-empty,.traveler-shortcuts a,.staff-tool,.ops-action):hover { transform:translateY(-3px); box-shadow:0 16px 32px rgba(19,72,120,.12); }
        @keyframes tp-page-enter { from { opacity:0; transform:translateY(7px); } to { opacity:1; transform:none; } }
        html[data-theme="dark"] .topbar { box-shadow:0 1px 0 rgba(109,181,240,.07); }
        html[data-theme="dark"] .top-actions { border-color:#214461; background:rgba(10,31,51,.72); }
        html[data-theme="dark"] .topbar-context { color:#c6dce8; }
        html[data-theme="dark"] .topbar-context span { color:#75b7e9; }
        html[data-theme="dark"] .sidebar-nav-heading { color:#76b9eb; }
        html[data-theme="dark"] main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"],[class*="-list"]) { box-shadow:0 14px 30px rgba(0,0,0,.18); }
        html[data-theme="dark"] main::before { background:radial-gradient(circle at 92% 8%,rgba(44,132,220,.2) 0,rgba(44,132,220,0) 22%),radial-gradient(circle at 4% 76%,rgba(40,101,180,.13) 0,rgba(40,101,180,0) 20%); }
        html[data-theme="dark"] main::after { border-color:rgba(91,171,239,.16); }
        html[data-theme="dark"] main :is(.traveler-stat,.traveler-trip,.traveler-empty,.traveler-shortcuts a,.staff-tool,.ops-action):hover { box-shadow:0 16px 32px rgba(0,0,0,.28); }
        @media (max-width:900px) {
            .top-actions { gap:5px; padding:3px; border-radius:11px; }
            .topbar { min-height:68px; }
            main { padding:24px 18px 34px; }
        }
        /* Bright travel palette: clear sky backgrounds, blue navigation and crisp white surfaces. */
        body { background:#edf6ff; }
        .app-shell { background:#edf6ff; }
        .app-sidebar { background:radial-gradient(circle at 8% 0,rgba(126,210,255,.32),transparent 32%),linear-gradient(165deg,#1b6db5 0%,#155797 54%,#10467d 100%); }
        .brand-copy small,.sidebar-section-label { color:#b8e4ff; }
        .sidebar-nav a { color:#e5f4ff; }
        .sidebar-nav a:hover { color:#fff; border-color:rgba(196,235,255,.35); background:rgba(255,255,255,.13); }
        .sidebar-nav a.active { color:#fff; border-color:rgba(196,235,255,.4); background:linear-gradient(90deg,rgba(126,205,255,.35),rgba(126,205,255,.12)); box-shadow:inset 3px 0 #d5f3ff,0 8px 18px rgba(4,42,83,.18); }
        .sidebar-create { color:#0d467c; background:linear-gradient(105deg,#d2f3ff,#72c7fb); box-shadow:0 8px 20px rgba(18,89,153,.22); }
        .sidebar-create:hover { box-shadow:0 11px 25px rgba(18,89,153,.3); }
        .topbar { background:rgba(255,255,255,.96); }
        .top-actions { background:#f8fcff; }
        main { background:radial-gradient(ellipse at 93% 0%,rgba(100,191,250,.22),transparent 27%),linear-gradient(180deg,#f8fcff 0%,#eaf4fd 100%); }
        main h1,main h2,main h3 { color:#0d3764; }
        main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"],[class*="-list"]) { background-color:#fff; border-color:#d4e7f7; }
        main :is(.ops-hero,.staff-welcome) { background:linear-gradient(115deg,#15548d,#1f7fc1 68%,#42b5d7); }
        main :is(.traveler-welcome) { background:linear-gradient(120deg,#fff 0%,#f4fbff 70%,#e3f4ff 100%); }
        main :is(.traveler-primary,.primary-button) { background:#176dcc; }
        main :is(.traveler-primary,.primary-button):hover { background:#1056a5; }
        html[data-theme="dark"] body { background:#153b61; }
        html[data-theme="dark"] .app-shell { background:#153b61; }
        html[data-theme="dark"] .app-sidebar { background:radial-gradient(circle at 8% 0,rgba(102,193,255,.28),transparent 32%),linear-gradient(165deg,#155b9b 0%,#124779 54%,#0e365e 100%); }
        html[data-theme="dark"] .topbar { background:rgba(22,61,98,.98); }
        html[data-theme="dark"] .top-actions { background:rgba(29,75,116,.92); }
        html[data-theme="dark"] main { background:radial-gradient(ellipse at 93% 0%,rgba(90,185,250,.2),transparent 27%),linear-gradient(180deg,#1a4873 0%,#153b61 100%); }
        html[data-theme="dark"] main :is([class*="-card"],[class*="-panel"],[class*="-box"],[class*="-wrap"],[class*="-stat"],[class*="-metric"],[class*="-tool"],[class*="-tile"],[class*="-empty"],[class*="-list"]) { background-color:#205077 !important; border-color:#4e7fa3 !important; }
        html[data-theme="dark"] main :is(.ops-hero,.staff-welcome) { background:linear-gradient(115deg,#1a5d98,#2986c3 68%,#43b3d2) !important; }
        html[data-theme="dark"] main :is(.traveler-welcome) { background:linear-gradient(120deg,#1e4d71 0%,#205b82 70%,#286f91 100%) !important; }
    </style>
</body>
</html>

