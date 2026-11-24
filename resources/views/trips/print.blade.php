<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $trip->name }} | TripPlan itinerary</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; padding:40px; color:#17324d; background:#eef3f7; font-family:Arial,sans-serif; }
        main { width:min(100%,820px); margin:0 auto; padding:38px; border-radius:18px; background:white; }
        .brand { margin-bottom:36px; color:#0879df; font-size:18px; font-weight:800; }
        .eyebrow { margin:0 0 9px; color:#0879df; font-size:12px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        h1 { margin:0 0 9px; font-size:36px; }
        .meta { margin:0 0 25px; color:#718096; line-height:1.7; }
        .summary { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:30px; padding:17px; border-radius:12px; background:#f3f8fc; }
        .summary span { display:block; margin-bottom:5px; color:#8190a0; font-size:11px; }
        .summary strong { font-size:13px; }
        h2 { margin:28px 0 12px; font-size:19px; }
        .activities { display:grid; gap:9px; }
        .activity { display:flex; align-items:center; justify-content:space-between; gap:15px; padding:13px 15px; border:1px solid #e6edf3; border-radius:10px; }
        .activity span { color:#718096; font-size:12px; }
        .print-actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:25px; }
        .print-button,.back-button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:0 15px; border:0; border-radius:9px; font:inherit; font-weight:700; text-decoration:none; cursor:pointer; }
        .print-button { color:white; background:#0879df; }
        .back-button { border:1px solid #dce5ed; color:#0879df; background:#fff; }
        @media print { body{padding:0;background:white} main{width:100%;padding:0;border-radius:0} .print-actions{display:none} }
        @media(max-width:600px) { body{padding:16px} main{padding:22px} h1{font-size:28px} .summary{gap:8px;padding:12px} }
    </style>
</head>
<body>
    <main>
        <div class="brand">✈ TripPlan</div>
        <p class="eyebrow">Trip itinerary</p>
        <h1>{{ $trip->name }}</h1>
        <p class="meta">{{ $trip->destination }}<br>{{ $trip->start_date->format('d M Y') }} – {{ $trip->end_date->format('d M Y') }}</p>

        <div class="summary">
            <div><span>Travelers</span><strong>{{ $trip->travelers }}</strong></div>
            <div><span>Group budget</span><strong>₱{{ number_format($trip->group_budget) }}</strong></div>
            <div><span>Travel style</span><strong>{{ ucfirst($trip->travel_style) }}</strong></div>
        </div>

        <h2>Planned activities</h2>
        <div class="activities">
            @forelse ($trip->activities ?? [] as $activity)
                <div class="activity"><strong>{{ $activity }}</strong><span>{{ $trip->activity_date?->format('d M Y') }}</span></div>
            @empty
                <div class="activity"><strong>No activities added yet</strong><span>Plan coming soon</span></div>
            @endforelse
        </div>

        <div class="print-actions"><a class="back-button" href="{{ route('trips.show', $trip) }}"><span aria-hidden="true">&lsaquo;</span>&nbsp; Back to itinerary</a><button class="print-button" type="button" onclick="window.print()">Print / Save as PDF</button></div>
    </main>
</body>
</html>
