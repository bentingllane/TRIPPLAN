@extends('layouts.app')

@section('title', 'Explore Philippine destinations')

@push('styles')
<style>
    .directory-page { max-width:1260px; margin:0 auto; }
    .directory-hero { position:relative; overflow:hidden; margin-bottom:24px; padding:38px 42px; border-radius:22px; color:#fff; background:linear-gradient(112deg,#075985,#0879df 68%,#39a3d5); }
    .directory-hero::after { position:absolute; top:-90px; right:6%; width:350px; height:350px; border:1px solid rgba(255,255,255,.2); border-radius:50%; box-shadow:0 0 0 36px rgba(255,255,255,.05),0 0 0 72px rgba(255,255,255,.04); content:''; }
    .directory-kicker { margin:0 0 10px; color:#c9e9fb; font-size:12px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .directory-hero h1 { position:relative; z-index:1; margin:0 0 10px; font-size:38px; }
    .directory-hero p:last-child { position:relative; z-index:1; max-width:650px; margin:0; color:#e1f2fc; font-size:15px; line-height:1.6; }
    .directory-toolbar { display:flex; align-items:center; justify-content:space-between; gap:16px; margin:0 0 15px; }
    .directory-toolbar h2 { margin:0; font-size:22px; }
    .directory-count { color:#73869a; font-size:13px; }
    .directory-filters { display:grid; grid-template-columns:minmax(230px,2fr) repeat(5,minmax(130px,1fr)) auto; gap:10px; margin-bottom:23px; padding:16px; border:1px solid #e3eaf0; border-radius:15px; background:#fff; box-shadow:0 5px 18px rgba(24,52,79,.04); }
    .directory-filters input,.directory-filters select { width:100%; min-height:44px; padding:0 12px; border:1px solid #dce5ed; border-radius:9px; color:#27445e; background:#fff; font:inherit; font-size:13px; }
    .directory-filters button { min-height:44px; padding:0 16px; border:0; border-radius:9px; color:#fff; background:#0879df; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
    .directory-filters button:hover { background:#0565bd; }
    .directory-reset { display:flex; align-items:center; justify-content:center; padding:0 10px; color:#0879df; text-decoration:none; font-size:12px; font-weight:700; }
    .directory-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
    .destination-card { overflow:hidden; border:1px solid #e5ebf0; border-radius:16px; background:#fff; box-shadow:0 5px 20px rgba(24,52,79,.055); transition:transform .15s ease,box-shadow .15s ease; }
    .destination-card:hover { transform:translateY(-3px); box-shadow:0 12px 26px rgba(24,52,79,.11); }
    .destination-image { position:relative; display:block; height:210px; overflow:hidden; background:linear-gradient(140deg,#b5dbe8,#cfe9e9 48%,#7eb6b7); }
    .destination-image img { width:100%; height:100%; object-fit:cover; }
    .image-placeholder { display:grid; width:100%; height:100%; place-items:center; color:rgba(255,255,255,.95); background:radial-gradient(circle at 70% 30%,rgba(255,255,255,.35),transparent 26%),linear-gradient(135deg,#155e75,#0e7490 52%,#38a3a5); }
    .image-placeholder span { display:grid; width:62px; height:62px; place-items:center; border:1px solid rgba(255,255,255,.55); border-radius:50%; background:rgba(255,255,255,.13); font-size:24px; }
    .destination-category { position:absolute; top:13px; left:13px; padding:7px 10px; border:1px solid rgba(255,255,255,.55); border-radius:99px; color:#fff; background:rgba(18,48,70,.65); font-size:10px; font-weight:700; backdrop-filter:blur(8px); }
    .destination-copy { padding:16px 17px 18px; }
    .destination-copy h3 { margin:0 0 7px; color:#17324d; font-size:19px; line-height:1.25; }
    .destination-location { margin:0 0 9px; color:#0879df; font-size:12px; font-weight:700; }
    .destination-summary { min-height:42px; margin:0 0 14px; color:#74869a; font-size:13px; line-height:1.55; }
    .destination-price { margin:0 0 12px; color:#17324d; font-size:13px; font-weight:800; }
    .destination-open { display:inline-flex; align-items:center; gap:6px; color:#0879df; text-decoration:none; font-size:12px; font-weight:800; }
    .destination-open:hover { text-decoration:underline; }
    .directory-empty { grid-column:1/-1; padding:48px 24px; border:1px dashed #cfdae4; border-radius:15px; color:#718096; background:white; text-align:center; }
    .directory-empty h2 { margin:0 0 8px; color:#17324d; font-size:20px; }
    .directory-empty p { margin:0 0 15px; font-size:13px; }
    .directory-empty a { color:#0879df; font-weight:700; text-decoration:none; }
    .directory-pagination { display:flex; align-items:center; justify-content:space-between; margin:22px 0 5px; color:#718096; font-size:13px; }
    .directory-pagination a { padding:10px 15px; border:1px solid #dce5ed; border-radius:9px; color:#0879df; background:white; text-decoration:none; font-weight:700; }
    .directory-pagination a[aria-disabled="true"] { color:#9ba9b5; pointer-events:none; }
    .directory-source-note { margin:18px 0 0; color:#8190a0; font-size:11px; }
    @media(max-width:1050px) { .directory-filters { grid-template-columns:repeat(3,minmax(0,1fr)); } .directory-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:900px) { .directory-page { padding:0 1px; } .directory-hero { margin-bottom:13px; padding:20px 17px; border-radius:14px; } .directory-hero::after { top:-70px; right:-80px; width:210px; height:210px; } .directory-kicker { margin-bottom:6px; font-size:8px; } .directory-hero h1 { margin-bottom:6px; font-size:20px; } .directory-hero p:last-child { max-width:290px; font-size:9px; } .directory-toolbar { margin-bottom:9px; } .directory-toolbar h2 { font-size:13px; } .directory-count { font-size:8px; } .directory-filters { grid-template-columns:repeat(2,minmax(0,1fr)); gap:6px; margin-bottom:12px; padding:9px; border-radius:11px; } .directory-filters input,.directory-filters select { min-height:34px; padding:0 8px; border-radius:7px; font-size:9px; } .directory-filters input { grid-column:1/-1; } .directory-filters button { min-height:34px; padding:0 10px; border-radius:7px; font-size:9px; } .directory-reset { font-size:9px; } .directory-grid { gap:9px; } .destination-card { border-radius:11px; } .destination-image { height:auto; aspect-ratio:1.45; } .destination-category { top:6px; left:6px; padding:4px 6px; font-size:7px; } .destination-copy { padding:8px 9px 10px; } .destination-copy h3 { margin-bottom:4px; font-size:11px; } .destination-location { margin-bottom:5px; font-size:8px; } .destination-summary { min-height:34px; margin-bottom:8px; font-size:8px; } .destination-open { font-size:8px; } .image-placeholder span { width:37px; height:37px; font-size:15px; } .directory-empty { padding:25px 12px; } .directory-empty h2 { font-size:14px; } .directory-empty p,.directory-empty a { font-size:9px; } .directory-pagination { margin-top:13px; font-size:9px; } .directory-pagination a { padding:7px 9px; border-radius:7px; font-size:9px; } .directory-source-note { margin-top:12px; font-size:8px; } }
</style>
@endpush

@section('content')
<section class="directory-page">
    <header class="directory-hero">
        <p class="directory-kicker">TripPlan &middot; Philippine places directory</p>
        <h1>Find your next Philippine destination</h1>
        <p>Browse attractions by region, province, municipality, or category. Place details include source references; fees and hours appear only when verified.</p>
    </header>

    <div class="directory-toolbar"><h2>Destinations</h2><span class="directory-count">{{ number_format($destinations->total()) }} matching places &middot; {{ $directoryCount }} in the directory</span></div>

    <form class="directory-filters" id="directory-filters" method="GET" action="{{ route('explore') }}">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search places, cities, provinces..." aria-label="Search destinations">
        <select name="region" id="region-filter" aria-label="Filter by region">
            <option value="">All regions</option>
            @foreach ($regions as $region)<option value="{{ $region }}" @selected(($filters['region'] ?? '') === $region)>{{ $region }}</option>@endforeach
        </select>
        <select name="province" id="province-filter" aria-label="Filter by province">
            <option value="">All provinces</option>
            @foreach ($provinces as $province)<option value="{{ $province }}" @selected(($filters['province'] ?? '') === $province)>{{ $province }}</option>@endforeach
        </select>
        <select name="municipality" aria-label="Filter by city or municipality">
            <option value="">All cities / municipalities</option>
            @foreach ($municipalities as $municipality)<option value="{{ $municipality }}" @selected(($filters['municipality'] ?? '') === $municipality)>{{ $municipality }}</option>@endforeach
        </select>
        <select name="category" aria-label="Filter by destination category">
            <option value="">All categories</option>
            @foreach ($categories as $category)<option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>@endforeach
        </select>
        <select name="type" aria-label="Filter by experience type">
            <option value="">All experiences</option>
            <option value="food" @selected(($filters['type'] ?? '') === 'food')>Food trip</option>
            <option value="adventure" @selected(($filters['type'] ?? '') === 'adventure')>Adventure</option>
            <option value="mountain" @selected(($filters['type'] ?? '') === 'mountain')>Mountains</option>
            <option value="sea" @selected(($filters['type'] ?? '') === 'sea')>Sea &amp; islands</option>
            <option value="hotels" @selected(($filters['type'] ?? '') === 'hotels')>Hotels &amp; resorts</option>
            <option value="spa" @selected(($filters['type'] ?? '') === 'spa')>Spa &amp; wellness</option>
            <option value="art" @selected(($filters['type'] ?? '') === 'art')>Art</option>
            <option value="history" @selected(($filters['type'] ?? '') === 'history')>History &amp; heritage</option>
        </select>
        <button type="submit">Search</button>
        @if (array_filter($filters))<a class="directory-reset" href="{{ route('explore') }}">Clear filters</a>@endif
    </form>

    <div class="directory-grid">
        @forelse ($destinations as $destination)
            <article class="destination-card">
                <a class="destination-image" href="{{ route('destinations.show', $destination->slug) }}" aria-label="View {{ $destination->name }} details">
                    @if ($destination->image_url)
                        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }} in {{ $destination->municipality_name }}" loading="lazy">
                    @else
                        <span class="image-placeholder" aria-label="Destination photo not available"><span aria-hidden="true">&#9678;</span></span>
                    @endif
                    <span class="destination-category">{{ $destination->category }}</span>
                </a>
                <div class="destination-copy">
                    <h3>{{ $destination->name }}</h3>
                    <p class="destination-location">{{ $destination->municipality_name }}{{ $destination->province_name ? ', '.$destination->province_name : '' }} &middot; {{ $destination->region_name }}</p>
                    <p class="destination-summary">{{ $destination->summary }}</p>
                    <p class="destination-price">Entrance: {{ $destination->entrance_fee ?: 'Check with local tourism office' }}</p>
                    <a class="destination-open" href="{{ route('destinations.show', $destination->slug) }}">View destination details <span aria-hidden="true">&rsaquo;</span></a>
                </div>
            </article>
        @empty
            <div class="directory-empty"><h2>No destinations found</h2><p>Try a different search term or clear one of the location filters.</p><a href="{{ route('explore') }}">Show all destinations</a></div>
        @endforelse
    </div>

    @if ($destinations->hasPages())
        <nav class="directory-pagination" aria-label="Directory pages">
            <a href="{{ $destinations->previousPageUrl() ?? '#' }}" @if (!$destinations->previousPageUrl()) aria-disabled="true" @endif>Previous</a>
            <span>Page {{ $destinations->currentPage() }} of {{ $destinations->lastPage() }}</span>
            <a href="{{ $destinations->nextPageUrl() ?? '#' }}" @if (!$destinations->nextPageUrl()) aria-disabled="true" @endif>Next</a>
        </nav>
    @endif
    <p class="directory-source-note">Location hierarchy follows the Philippine Standard Geographic Code. Attraction information is sourced from the Department of Tourism and recognized heritage references where linked. Details not verified are shown as Not available.</p>
</section>
@endsection

@push('scripts')
<script>
    const directoryForm = document.getElementById('directory-filters');
    document.getElementById('region-filter').addEventListener('change', () => {
        document.getElementById('province-filter').value = '';
        directoryForm.querySelector('[name="municipality"]').value = '';
        directoryForm.submit();
    });
    document.getElementById('province-filter').addEventListener('change', () => {
        directoryForm.querySelector('[name="municipality"]').value = '';
        directoryForm.submit();
    });
</script>
@endpush
