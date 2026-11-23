@extends('layouts.app')

@section('title', 'Explore your route')

@push('styles')
<style>
    .route-page { max-width:1180px; margin:0 auto; }
    .route-toolbar { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:19px; }
    .route-heading { display:flex; align-items:center; gap:13px; }
    .route-back { color:#23445e; font-size:27px; text-decoration:none; }
    .route-heading h1 { margin:0; font-size:27px; }
    .route-heading p { margin:4px 0 0; color:#8190a0; font-size:13px; }
    .download-route { display:grid; width:44px; height:44px; place-items:center; border:1px solid #dfe7ee; border-radius:50%; color:#25445e; background:white; font-size:20px; cursor:pointer; }
    .route-meta { display:flex; align-items:center; gap:10px; margin-bottom:15px; }
    .route-date-chip, .route-count, .list-toggle { display:inline-flex; min-height:42px; align-items:center; padding:0 15px; border:1px solid #dfe7ee; border-radius:999px; color:#526579; background:white; font:inherit; font-size:13px; }
    .route-date-chip { color:white; border-color:#0879df; background:#0879df; font-weight:700; }
    .list-toggle { margin-left:auto; cursor:pointer; }
    .route-map-frame { position:relative; min-height:560px; overflow:hidden; border-radius:20px; background:linear-gradient(112deg, #c9e9f6 0 59%, #eef2e2 59% 100%); box-shadow:0 8px 26px rgba(24,52,79,.08); }
    .route-map-frame::before { position:absolute; top:-10%; right:9%; width:25%; height:125%; border-radius:45% 20% 30% 42%; background:#f9faef; content:""; transform:rotate(9deg); }
    .route-map-frame::after { position:absolute; top:0; right:18%; width:8px; height:100%; background:#e2ead1; content:""; transform:rotate(8deg); }
    .map-island { position:absolute; z-index:1; width:55px; height:31px; border:1px solid rgba(137,177,130,.45); border-radius:50% 20% 55% 25%; background:#e8f0d9; transform:rotate(25deg); }
    .island-one { top:30%; left:10%; }
    .island-two { top:67%; left:16%; width:72px; height:37px; }
    .island-three { top:45%; left:42%; width:42px; height:68px; transform:rotate(10deg); }
    .island-four { top:18%; left:39%; width:37px; height:22px; }
    .island-five { top:80%; left:37%; width:43px; height:31px; }
    .map-label { position:absolute; z-index:2; color:#7c9eaa; font-size:13px; font-style:italic; }
    .label-bay { top:12%; left:7%; }
    .label-island { top:45%; left:6%; font-size:11px; }
    .label-miniloc { bottom:18%; left:12%; font-size:11px; }
    .label-palawan { top:49%; right:4%; font-size:12px; font-style:normal; }
    .label-nacpan { top:8%; right:14%; color:#526579; font-size:12px; font-style:normal; }
    .label-town { right:17%; bottom:16%; color:#526579; font-size:12px; font-style:normal; }
    .route-svg { position:absolute; z-index:2; inset:0; width:100%; height:100%; }
    .route-svg polyline { fill:none; stroke:#0879f5; stroke-width:5; stroke-dasharray:10 10; stroke-linecap:round; stroke-linejoin:round; }
    .route-marker { position:absolute; z-index:3; display:grid; width:43px; height:43px; place-items:center; border:4px solid white; border-radius:50%; color:white; background:#0879df; box-shadow:0 3px 10px rgba(0,0,0,.2); font-size:16px; font-weight:800; transform:translate(-50%,-50%); }
    .route-controls { position:absolute; z-index:4; right:17px; bottom:17px; display:grid; gap:8px; }
    .route-controls button { width:42px; height:42px; border:1px solid #e1e8ed; border-radius:10px; color:#0879df; background:white; font-size:21px; cursor:pointer; box-shadow:0 2px 8px rgba(20,50,78,.08); }
    .map-credit { position:absolute; z-index:4; bottom:10px; left:12px; color:#7290a0; font-size:10px; }
    .route-stops { display:grid; gap:13px; margin-top:18px; }
    .route-stop { display:grid; grid-template-columns:110px 155px minmax(0,1fr) 42px; align-items:center; gap:17px; padding:13px; border:1px solid #e8eef3; border-radius:16px; background:white; text-decoration:none; box-shadow:0 5px 18px rgba(24,52,79,.05); }
    .stop-time { color:#0879df; font-size:13px; font-weight:800; }
    .route-stop img { width:155px; height:102px; border-radius:11px; object-fit:cover; }
    .stop-copy span { display:block; margin-bottom:6px; color:#0879df; font-size:11px; font-weight:800; text-transform:uppercase; }
    .stop-copy h2 { margin:0 0 6px; color:#17324d; font-size:19px; }
    .stop-copy p { margin:0; color:#7c8ea0; font-size:13px; }
    .stop-direction { color:#0879df; font-size:23px; }
    .route-note { display:flex; align-items:flex-start; gap:10px; margin:17px 0 0; color:#7c8ea0; font-size:13px; line-height:1.5; }
    .route-note span { color:#0879df; }
    @media(max-width:900px) {
        .route-page { padding:0 1px; }
        .route-toolbar { margin-bottom:13px; }
        .route-heading { gap:8px; }
        .route-back { font-size:22px; }
        .route-heading h1 { font-size:16px; }
        .route-heading p { margin-top:2px; font-size:9px; }
        .download-route { width:34px; height:34px; font-size:16px; }
        .route-meta { gap:6px; margin-bottom:10px; }
        .route-date-chip, .route-count, .list-toggle { min-height:29px; padding:0 10px; font-size:9px; }
        .list-toggle { margin-left:0; }
        .route-map-frame { min-height:0; aspect-ratio:1/1.08; border-radius:13px; }
        .map-label { font-size:8px; }
        .label-island, .label-miniloc { font-size:7px; }
        .label-palawan, .label-nacpan, .label-town { font-size:7px; }
        .route-svg polyline { stroke-width:7; stroke-dasharray:13 13; }
        .route-marker { width:28px; height:28px; border-width:3px; font-size:10px; }
        .route-controls { right:9px; bottom:26px; gap:5px; }
        .route-controls button { width:27px; height:27px; border-radius:7px; font-size:15px; }
        .map-credit { bottom:6px; left:7px; font-size:6px; }
        .route-stops { gap:8px; margin-top:11px; }
        .route-stop { grid-template-columns:31px 48px minmax(0,1fr) 22px; gap:7px; padding:6px; border-radius:10px; }
        .stop-time { align-self:start; padding-top:5px; font-size:7px; }
        .route-stop img { width:48px; height:50px; border-radius:7px; }
        .stop-copy span { margin-bottom:3px; font-size:7px; }
        .stop-copy h2 { margin-bottom:3px; font-size:9px; }
        .stop-copy p { font-size:7px; }
        .stop-direction { font-size:16px; }
        .route-note { gap:7px; margin-top:11px; font-size:8px; }
    }
</style>
@endpush

@section('content')
<section class="route-page">
    <header class="route-toolbar">
        <div class="route-heading"><a class="route-back" href="{{ route('trips.show', $trip) }}" aria-label="Back to itinerary">‹</a><div><h1>Explore your route</h1><p>{{ $trip->name }}</p></div></div>
        <button class="download-route" type="button" id="download-route" aria-label="Print or download route">⇩</button>
    </header>

    <div class="route-meta">
        <span class="route-date-chip">Day {{ $activityDayNumber }} · {{ $activityDayLabel }}</span>
        <span class="route-count">{{ $stops->count() }} activities</span>
        <button class="list-toggle" type="button" id="list-toggle">☷ &nbsp; List</button>
    </div>

    <div class="route-map-frame" id="route-map-frame">
        <div class="map-island island-one"></div><div class="map-island island-two"></div><div class="map-island island-three"></div><div class="map-island island-four"></div><div class="map-island island-five"></div>
        <span class="map-label label-bay">Bacuit Bay</span><span class="map-label label-island">Cadlao Island</span><span class="map-label label-miniloc">Miniloc Island</span><span class="map-label label-palawan">PALAWAN</span><span class="map-label label-nacpan">Nacpan Beach</span><span class="map-label label-town">El Nido town</span>
        <svg class="route-svg" viewBox="0 0 800 560" preserveAspectRatio="none" aria-hidden="true">
            @if ($stops->count() > 1)
                <polyline points="{{ $stops->map(fn (array $stop): string => (($stop['x'] * 8).','.($stop['y'] * 5.6)))->implode(' ') }}" />
            @endif
        </svg>
        @foreach ($stops as $index => $stop)
            <span class="route-marker" style="left:{{ $stop['x'] }}%;top:{{ $stop['y'] }}%">{{ $index + 1 }}</span>
        @endforeach
        <div class="route-controls"><button type="button" id="zoom-in" aria-label="Zoom in">＋</button><button type="button" id="zoom-out" aria-label="Zoom out">−</button><button type="button" id="reset-map" aria-label="Reset map">⌖</button></div>
        <span class="map-credit">TripPlan maps · Route preview</span>
    </div>

    <div class="route-stops" id="route-stops">
        @foreach ($stops as $index => $stop)
            <a class="route-stop" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($stop['name'].', '.$trip->destination) }}" target="_blank" rel="noopener noreferrer">
                <span class="stop-time">STOP {{ $index + 1 }} · {{ $stop['time'] }}</span>
                <img src="{{ $stop['image'] }}" alt="{{ $stop['name'] }}">
                <div class="stop-copy"><span>Stop {{ $index + 1 }} · {{ $stop['time'] }}</span><h2>{{ $stop['name'] }}</h2><p>{{ $stop['description'] }} · {{ $stop['meta'] }}</p></div>
                <span class="stop-direction" aria-hidden="true">➤</span>
            </a>
        @endforeach
    </div>

    <p class="route-note"><span aria-hidden="true">☷</span> Boat + road route · Download for offline access before you go.</p>
</section>
@endsection

@push('scripts')
<script>
    const mapFrame = document.getElementById('route-map-frame');
    let mapZoom = 1;

    function updateZoom() {
        mapFrame.style.backgroundSize = `${100 * mapZoom}% ${100 * mapZoom}%`;
        mapFrame.querySelectorAll('.map-island, .map-label, .route-svg, .route-marker').forEach((element) => {
            element.style.scale = String(mapZoom);
        });
    }

    document.getElementById('zoom-in').addEventListener('click', () => {
        mapZoom = Math.min(1.5, mapZoom + 0.1);
        updateZoom();
    });
    document.getElementById('zoom-out').addEventListener('click', () => {
        mapZoom = Math.max(0.8, mapZoom - 0.1);
        updateZoom();
    });
    document.getElementById('reset-map').addEventListener('click', () => {
        mapZoom = 1;
        updateZoom();
    });
    document.getElementById('list-toggle').addEventListener('click', () => {
        const isHidden = mapFrame.hidden;
        mapFrame.hidden = !isHidden;
        document.getElementById('list-toggle').textContent = isHidden ? '☷  List' : '⌖  Map';
    });
    document.getElementById('download-route').addEventListener('click', () => window.print());
</script>
@endpush
