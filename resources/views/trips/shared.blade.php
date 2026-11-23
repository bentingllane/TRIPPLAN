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
        @media(max-width:650px) { body{padding:18px}.trip-card{grid-template-columns:1fr;gap:15px;padding:12px}.cover{min-height:170px}.trip-copy{padding:2px 6px 8px}h1{font-size:25px}h2{margin-top:22px;font-size:18px}.activity{padding:12px;font-size:12px}.activity span,.style{font-size:10px} }
    </style>
</head>
<body>
    <main>
        <div class="brand">✈ TripPlan</div>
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
        <p class="style">Shared with read-only access.</p>
    </main>
</body>
</html>
