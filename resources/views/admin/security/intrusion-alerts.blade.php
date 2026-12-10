@extends('layouts.app')
@section('title', 'Intrusion alerts')
@section('content')
<style>
    .security-page{max-width:1160px;margin:0 auto;display:grid;gap:22px;color:#17384b}.security-hero{padding:26px 30px;border-radius:20px;color:#fff;background:linear-gradient(115deg,#48202a,#8f3442 68%,#bf5964)}.security-hero span{font-size:10px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;color:#ffd5d8}.security-hero h1{margin:8px 0;font-size:clamp(26px,4vw,36px)}.security-hero p{margin:0;color:#ffe8e9}.security-panel{overflow:hidden;border:1px solid #dfe9ec;border-radius:16px;background:#fff}.security-panel h2{margin:0;padding:17px 20px;border-bottom:1px solid #edf1f2;font-size:16px}.security-row{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:10px;padding:16px 20px;border-bottom:1px solid #f0f3f4}.security-row:last-child{border:0}.security-row strong{display:block;color:#263f4b;font-size:13px}.security-row p{margin:5px 0 0;color:#71858e;font-size:12px}.security-row time{color:#82929a;font-size:11px}.security-row code{padding:3px 7px;border-radius:6px;background:#f8e7e9;color:#8b2936;font-size:11px}.security-row form{grid-column:1/-1;justify-self:start;margin:0}.security-row button{min-height:34px;padding:0 12px;border:1px solid #d99ba2;border-radius:8px;color:#852c38;background:#fff;font:inherit;font-size:11px;font-weight:800;cursor:pointer}.security-row.is-focused{outline:3px solid #f1b8be;outline-offset:-3px;background:#fff5f5}.security-empty{padding:22px;color:#82929a;font-size:12px}.security-page .pagination{padding:14px 20px}.security-page a{color:#087d79}.security-alert-data{display:flex;flex-wrap:wrap;gap:8px;margin-top:9px}
</style>
<main class="security-page">
    <header class="security-hero"><span>Admin security center</span><h1>Intrusion alerts</h1><p>Review suspicious sign-in activity, account lockouts, and retry permissions.</p></header>

    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif

    @if ($focusNotification)
        <section class="security-panel" aria-label="Selected intrusion alert"><h2>Selected alert</h2>
            <article class="security-row is-focused"><div><strong>Repeated failed sign-ins for {{ $focusNotification->data['email'] ?? 'unknown account' }}</strong><p>{{ $focusNotification->data['attempts'] ?? 0 }} failed attempts detected.</p><div class="security-alert-data"><code>{{ $focusNotification->data['ip_address'] ?? 'IP unavailable' }}</code></div></div><time>{{ \Illuminate\Support\Carbon::parse($focusNotification->data['last_attempt_at'] ?? $focusNotification->created_at)->format('M j, Y g:i A') }}</time></article>
        </section>
    @endif

    <section class="security-panel"><h2>Recent intrusion alerts</h2>
        @forelse ($intrusionNotifications as $notification)
            <article class="security-row {{ $focusNotification?->id === $notification->id ? 'is-focused' : '' }}"><div><strong>{{ $notification->data['attempts'] ?? 0 }} failed sign-ins for {{ $notification->data['email'] ?? 'unknown account' }}</strong><p>Source IP</p><div class="security-alert-data"><code>{{ $notification->data['ip_address'] ?? 'IP unavailable' }}</code></div></div><time>{{ $notification->created_at->diffForHumans() }}</time></article>
        @empty<div class="security-empty">No intrusion alerts have been recorded.</div>@endforelse
        {{ $intrusionNotifications->links() }}
    </section>

    <section class="security-panel"><h2>Accounts waiting for retry permission</h2>
        @forelse ($activeLoginBlocks as $block)
            <article class="security-row"><div><strong>{{ $block->email }} · {{ $block->failed_attempts }} failed attempts</strong><p>Locked until {{ $block->locked_until->format('M j, Y g:i A') }} · IP: {{ $block->ip_address ?? 'unavailable' }}</p></div><form method="POST" action="{{ route('admin.security.login-blocks.authorize', $block) }}" onsubmit="return confirm('Allow this account to try signing in again now?')">@csrf @method('PATCH')<button type="submit">Allow retry</button></form></article>
        @empty<div class="security-empty">No accounts are currently locked.</div>@endforelse
        {{ $activeLoginBlocks->links() }}
    </section>

    <section class="security-panel"><h2>Security activity log</h2>
        @forelse ($securityLogs as $log)
            <article class="security-row"><div><strong>{{ str($log->event)->replace('_', ' ')->title() }} · {{ $log->email ?? 'Account activity' }}</strong><p>IP: {{ $log->ip_address ?? 'unavailable' }}</p></div><time>{{ $log->created_at?->format('M j, Y g:i A') }}</time></article>
        @empty<div class="security-empty">No security events have been recorded.</div>@endforelse
        {{ $securityLogs->links() }}
    </section>
</main>
@endsection
