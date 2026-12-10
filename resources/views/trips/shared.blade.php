@extends(auth()->check() ? 'layouts.app' : 'layouts.shared')

@section('title', $trip->name)

@push('styles')
<style>
    .shared-page { width:min(100%,920px); margin:0 auto; }
    .shared-back { display:inline-flex; min-height:38px; align-items:center; gap:7px; margin-bottom:16px; padding:0 12px; border:1px solid #dce5ed; border-radius:9px; color:#0879df; background:#fff; font-size:12px; font-weight:700; text-decoration:none; }
    .trip-card { display:grid; grid-template-columns:280px minmax(0,1fr); gap:25px; padding:20px; border:1px solid #e7edf2; border-radius:18px; background:white; box-shadow:0 8px 24px rgba(24,52,79,.06); }
    .cover { min-height:220px; border-radius:13px; background:#d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=900&amp;auto=format&amp;fit=crop') center/cover; }
    .trip-copy { align-self:center; }
    .shared-label { margin:0 0 12px; color:#0879df; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.06em; }
    .shared-page h1 { margin:0 0 9px; font-size:34px; }
    .trip-copy p { color:#718096; line-height:1.6; }
    .trip-meta { font-size:14px; }
    .shared-page h2 { margin:30px 0 13px; font-size:23px; }
    .activities { display:grid; gap:10px; }
    .activity { display:flex; align-items:center; justify-content:space-between; gap:15px; padding:15px 18px; border:1px solid #e7edf2; border-radius:12px; background:white; }
    .activity span { color:#0879df; font-size:13px; font-weight:700; }
    .style { color:#718096; font-size:13px; }
    .shared-panel { margin-top:26px; padding:20px; border:1px solid #e7edf2; border-radius:14px; background:#fff; }
    .shared-panel h2 { margin:0 0 14px; }
    .shared-form { display:grid; gap:10px; }
    .shared-form input,.shared-form textarea,.shared-form select { width:100%; padding:11px; border:1px solid #dbe4ec; border-radius:8px; font:inherit; }
    .shared-form button { min-height:42px; padding:0 14px; border:0; border-radius:8px; color:#fff; background:#0879df; font-weight:700; cursor:pointer; }
    .shared-message { padding:11px 0; border-top:1px solid #edf1f4; }
    .shared-message p { margin:5px 0 0; white-space:pre-wrap; overflow-wrap:anywhere; }
    .shared-notice { color:#176b46; }
    .activity-editor { display:grid; gap:10px; margin-bottom:25px; }
    .chat-message-list { max-height:360px; overflow-y:auto; overscroll-behavior:contain; margin:14px 0; padding-right:5px; }
    .chat-status { min-height:1.4em; margin:8px 0 0; color:#718096; font-size:12px; }
    @media(max-width:650px) { .trip-card{grid-template-columns:1fr;gap:15px;padding:12px}.cover{min-height:170px}.trip-copy{padding:2px 6px 8px}.shared-page h1{font-size:25px}.shared-page h2{margin-top:22px;font-size:18px}.activity{padding:12px;font-size:12px}.activity span,.style{font-size:10px} }
    html[data-theme="dark"] .shared-page .trip-card,html[data-theme="dark"] .shared-page .activity,html[data-theme="dark"] .shared-page .shared-panel { border-color:#2a414b; background:#142630; color:#d9e6e8; }
    html[data-theme="dark"] .shared-page .shared-form button { color:#fff; }
</style>
@endpush

@section('content')
<section class="shared-page">
    <a class="shared-back" href="{{ auth()->check() ? route('home') : route('login') }}"><span aria-hidden="true">&lsaquo;</span> Back to TripPlan</a>
    @if (session('shared_status'))<p class="shared-notice" role="status">{{ session('shared_status') }}</p>@endif
    @if ($errors->any())<div class="shared-panel" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <article class="trip-card">
        <div class="cover" role="img" aria-label="{{ $trip->destination }}"></div>
        <div class="trip-copy">
            <p class="shared-label">{{ isset($invitation) ? 'Trip invitation' : 'Shared itinerary' }}</p>
            <h1>{{ $trip->name }}</h1>
            <p class="trip-meta">{{ $trip->destination }}<br>{{ $trip->start_date->format('d M Y') }} &ndash; {{ $trip->end_date->format('d M Y') }} &middot; {{ $trip->travelers }} travelers</p>
            <p>Travel style: {{ ucfirst($trip->travel_style) }}</p>
        </div>
    </article>

    <h2>Planned activities</h2>
    <div class="activities">
        @forelse ($trip->activities ?? [] as $activity)
            <div class="activity"><strong>{{ $activity }}</strong><span>Day of itinerary</span></div>
        @empty
            <div class="activity"><strong>Activities are still being planned</strong><span>TripPlan</span></div>
        @endforelse
    </div>

    @if (isset($invitation) && auth()->check() && (Str::lower(auth()->user()->email) === $invitation->email || ($isTripOwner ?? false)))
        <a class="shared-back" href="{{ route('trips.budget', $trip) }}">View trip budget &amp; expenses</a>
    @endif
    @if ((! isset($invitation) && $trip->share_permission === 'edit') || (isset($invitation) && $invitation->role === 'editor' && auth()->check() && Str::lower(auth()->user()->email) === $invitation->email))
        <section class="shared-panel" aria-label="Edit shared trip">
            <h2>Edit this itinerary</h2>
            <form class="shared-form activity-editor" method="POST" action="{{ isset($accountInvitation) ? route('trip-invitations.account.update', $invitation) : route('shared.update', request()->route('token')) }}">
                @csrf
                @method('PATCH')
                <label>Trip name<input name="name" value="{{ old('name', $trip->name) }}" required maxlength="120"></label>
                <label>Destination<input name="destination" value="{{ old('destination', $trip->destination) }}" required maxlength="160"></label>
                <label>Travel style<select name="travel_style"><option value="relaxed" @selected($trip->travel_style === 'relaxed')>Relaxed</option><option value="adventure" @selected($trip->travel_style === 'adventure')>Adventure</option><option value="culture" @selected($trip->travel_style === 'culture')>Culture</option></select></label>
                <label>Activities, one per line<textarea name="activities_text" rows="4">{{ implode("\n", $trip->activities ?? []) }}</textarea></label>
                <button type="submit">Save itinerary</button>
            </form>
        </section>
    @elseif (isset($invitation) && $invitation->role === 'editor' && (! auth()->check() || (Str::lower(auth()->user()->email) !== $invitation->email && ! ($isTripOwner ?? false))))
        <p class="style">This invite includes edit access. <a href="{{ route('login') }}">Sign in with {{ $invitation->email }}, then open the invitation again.</a></p>
    @elseif (! isset($invitation))
        <p class="style">Shared with view-only access.</p>
    @endif

    <section class="shared-panel" id="shared-messages" aria-label="Messages about this itinerary" data-messages-url="{{ isset($accountInvitation) ? route('trip-invitations.account.messages.index', $invitation) : (isset($invitation) ? route('trip-invitations.messages.index', request()->route('token')) : route('shared.messages.index', request()->route('token'))) }}">
        <h2>Messages</h2>
        <div class="chat-message-list" data-chat-list aria-live="polite">
            @forelse ($messages as $message)
                <article class="shared-message"><strong>{{ $message->display_name }}</strong><span class="style"> &middot; {{ $message->created_at->format('d M, g:i a') }}</span><p>{{ $message->body }}</p></article>
            @empty
                <p class="style">No messages yet. Start the conversation.</p>
            @endforelse
        </div>
        <form class="shared-form" data-chat-form method="POST" action="{{ isset($accountInvitation) ? route('trip-invitations.account.messages.store', $invitation) : (isset($invitation) ? route('trip-invitations.messages.store', request()->route('token')) : route('shared.messages.store', request()->route('token'))) }}">
            @csrf
            @if (! isset($accountInvitation))<label>Your name<input name="author_name" value="{{ old('author_name', auth()->user()?->name) }}" maxlength="80" required></label>@endif
            <label>Message<textarea name="body" rows="3" maxlength="1000" required>{{ old('body') }}</textarea></label>
            <button type="submit">Send message</button>
        </form>
        <p class="chat-status" data-chat-status role="status" aria-live="polite"></p>
    </section>
</section>
@endsection

@push('scripts')
<script>
    const chatPanel = document.getElementById('shared-messages');
    const chatList = chatPanel.querySelector('[data-chat-list]');
    const chatForm = chatPanel.querySelector('[data-chat-form]');
    const chatStatus = chatPanel.querySelector('[data-chat-status]');
    let chatLoaded = false;

    function renderChatMessages(messages) {
        const shouldStickToBottom = !chatLoaded || chatList.scrollHeight - chatList.scrollTop - chatList.clientHeight < 48;
        chatList.replaceChildren();

        if (messages.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'style';
            emptyMessage.textContent = 'No messages yet. Start the conversation.';
            chatList.append(emptyMessage);
        }

        messages.forEach((message) => {
            const article = document.createElement('article');
            article.className = 'shared-message';
            const author = document.createElement('strong');
            author.textContent = message.author;
            const timestamp = document.createElement('span');
            timestamp.className = 'style';
            timestamp.textContent = ` · ${new Date(message.created_at).toLocaleString()}`;
            const body = document.createElement('p');
            body.textContent = message.body;
            article.append(author, timestamp, body);
            chatList.append(article);
        });

        chatLoaded = true;
        if (shouldStickToBottom) {
            chatList.scrollTop = chatList.scrollHeight;
        }
    }

    async function refreshChatMessages() {
        if (document.hidden) {
            return;
        }

        try {
            const response = await fetch(chatPanel.dataset.messagesUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (response.ok) {
                const data = await response.json();
                renderChatMessages(data.messages);
            } else {
                chatStatus.textContent = 'Could not load messages. Refresh the page and try again.';
                return;
            }
        } catch (error) {
            chatStatus.textContent = 'Connection interrupted. Reconnecting…';
            return;
        }

        chatStatus.textContent = '';
    }

    chatForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const submitButton = chatForm.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        chatStatus.textContent = 'Sending…';

        try {
            const response = await fetch(chatForm.action, {
                method: 'POST',
                body: new FormData(chatForm),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (!response.ok) {
                const data = await response.json().catch(() => ({}));
                const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
                chatStatus.textContent = firstError || 'Could not send this message. Please try again.';
                return;
            }

            chatForm.elements.body.value = '';
            chatStatus.textContent = 'Message sent.';
            await refreshChatMessages();
            chatForm.elements.body.focus();
        } catch (error) {
            chatStatus.textContent = 'Connection interrupted. Your message may not have been sent.';
        } finally {
            submitButton.disabled = false;
        }
    });

    refreshChatMessages();
    window.setInterval(refreshChatMessages, 3000);
    window.addEventListener('focus', refreshChatMessages);
</script>
@endpush
