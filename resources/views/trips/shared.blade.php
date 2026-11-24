<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $trip->name }} | Shared TripPlan itinerary</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; padding:36px; color:#17324d; background:#eef3f7; font-family:Arial,sans-serif; }
        main { width:min(100%,920px); margin:0 auto; }
        .brand { margin-bottom:28px; color:#0879df; font-size:20px; font-weight:800; }
        .shared-back { display:inline-flex; min-height:38px; align-items:center; gap:7px; margin-bottom:16px; padding:0 12px; border:1px solid #dce5ed; border-radius:9px; color:#0879df; background:#fff; font-size:12px; font-weight:700; text-decoration:none; }
        .trip-card { display:grid; grid-template-columns:280px minmax(0,1fr); gap:25px; padding:20px; border:1px solid #e7edf2; border-radius:18px; background:white; box-shadow:0 8px 24px rgba(24,52,79,.06); }
        .cover { min-height:220px; border-radius:13px; background:#d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=900&amp;auto=format&amp;fit=crop') center/cover; }
        .trip-copy { align-self:center; }
        .shared-label { margin:0 0 12px; color:#0879df; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.06em; }
        h1 { margin:0 0 9px; font-size:34px; }
        .trip-copy p { color:#718096; line-height:1.6; }
        .trip-meta { font-size:14px; }
        h2 { margin:30px 0 13px; font-size:23px; }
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
        .shared-message p { margin:5px 0 0; white-space:pre-wrap; }
        .shared-notice { color:#176b46; }
        .activity-editor { display:grid; gap:10px; margin-bottom:25px; }
        @media(max-width:650px) { body{padding:18px}.trip-card{grid-template-columns:1fr;gap:15px;padding:12px}.cover{min-height:170px}.trip-copy{padding:2px 6px 8px}h1{font-size:25px}h2{margin-top:22px;font-size:18px}.activity{padding:12px;font-size:12px}.activity span,.style{font-size:10px} }
    </style>
</head>
<body>
    <main>
        <div class="brand">✈ TripPlan</div>
        <a class="shared-back" href="{{ route('login') }}"><span aria-hidden="true">&lsaquo;</span> Back to TripPlan</a>
        @if (session('shared_status'))<p class="shared-notice" role="status">{{ session('shared_status') }}</p>@endif
        @if ($errors->any())<div class="shared-panel" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <article class="trip-card">
            <div class="cover" role="img" aria-label="{{ $trip->destination }}"></div>
            <div class="trip-copy">
                <p class="shared-label">{{ isset($invitation) ? 'Trip invitation' : 'Shared itinerary' }}</p>
                <h1>{{ $trip->name }}</h1>
                <p class="trip-meta">{{ $trip->destination }}<br>{{ $trip->start_date->format('d M Y') }} – {{ $trip->end_date->format('d M Y') }} · {{ $trip->travelers }} travelers</p>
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
        @if (! isset($invitation) && $trip->share_permission === 'edit')
            <section class="shared-panel" aria-label="Edit shared trip">
                <h2>Edit this itinerary</h2>
                <form class="shared-form activity-editor" method="POST" action="{{ route('shared.update', request()->route('token')) }}">
                    @csrf
                    @method('PATCH')
                    <label>Trip name<input name="name" value="{{ old('name', $trip->name) }}" required maxlength="120"></label>
                    <label>Destination<input name="destination" value="{{ old('destination', $trip->destination) }}" required maxlength="160"></label>
                    <label>Travel style<select name="travel_style"><option value="relaxed" @selected($trip->travel_style === 'relaxed')>Relaxed</option><option value="adventure" @selected($trip->travel_style === 'adventure')>Adventure</option><option value="culture" @selected($trip->travel_style === 'culture')>Culture</option></select></label>
                    <label>Activities, one per line<textarea name="activities_text" rows="4">{{ implode("\n", $trip->activities ?? []) }}</textarea></label>
                    <button type="submit">Save itinerary</button>
                </form>
            </section>
        @elseif (! isset($invitation))
            <p class="style">Shared with view-only access.</p>
        @endif

        @if (! isset($invitation))
        <section class="shared-panel" id="shared-messages" aria-label="Messages about this itinerary">
            <h2>Messages</h2>
            @forelse ($messages ?? [] as $message)
                <article class="shared-message"><strong>{{ $message->display_name }}</strong><span class="style"> · {{ $message->created_at->format('d M, g:i a') }}</span><p>{{ $message->body }}</p></article>
            @empty
                <p class="style">No messages yet. Start the conversation.</p>
            @endforelse
            <form class="shared-form" method="POST" action="{{ route('shared.messages.store', request()->route('token')) }}">
                @csrf
                <label>Your name<input name="author_name" value="{{ old('author_name', auth()->user()?->name) }}" maxlength="80" required></label>
                <label>Message<textarea name="body" rows="3" maxlength="1000" required>{{ old('body') }}</textarea></label>
                <button type="submit">Send message</button>
            </form>
        </section>
        @endif
    </main>
</body>
</html>
