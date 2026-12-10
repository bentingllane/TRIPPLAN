@extends('layouts.app')

@section('title', 'Share itinerary')

@push('styles')
<style>
    .share-page { max-width:1050px; margin:0 auto; }
    .share-heading { display:flex; align-items:center; gap:15px; margin-bottom:24px; }
    .share-back { color:#23445e; font-size:27px; text-decoration:none; }
    .share-heading h1 { margin:0; font-size:28px; }
    .share-trip-card { display:flex; align-items:center; gap:18px; margin-bottom:24px; padding:16px; border:1px solid #e8eef3; border-radius:16px; background:white; }
    .share-cover { width:100px; height:78px; flex:none; border-radius:11px; background:#d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&amp;auto=format&amp;fit=crop') center/cover; }
    .share-trip-card h2 { margin:0 0 6px; font-size:19px; }
    .share-trip-card p { margin:0; color:#8190a0; font-size:13px; }
    .share-intro { margin-bottom:19px; }
    .share-intro h2 { margin:0 0 7px; font-size:25px; }
    .share-intro p { margin:0; color:#8190a0; font-size:14px; }
    .share-invite-form { display:grid; grid-template-columns:minmax(0,1fr) 150px 150px; gap:10px; margin-bottom:15px; }
    .share-invite-form input, .share-invite-form select { min-height:49px; padding:0 15px; border:1px solid #dfe7ee; border-radius:10px; color:#29445e; background:white; font:inherit; font-size:13px; }
    .share-invite-form input { background:#fff; }
    .share-primary { min-height:49px; border:0; border-radius:10px; color:white; background:#0879df; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
    .share-primary:hover { background:#0565bd; }
    .share-permission-card { display:grid; grid-template-columns:minmax(0,1fr) auto; align-items:center; gap:15px; margin:18px 0 28px; padding:18px; border:1px solid #e8eef3; border-radius:14px; background:white; }
    .permission-summary { display:flex; align-items:center; gap:12px; }
    .permission-icon { color:#0879df; font-size:20px; }
    .permission-summary strong { display:block; margin-bottom:4px; font-size:14px; }
    .permission-summary span { display:block; color:#8190a0; font-size:12px; }
    .permission-control { display:flex; align-items:center; gap:12px; }
    .link-role { color:#61758a; font-size:12px; }
    .permission-control select { min-height:36px; padding:0 9px; border:1px solid #dfe7ee; border-radius:8px; color:#506a80; background:#fff; font:inherit; font-size:11px; }
    .toggle { position:relative; display:inline-block; width:48px; height:27px; }
    .toggle input { width:0; height:0; opacity:0; }
    .toggle-track { position:absolute; inset:0; border-radius:99px; background:#cad4de; cursor:pointer; transition:background .15s ease; }
    .toggle-track::before { position:absolute; bottom:3px; left:3px; width:21px; height:21px; border-radius:50%; background:white; content:""; transition:transform .15s ease; }
    .toggle input:checked + .toggle-track { background:#0879df; }
    .toggle input:checked + .toggle-track::before { transform:translateX(21px); }
    .share-url-row { display:flex; grid-column:1/-1; align-items:center; gap:12px; padding:12px 13px; border-radius:10px; color:#61758a; background:#f5f8fb; font-size:12px; }
    .share-url-row a { overflow:hidden; flex:1; color:#0879df; text-overflow:ellipsis; white-space:nowrap; text-decoration:none; }
    .copy-link { border:0; color:#0879df; background:none; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
    .share-notice { margin:0 0 15px; padding:11px 14px; border:1px solid #bce8d0; border-radius:9px; color:#176b46; background:#e9f8f0; font-size:12px; }
    .share-errors { margin:0 0 15px; padding:11px 14px 11px 30px; border-radius:9px; color:#9f2637; background:#fff0f1; font-size:12px; }
    .crew-heading { display:flex; align-items:center; justify-content:space-between; margin:0 0 13px; }
    .crew-heading h2 { margin:0; font-size:21px; }
    .crew-heading span { color:#0879df; font-size:13px; font-weight:700; }
    .crew-list { display:grid; gap:6px; margin-bottom:25px; }
    .crew-row { display:grid; grid-template-columns:42px minmax(0,1fr) 115px 125px; align-items:center; gap:12px; min-height:58px; padding:5px 8px; border-radius:11px; }
    .crew-row:hover { background:#f7f9fb; }
    .crew-avatar { display:grid; width:36px; height:36px; place-items:center; border-radius:50%; color:white; background:#1387e8; font-size:12px; font-weight:700; }
    .crew-row:nth-child(2n) .crew-avatar { background:#5396a2; }
    .crew-row:nth-child(3n) .crew-avatar { background:#8872af; }
    .crew-name { font-size:13px; font-weight:700; }
    .crew-subtitle { margin-top:3px; color:#8190a0; font-size:11px; }
    .crew-status { color:#8190a0; font-size:11px; }
    .crew-row select { min-height:34px; border:1px solid #e1e8ee; border-radius:8px; color:#61758a; background:white; font:inherit; font-size:11px; }
    .crew-role { justify-self:end; color:#8190a0; font-size:12px; }
    .pending-label { color:#bf7b1b; }
    .export-pdf { display:flex; width:100%; align-items:center; gap:11px; padding:16px 4px; border:0; border-top:1px solid #e5ebf0; color:#0879df; background:none; text-align:left; text-decoration:none; font:inherit; font-size:14px; font-weight:700; cursor:pointer; }
    .export-pdf span:last-child { margin-left:auto; font-size:20px; }
    .invite-note { margin:-4px 0 10px; color:#8190a0; font-size:11px; }
    @media(max-width:900px) {
        .share-page { padding:0 1px; }
        .share-heading { gap:9px; margin-bottom:16px; }
        .share-back { font-size:21px; }
        .share-heading h1 { font-size:16px; }
        .share-trip-card { gap:9px; margin-bottom:16px; padding:8px; border-radius:11px; }
        .share-cover { width:50px; height:50px; border-radius:8px; }
        .share-trip-card h2 { margin-bottom:4px; font-size:12px; }
        .share-trip-card p { font-size:8px; }
        .share-intro { margin-bottom:12px; }
        .share-intro h2 { margin-bottom:4px; font-size:15px; }
        .share-intro p { font-size:9px; }
        .share-invite-form { grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:7px; margin-bottom:8px; }
        .share-invite-form input, .share-invite-form select { min-height:34px; padding:0 9px; border-radius:8px; font-size:9px; }
        .share-invite-form input { grid-column:1/-1; }
        .share-primary { min-height:35px; border-radius:8px; font-size:9px; }
        .share-permission-card { grid-template-columns:minmax(0,1fr) auto; gap:8px; margin:12px 0 18px; padding:10px; border-radius:10px; }
        .permission-summary { gap:7px; }
        .permission-icon { font-size:15px; }
        .permission-summary strong { margin-bottom:3px; font-size:9px; }
        .permission-summary span { font-size:8px; }
        .permission-control { gap:6px; }
        .link-role { font-size:8px; }
        .permission-control select { min-height:28px; padding:0 5px; font-size:8px; }
        .toggle { width:36px; height:21px; }
        .toggle-track::before { bottom:2px; left:2px; width:17px; height:17px; }
        .toggle input:checked + .toggle-track::before { transform:translateX(15px); }
        .share-url-row { gap:6px; padding:8px; font-size:8px; }
        .copy-link { font-size:8px; }
        .share-notice, .share-errors { margin-bottom:10px; padding:8px 9px; font-size:9px; }
        .crew-heading { margin-bottom:8px; }
        .crew-heading h2 { font-size:14px; }
        .crew-heading span { font-size:9px; }
        .crew-list { gap:1px; margin-bottom:16px; }
        .crew-row { grid-template-columns:28px minmax(0,1fr) 62px 74px; gap:7px; min-height:39px; padding:2px 3px; }
        .crew-avatar { width:24px; height:24px; font-size:8px; }
        .crew-name { font-size:9px; }
        .crew-subtitle { margin-top:2px; font-size:7px; }
        .crew-status { font-size:7px; }
        .crew-row select { min-height:26px; font-size:8px; }
        .crew-role { font-size:8px; }
        .export-pdf { gap:7px; padding:12px 2px; font-size:9px; }
        .export-pdf span:last-child { font-size:15px; }
        .invite-note { margin:-2px 0 8px; font-size:8px; }
    }
    @media print {
        .topbar, .bottom-nav, .share-heading, .share-intro, .share-invite-form, .share-permission-card, .export-pdf { display:none !important; }
        .app-shell { max-width:none; padding:0; }
    }
</style>
@endpush

@section('content')
<section class="share-page">
    <header class="share-heading"><a class="share-back" href="{{ route('trips.show', $trip) }}" aria-label="Back to itinerary">‹</a><h1>Share itinerary</h1></header>

    <article class="share-trip-card">
        <div class="share-cover" role="img" aria-label="{{ $trip->destination }}"></div>
        <div><h2>{{ $trip->name }}</h2><p>{{ $trip->start_date->format('d M') }}–{{ $trip->end_date->format('d M Y') }} · {{ $trip->end_date->diffInDays($trip->start_date) + 1 }} days</p></div>
    </article>

    @if (session('share_status'))<p class="share-notice" role="status">{{ session('share_status') }}</p>@endif
    @if (session('invite_url'))
        <div class="share-url-row" style="margin-bottom:15px">
            <span aria-hidden="true">🔗</span>
            <a href="{{ session('invite_url') }}" target="_blank" rel="noopener noreferrer">{{ session('invite_url') }}</a>
            <button class="copy-link" type="button" data-copy-url="{{ session('invite_url') }}">Copy invite link</button>
        </div>
    @endif
    @if ($errors->any())
        <ul class="share-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    <div class="share-intro"><h2>Better together</h2><p>Bring your people along. Plan every little detail in one place.</p></div>
    <form class="share-invite-form" method="POST" action="{{ route('trips.invitations.store', $trip) }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" aria-label="Email address" required>
        <select name="role" aria-label="Invitation permission" required>
            <option value="viewer" @selected(old('role', 'viewer') === 'viewer')>Can view</option>
            <option value="editor" @selected(old('role') === 'editor')>Can edit</option>
        </select>
        <button class="share-primary" type="submit">➤ &nbsp; Send invite</button>
    </form>
    <p class="invite-note">Choose whether your invitee can view or edit. Existing accounts get an in-app notification; copy the link if email is not configured.</p>

    <form class="share-permission-card" method="POST" action="{{ route('trips.share.update', $trip) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="share_enabled" value="0">
        <div class="permission-summary">
            <span class="permission-icon" aria-hidden="true">↗</span>
            <div>
                <strong>{{ $trip->share_enabled ? 'Anyone with the link can '.($trip->share_permission === 'edit' ? 'edit' : 'view') : 'Link sharing is off' }}</strong>
                <span>{{ $trip->share_enabled ? ($trip->share_permission === 'edit' ? 'Anyone with this link can edit trip details and send messages.' : 'Anyone with this link can view the itinerary and send messages.') : 'Turn on link sharing to let people open this itinerary.' }}</span>
            </div>
        </div>
        <div class="permission-control">
            <label class="link-role" for="share-permission">Link access</label>
            <select id="share-permission" name="share_permission" aria-label="Link access permission">
                <option value="view" @selected($trip->share_permission === 'view')>Can view</option>
                <option value="edit" @selected($trip->share_permission === 'edit')>Can edit</option>
            </select>
            <label class="toggle" aria-label="Enable link sharing">
                <input type="checkbox" name="share_enabled" value="1" @checked($trip->share_enabled)>
                <span class="toggle-track"></span>
            </label>
            <button class="share-primary" type="submit" style="min-height:38px;padding:0 13px">Save</button>
        </div>
        @if ($trip->share_enabled)
            <div class="share-url-row">
                <span aria-hidden="true">🔗</span>
                <a href="{{ $shareUrl }}" target="_blank" rel="noopener noreferrer">{{ $shareUrl }}</a>
                <button class="copy-link" type="button" id="copy-link" data-share-url="{{ $shareUrl }}">Copy link</button>
            </div>
        @endif
    </form>

    <div class="crew-heading"><h2>Travel crew</h2><span>{{ 1 + $invitations->count() }} people</span></div>
    <div class="crew-list">
        <div class="crew-row">
            <span class="crew-avatar">{{ Str::upper(Str::substr($trip->user->name, 0, 1)) }}</span>
            <div><div class="crew-name">{{ $trip->user->name }}</div><div class="crew-subtitle">Trip organizer</div></div>
            <span class="crew-status">You · Owner</span>
            <span class="crew-role">Can edit</span>
        </div>
        @foreach ($invitations as $invitation)
            <div class="crew-row">
                <span class="crew-avatar">{{ Str::upper(Str::substr($invitation->email, 0, 1)) }}</span>
                <div><div class="crew-name">{{ $invitation->email }}</div><div class="crew-subtitle">{{ ucfirst($invitation->status) }}</div></div>
                <span class="crew-status pending-label">Pending</span>
                <span class="crew-role">Can {{ $invitation->role === 'editor' ? 'edit' : 'view' }}</span>
            </div>
        @endforeach
    </div>

    <a class="export-pdf" href="{{ route('trips.print', $trip) }}" target="_blank" rel="noopener"><span aria-hidden="true">⇩</span> Export itinerary as PDF <span aria-hidden="true">›</span></a>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-copy-url], #copy-link').forEach((copyLinkButton) => {
        copyLinkButton.addEventListener('click', async () => {
            const shareUrl = copyLinkButton.dataset.copyUrl || copyLinkButton.dataset.shareUrl;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(shareUrl);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = shareUrl;
                    temporaryInput.setAttribute('readonly', '');
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.left = '-9999px';
                    document.body.append(temporaryInput);
                    temporaryInput.select();
                    const copied = document.execCommand('copy');
                    temporaryInput.remove();

                    if (!copied) {
                        throw new Error('Clipboard copy was unavailable.');
                    }
                }

                copyLinkButton.textContent = 'Copied';
            } catch {
                copyLinkButton.textContent = 'Copy unavailable';
            }
        });
    });

</script>
@endpush
