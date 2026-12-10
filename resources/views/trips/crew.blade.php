@extends('layouts.app')

@section('title', 'Travel crew')

@push('styles')
<style>
    .crew-page { max-width:1100px; margin:0 auto; }
    .crew-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
    .crew-head h1 { margin:0; font-size:29px; }
    .crew-head p { margin:5px 0 0; color:#8291a0; font-size:13px; }
    .crew-actions { display:flex; gap:10px; }
    .crew-actions a, .crew-actions button { min-height:42px; padding:0 16px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #dfe7ee; border-radius:10px; color:#0879df; background:#fff; text-decoration:none; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
    .crew-actions .invite-button { border-color:#0879df; color:#fff; background:#0879df; }
    .trip-crew-card { display:grid; grid-template-columns:300px minmax(0,1fr); overflow:hidden; margin-bottom:18px; border:1px solid #e7edf2; border-radius:17px; background:white; }
    .crew-cover { min-height:190px; background:linear-gradient(0deg,rgba(16,42,64,.2),rgba(16,42,64,.02)),url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=900&auto=format&fit=crop') center/cover; }
    .crew-trip-info { align-self:center; padding:24px 30px; }
    .crew-trip-info h2 { margin:0 0 9px; font-size:23px; }
    .crew-trip-info p { margin:0 0 12px; color:#8090a0; font-size:13px; }
    .crew-travelers { display:flex; align-items:center; gap:8px; color:#77899a; font-size:12px; }
    .crew-count { color:#0879df; font-weight:700; }
    .member-avatar { display:grid; width:34px; height:34px; place-items:center; border-radius:50%; color:#fff; background:#0879df; font-size:11px; font-weight:700; }
    .member-avatar.pending { color:#60768a; background:#eaf0f5; }
    .crew-tabs { display:flex; gap:38px; margin-bottom:19px; border-bottom:1px solid #e1e8ee; }
    .crew-tab { position:relative; min-width:120px; padding:14px 2px; border:0; color:#6f8295; background:none; font:inherit; font-size:14px; cursor:pointer; }
    .crew-tab.is-active { color:#0879df; font-weight:700; }
    .crew-tab.is-active::after { position:absolute; right:0; bottom:-1px; left:0; height:3px; border-radius:3px; background:#0879df; content:''; }
    .crew-panel { display:none; }
    .crew-panel.is-active { display:block; }
    .crew-content { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:20px; align-items:start; }
    .crew-feed, .crew-roster, .crew-invite, .crew-itinerary, .crew-expenses { padding:20px; border:1px solid #e7edf2; border-radius:15px; background:#fff; }
    .crew-feed h2, .crew-roster h2, .crew-invite h2, .crew-itinerary h2, .crew-expenses h2 { margin:0 0 15px; font-size:18px; }
    .feed-item { display:grid; grid-template-columns:38px minmax(0,1fr); gap:12px; padding:12px 0; border-top:1px solid #f0f3f6; }
    .feed-avatar { display:grid; width:34px; height:34px; place-items:center; border-radius:50%; color:#fff; background:#548fa2; font-size:10px; font-weight:700; }
    .feed-item strong { display:block; margin-bottom:4px; font-size:13px; }
    .feed-item p { margin:0; color:#8291a0; font-size:12px; line-height:1.5; }
    .crew-roster { margin-bottom:15px; }
    .roster-row { display:flex; align-items:center; gap:10px; padding:10px 0; border-top:1px solid #f0f3f6; }
    .roster-row strong { display:block; font-size:12px; }
    .roster-row small { display:block; margin-top:3px; color:#8190a0; font-size:10px; }
    .roster-status { margin-left:auto; color:#0879df; font-size:10px; }
    .crew-invite p { margin:0 0 12px; color:#8190a0; font-size:12px; line-height:1.5; }
    .crew-invite input, .crew-invite select { width:100%; min-height:41px; margin-bottom:10px; padding:9px 11px; border:1px solid #dfe7ee; border-radius:8px; background:#fff; font:inherit; font-size:12px; }
    .crew-invite button { width:100%; min-height:42px; border:0; border-radius:9px; color:white; background:#0879df; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
    .crew-success, .crew-errors { margin:0 0 14px; padding:12px 15px; border-radius:9px; color:#176b46; background:#e9f8f0; font-size:13px; }
    .crew-errors { color:#9f2637; background:#fff0f1; }
    .activity-row, .expense-row { display:flex; align-items:center; justify-content:space-between; gap:15px; padding:14px 0; border-top:1px solid #f0f3f6; font-size:13px; }
    .activity-row span:last-child, .expense-row span:last-child { color:#74889a; font-size:12px; }
    .empty-crew { padding:18px 0; color:#8190a0; font-size:13px; }
    .crew-message-list { max-height:280px; overflow:auto; margin:14px 0; }
    .crew-message { margin:9px 0; padding:11px 13px; border-radius:12px; background:#f2f6fa; }
    .crew-message strong { display:block; margin-bottom:4px; font-size:12px; }
    .crew-message p { margin:0; font-size:13px; line-height:1.5; overflow-wrap:anywhere; }
    .crew-message time { display:block; margin-top:5px; color:#8291a0; font-size:10px; }
    .crew-message-form { display:flex; gap:9px; padding:8px; border:1px solid #e1e8ee; border-radius:12px; }
    .crew-message-form input { min-width:0; flex:1; border:0; outline:0; font:inherit; font-size:13px; }
    .crew-message-form button { width:40px; border:0; border-radius:9px; color:white; background:#0879df; font-size:18px; cursor:pointer; }
    @media(max-width:900px) { .crew-page { padding:0 1px; } .crew-head { align-items:flex-start; margin-bottom:12px; } .crew-head h1 { font-size:16px; } .crew-head p { font-size:8px; } .crew-actions { gap:5px; } .crew-actions a,.crew-actions button { min-height:31px; padding:0 8px; border-radius:7px; font-size:8px; } .trip-crew-card { grid-template-columns:1fr; margin-bottom:11px; border-radius:12px; } .crew-cover { min-height:95px; } .crew-trip-info { padding:11px 13px; } .crew-trip-info h2 { margin-bottom:5px; font-size:13px; } .crew-trip-info p { margin-bottom:7px; font-size:8px; } .crew-travelers { gap:5px; font-size:8px; } .member-avatar { width:25px; height:25px; font-size:8px; } .crew-tabs { gap:15px; margin-bottom:12px; } .crew-tab { min-width:70px; padding:9px 2px; font-size:9px; } .crew-content { grid-template-columns:1fr; gap:10px; } .crew-feed,.crew-roster,.crew-invite,.crew-itinerary,.crew-expenses { padding:12px; border-radius:11px; } .crew-feed h2,.crew-roster h2,.crew-invite h2,.crew-itinerary h2,.crew-expenses h2 { margin-bottom:9px; font-size:12px; } .feed-item { grid-template-columns:28px 1fr; gap:8px; padding:8px 0; } .feed-avatar { width:25px;height:25px;font-size:8px; } .feed-item strong,.roster-row strong { font-size:9px; } .feed-item p { font-size:8px; } .roster-row { gap:7px; padding:7px 0; } .roster-row small,.roster-status { font-size:7px; } .crew-invite p,.crew-invite input,.crew-invite select,.crew-invite button { font-size:9px; } .crew-invite input,.crew-invite select { min-height:34px; } .crew-invite button { min-height:34px; } .activity-row,.expense-row { padding:10px 0; font-size:9px; } .activity-row span:last-child,.expense-row span:last-child { font-size:8px; } .crew-message { padding:8px 9px; } .crew-message strong { font-size:8px; } .crew-message p { font-size:9px; } .crew-message-form input { font-size:9px; } }
</style>
@endpush

@section('content')
<section class="crew-page">
    <header class="crew-head"><div><h1>Travel crew</h1><p>{{ $trip->destination }}</p></div><div class="crew-actions"><a href="{{ route('trips.show', $trip) }}"><span aria-hidden="true">&lsaquo;</span>&nbsp; Back to itinerary</a><button type="button" id="invite-jump" class="invite-button">+ Invite crew</button></div></header>
    @if (session('share_status'))<p class="crew-success" role="status">{{ session('share_status') }}</p>@endif
    @if ($errors->any())<ul class="crew-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <article class="trip-crew-card"><div class="crew-cover" role="img" aria-label="Travel destination"></div><div class="crew-trip-info"><h2>{{ $trip->name }}</h2><p>{{ $trip->start_date->format('d M Y') }} - {{ $trip->end_date->format('d M Y') }} &middot; {{ count($trip->activities ?? []) }} activities</p><div class="crew-travelers"><span class="member-avatar">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</span><span class="crew-count">{{ $trip->travelers }} travelers</span><span>{{ $invitations->count() }} invitations</span></div></div></article>
    <nav class="crew-tabs" aria-label="Trip crew sections"><button class="crew-tab is-active" type="button" data-crew-tab="updates">Updates</button><button class="crew-tab" type="button" data-crew-tab="itinerary">Itinerary</button><button class="crew-tab" type="button" data-crew-tab="expenses">Expenses</button></nav>
    <section class="crew-panel is-active" data-crew-panel="updates"><div class="crew-content"><div class="crew-feed"><h2>The latest from your crew</h2>
        <div class="feed-item"><span class="feed-avatar">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</span><div><strong>{{ auth()->user()->name }} planned this trip</strong><p>{{ $trip->name }} is ready for your crew. Add people below to share the itinerary.</p></div></div>
        @foreach ($invitations as $invitation)<div class="feed-item"><span class="feed-avatar">{{ strtoupper(substr($invitation->email, 0, 1)) }}</span><div><strong>Invite sent to {{ $invitation->email }}</strong><p>{{ ucfirst($invitation->role) }} access &middot; {{ ucfirst($invitation->status) }}</p></div></div>@endforeach
        @forelse ($expenses->take(3) as $expense)<div class="feed-item"><span class="feed-avatar">{{ strtoupper(substr($expense->user->name, 0, 1)) }}</span><div><strong>{{ $expense->user->name }} added {{ $expense->name }}</strong><p>PHP {{ number_format($expense->amount) }} &middot; {{ $expense->expense_date->format('d M') }}</p></div></div>@empty<div class="empty-crew">New crew updates will show here as trip details and expenses are added.</div>@endforelse
        <div class="crew-message-list" id="crew-chat-list" data-messages-url="{{ route('trips.messages.index', $trip) }}" aria-live="polite">@forelse ($messages as $message)<article class="crew-message"><strong>{{ $message->display_name }}</strong><p>{{ $message->body }}</p><time>{{ $message->created_at->format('d M, g:i A') }}</time></article>@empty<p class="empty-crew">No messages yet. Send the first update to your crew.</p>@endforelse</div>
        <form class="crew-message-form" id="crew-message-form" method="POST" action="{{ route('trips.messages.store', $trip) }}">@csrf<input name="body" maxlength="1000" placeholder="Message your crew..." required><button type="submit" aria-label="Send message">&rsaquo;</button></form><p id="crew-chat-status" role="status" aria-live="polite"></p>
    </div><aside><section class="crew-roster"><h2>Travel crew</h2><div class="roster-row"><span class="member-avatar">{{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</span><div><strong>{{ auth()->user()->name }}</strong><small>Trip organizer</small></div><span class="roster-status">Owner</span></div>
        @foreach ($invitations as $invitation)<div class="roster-row"><span class="member-avatar pending">{{ strtoupper(substr($invitation->email, 0, 1)) }}</span><div><strong>{{ $invitation->email }}</strong><small>{{ ucfirst($invitation->role) }}</small></div><span class="roster-status">{{ ucfirst($invitation->status) }}</span></div>@endforeach
    </section><section class="crew-invite" id="crew-invite"><h2>Bring your people along</h2><p>Save an invitation for a travel companion. Email delivery is not set up yet.</p><form method="POST" action="{{ route('trips.invitations.store', $trip) }}">@csrf<input type="email" name="email" placeholder="Enter email address" value="{{ old('email') }}" required><select name="role"><option value="editor">Can edit</option><option value="viewer">Can view</option></select><button type="submit">Save invitation</button></form><p style="margin-top:12px"><a href="{{ route('trips.share', $trip) }}">Sharing settings</a></p></section></aside></div></section>
    <section class="crew-panel" data-crew-panel="itinerary"><div class="crew-itinerary"><h2>Planned activities</h2>@forelse ($activities as $activity)<div class="activity-row"><strong>{{ $activity }}</strong><span>{{ $trip->activity_date?->format('D, d M') ?? $trip->start_date->format('D, d M') }}</span></div>@empty<div class="empty-crew">No activities have been added yet.</div>@endforelse<a href="{{ route('trips.show', $trip) }}">Open full itinerary</a></div></section>
    <section class="crew-panel" data-crew-panel="expenses"><div class="crew-expenses"><h2>Recent expenses</h2>@forelse ($expenses as $expense)<div class="expense-row"><div><strong>{{ $expense->name }}</strong><br><span>{{ ucfirst($expense->category) }} &middot; Paid by {{ $expense->user->name }}</span></div><span>PHP {{ number_format($expense->amount) }}</span></div>@empty<div class="empty-crew">No expenses recorded yet.</div>@endforelse<a href="{{ route('trips.budget', $trip) }}">Open budget &amp; expenses</a></div></section>
</section>
@endsection

@push('scripts')
<script>
    const crewChatList = document.getElementById('crew-chat-list');
    const crewChatForm = document.getElementById('crew-message-form');
    const crewChatStatus = document.getElementById('crew-chat-status');
    let crewChatLoaded = false;

    function renderCrewMessages(messages) {
        const shouldStickToBottom = !crewChatLoaded || crewChatList.scrollHeight - crewChatList.scrollTop - crewChatList.clientHeight < 48;
        crewChatList.replaceChildren();

        if (messages.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'empty-crew';
            emptyMessage.textContent = 'No messages yet. Send the first update to your crew.';
            crewChatList.append(emptyMessage);
        }

        messages.forEach((message) => {
            const article = document.createElement('article');
            article.className = 'crew-message';
            const author = document.createElement('strong');
            author.textContent = message.author;
            const body = document.createElement('p');
            body.textContent = message.body;
            const timestamp = document.createElement('time');
            timestamp.textContent = new Date(message.created_at).toLocaleString();
            article.append(author, body, timestamp);
            crewChatList.append(article);
        });

        crewChatLoaded = true;
        if (shouldStickToBottom) {
            crewChatList.scrollTop = crewChatList.scrollHeight;
        }
    }

    async function refreshCrewMessages() {
        if (document.hidden) {
            return;
        }

        try {
            const response = await fetch(crewChatList.dataset.messagesUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (response.ok) {
                const data = await response.json();
                renderCrewMessages(data.messages);
                crewChatStatus.textContent = '';
            } else {
                crewChatStatus.textContent = 'Could not load messages. Refresh the page and try again.';
            }
        } catch (error) {
            crewChatStatus.textContent = 'Connection interrupted. Reconnecting…';
        }
    }

    crewChatForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const sendButton = crewChatForm.querySelector('button[type="submit"]');
        const messageInput = crewChatForm.elements.body;
        sendButton.disabled = true;
        crewChatStatus.textContent = 'Sending…';

        try {
            const response = await fetch(crewChatForm.action, {
                method: 'POST',
                body: new FormData(crewChatForm),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (!response.ok) {
                crewChatStatus.textContent = 'Could not send this message. Please try again.';
                return;
            }

            messageInput.value = '';
            await refreshCrewMessages();
            messageInput.focus();
        } catch (error) {
            crewChatStatus.textContent = 'Connection interrupted. Your message may not have been sent.';
        } finally {
            sendButton.disabled = false;
        }
    });

    refreshCrewMessages();
    window.setInterval(refreshCrewMessages, 3000);
    window.addEventListener('focus', refreshCrewMessages);

    document.querySelectorAll('[data-crew-tab]').forEach((button) => button.addEventListener('click', () => {
        document.querySelectorAll('[data-crew-tab]').forEach((tab) => tab.classList.toggle('is-active', tab === button));
        document.querySelectorAll('[data-crew-panel]').forEach((panel) => panel.classList.toggle('is-active', panel.dataset.crewPanel === button.dataset.crewTab));
    }));
    document.getElementById('invite-jump').addEventListener('click', () => document.getElementById('crew-invite').scrollIntoView({ behavior: 'smooth', block: 'center' }));
</script>
@endpush
