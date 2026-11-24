@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<style>
    .home-page { max-width:1280px; margin:0 auto; }
    .home-hero { position:relative; overflow:hidden; margin-bottom:30px; padding:42px clamp(24px,5vw,60px); border-radius:22px; color:#fff; background:linear-gradient(115deg,#075985,#0879df 64%,#40a8d5); }
    .home-hero::after { position:absolute; top:-145px; right:8%; width:380px; height:380px; border:1px solid rgba(255,255,255,.2); border-radius:50%; box-shadow:0 0 0 38px rgba(255,255,255,.05),0 0 0 76px rgba(255,255,255,.04); content:''; }
    .home-kicker { position:relative; z-index:1; margin:0 0 11px; color:#c9e9fb; font-size:11px; font-weight:800; letter-spacing:.11em; text-transform:uppercase; }
    .home-hero h1 { position:relative; z-index:1; max-width:650px; margin:0 0 9px; font-size:clamp(28px,4vw,42px); line-height:1.12; }
    .home-hero > p:last-of-type { position:relative; z-index:1; max-width:610px; margin:0 0 23px; color:#e3f3fc; font-size:14px; line-height:1.6; }
    .search-form { position:relative; z-index:1; display:flex; max-width:720px; gap:8px; padding:7px; border:1px solid rgba(255,255,255,.45); border-radius:12px; background:#fff; box-shadow:0 8px 24px rgba(3,44,78,.14); }
    .search-form input { flex:1; min-width:0; padding:11px 13px; border:0; outline:0; color:#17324d; font:inherit; font-size:13px; }
    .search-form button { min-height:42px; padding:0 20px; border:0; border-radius:8px; color:white; background:#0879df; font:inherit; font-size:12px; font-weight:750; cursor:pointer; }
    .search-form button:hover { background:#0565bd; }
    .trip-saved-message { margin:0 0 20px; padding:13px 16px; border:1px solid #bce8d0; border-radius:11px; color:#176b46; background:#e9f8f0; font-size:13px; }
    .home-section-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin:0 0 15px; }
    .home-section-heading h2 { margin:0; font-size:23px; }
    .home-section-heading p { margin:4px 0 0; color:#8190a0; font-size:12px; }
    .home-section-heading > a { flex:none; color:#0879df; font-size:12px; font-weight:750; text-decoration:none; }
    .recommended-region { margin-top:25px; }
    .recommended-region-heading { display:flex; align-items:baseline; gap:10px; margin:0 0 12px; color:#18344f; font-size:19px; }
    .recommended-region-heading span { color:#8190a0; font-size:11px; font-weight:500; }
    .experience-filters { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 20px; }
    .experience-filters a { display:inline-flex; min-height:34px; align-items:center; padding:0 13px; border:1px solid #e1e8ef; border-radius:99px; color:#60758a; background:#fff; font-size:11px; font-weight:700; text-decoration:none; transition:all .15s ease; }
    .experience-filters a:hover,.experience-filters a.active { color:#0879df; border-color:#b9dafa; background:#edf6ff; }
    .recommended-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:17px; }
    .recommended-card { min-width:0; overflow:hidden; border:1px solid #e5ebf0; border-radius:15px; background:#fff; box-shadow:0 4px 16px rgba(24,52,79,.05); transition:transform .16s ease,box-shadow .16s ease; }
    .recommended-card:hover { transform:translateY(-3px); box-shadow:0 10px 24px rgba(24,52,79,.1); }
    .recommended-image { display:block; height:185px; overflow:hidden; background:linear-gradient(135deg,#d8ebf0,#edf4f6); }
    .recommended-image img { display:block; width:100%; height:100%; object-fit:cover; transition:transform .25s ease; }
    .recommended-card:hover .recommended-image img { transform:scale(1.035); }
    .recommended-image-placeholder { display:grid; width:100%; height:100%; place-items:center; color:#73a6bd; font-size:32px; }
    .recommended-copy { padding:14px 15px 15px; }
    .recommended-tags { display:flex; flex-wrap:wrap; gap:5px; margin:0 0 8px; }
    .recommended-tags span { padding:4px 7px; border-radius:99px; color:#0879df; background:#edf6ff; font-size:9px; font-weight:750; }
    .recommended-copy h3 { margin:0 0 5px; font-size:16px; }
    .recommended-copy h3 a { color:#18344f; text-decoration:none; }
    .recommended-copy h3 a:hover { color:#0879df; }
    .recommended-location { margin:0 0 8px; color:#0879df; font-size:10px; font-weight:700; }
    .recommended-summary { min-height:38px; margin:0 0 13px; color:#75889a; font-size:11px; line-height:1.55; }
    .recommended-actions { display:flex; flex-wrap:wrap; gap:8px; }
    .recommended-actions a { display:inline-flex; min-height:35px; align-items:center; justify-content:center; padding:0 11px; border:1px solid #dce6ef; border-radius:8px; color:#506a80; font-size:10px; font-weight:750; text-decoration:none; }
    .recommended-actions a.primary { color:white; border-color:#0879df; background:#0879df; }
    .recommended-actions a:hover { border-color:#0879df; color:#0879df; }
    .recommended-actions a.primary:hover { color:white; background:#0565bd; }
    .recommended-save-form { margin:0; }
    .recommended-actions button.primary { display:inline-flex; min-height:35px; align-items:center; justify-content:center; padding:0 11px; border:1px solid #0879df; border-radius:8px; color:white; background:#0879df; font:inherit; font-size:10px; font-weight:750; cursor:pointer; }
    .recommended-actions button.primary:hover { border-color:#0565bd; background:#0565bd; }
    .home-empty { grid-column:1/-1; padding:32px 18px; border:1px dashed #d6e1ea; border-radius:13px; color:#718096; background:#fff; text-align:center; font-size:13px; }
    .community-home-section { margin-top:36px; padding-top:24px; border-top:1px solid #e4ebf1; }
    .community-home-search { display:flex; max-width:600px; gap:7px; margin:0 0 14px; padding:6px; border:1px solid #e2e9f0; border-radius:10px; background:#fff; }
    .community-home-search input { flex:1; min-width:0; min-height:37px; padding:0 10px; border:0; outline:0; font:inherit; font-size:11px; }
    .community-home-search button { min-height:35px; padding:0 12px; border:0; border-radius:7px; color:#fff; background:#0879df; font:inherit; font-size:10px; font-weight:750; cursor:pointer; }
    .community-home-search button:hover { background:#0565bd; }
    .community-home-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
    .community-home-card { display:flex; min-width:0; flex-direction:column; padding:14px; border:1px solid #e4ebf1; border-radius:12px; background:#fff; }
    .community-home-card h3 { margin:0 0 5px; font-size:14px; }
    .community-home-card h3 a { color:#18344f; text-decoration:none; }
    .community-home-card h3 a:hover { color:#0879df; }
    .community-home-card > p { margin:0 0 8px; color:#0879df; font-size:10px; font-weight:700; }
    .community-home-meta { margin:auto 0 10px !important; color:#8190a0 !important; font-size:9px !important; font-weight:500 !important; }
    .community-home-actions { display:flex; flex-wrap:wrap; align-items:center; gap:6px; }
    .community-home-actions a { display:inline-flex; min-height:32px; align-items:center; padding:0 8px; border:1px solid #dce5ed; border-radius:7px; color:#506a80; font-size:9px; font-weight:750; text-decoration:none; }
    .community-home-actions button { min-height:32px; padding:0 9px; border:0; border-radius:7px; color:#fff; background:#0879df; font:inherit; font-size:9px; font-weight:750; cursor:pointer; }
    .community-home-empty { grid-column:1/-1; padding:20px; border:1px dashed #d6e1ea; border-radius:11px; color:#718096; background:#fff; font-size:12px; }
    .community-browse-all { display:inline-flex; margin-top:12px; color:#0879df; font-size:11px; font-weight:750; text-decoration:none; }
    @media(max-width:1050px) { .recommended-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:900px) {
        .home-hero { margin-bottom:20px; padding:24px 18px; border-radius:15px; }
        .home-hero::after { top:-75px; right:-90px; width:230px; height:230px; }
        .home-kicker { margin-bottom:7px; font-size:10px; }
        .home-hero h1 { max-width:330px; margin-bottom:7px; font-size:25px; }
        .home-hero > p:last-of-type { margin-bottom:14px; font-size:12px; }
        .search-form { gap:5px; padding:5px; border-radius:9px; }
        .search-form input { padding:8px; font-size:12px; }
        .search-form button { min-height:36px; padding:0 11px; font-size:11px; }
        .home-section-heading { margin-bottom:10px; }
        .home-section-heading h2 { font-size:17px; }
        .home-section-heading p { font-size:11px; }
        .home-section-heading > a { font-size:11px; }
        .recommended-region { margin-top:17px; }
        .recommended-region-heading { gap:7px; margin-bottom:9px; font-size:15px; }
        .recommended-region-heading span { font-size:9px; }
        .experience-filters { gap:6px; margin-bottom:12px; }
        .experience-filters a { min-height:32px; padding:0 10px; font-size:10px; }
        .recommended-grid { gap:9px; }
        .recommended-card { border-radius:10px; }
        .recommended-image { height:auto; aspect-ratio:1.45; }
        .recommended-image-placeholder { font-size:23px; }
        .recommended-copy { padding:9px 9px 10px; }
        .recommended-tags { gap:3px; margin-bottom:5px; }
        .recommended-tags span { padding:3px 5px; font-size:8px; }
        .recommended-copy h3 { margin-bottom:4px; font-size:14px; }
        .recommended-location { margin-bottom:5px; font-size:9px; }
        .recommended-summary { min-height:36px; margin-bottom:8px; font-size:10px; }
        .recommended-actions { gap:5px; }
        .recommended-actions a { min-height:32px; padding:0 7px; border-radius:6px; font-size:9px; }
        .recommended-actions button.primary { min-height:32px; padding:0 7px; border-radius:6px; font-size:9px; }
        .community-home-section { margin-top:22px; padding-top:17px; }
        .community-home-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
        .community-home-card { padding:9px; border-radius:9px; }
        .community-home-card h3 { font-size:12px; }
        .community-home-card > p { font-size:9px; }
        .community-home-meta { font-size:8px !important; }
        .community-home-actions { gap:4px; }
        .community-home-actions a,.community-home-actions button { min-height:29px; padding:0 6px; font-size:8px; }
        .community-home-search input { font-size:10px; }
        .community-home-search button { min-height:32px; font-size:9px; }
    }
</style>
@endpush

@section('content')
<section class="home-page">
    @if (session('trip_saved'))
        <p class="trip-saved-message">{{ session('trip_saved') }}</p>
    @endif

    <header class="home-hero">
        <p class="home-kicker">Explore the Philippines</p>
        <h1>Where will your next story begin?</h1>
        <p>Discover local food, island escapes, mountain adventures, and stays across the Philippines. Choose a place to start building your trip.</p>
        <form class="search-form" role="search" method="GET" action="{{ route('explore') }}">
            <input type="search" name="q" placeholder="Search Philippine destinations" aria-label="Search Philippine destinations">
            <button type="submit">Search places</button>
        </form>
    </header>

    <section aria-labelledby="recommended-heading">
        <div class="home-section-heading">
            <div><h2 id="recommended-heading">Recommended itineraries</h2><p>Choose a Philippine destination and start planning your activities.</p></div>
            <a href="{{ route('explore') }}">View all places <span aria-hidden="true">&rsaquo;</span></a>
        </div>

        <nav class="experience-filters" aria-label="Filter recommended destinations">
            <a class="active" href="{{ route('home') }}">All places</a>
            <a href="{{ route('explore', ['type' => 'food']) }}">Food trip</a>
            <a href="{{ route('explore', ['type' => 'adventure']) }}">Adventure</a>
            <a href="{{ route('explore', ['type' => 'mountain']) }}">Mountains</a>
            <a href="{{ route('explore', ['type' => 'sea']) }}">Sea &amp; islands</a>
            <a href="{{ route('explore', ['type' => 'hotels']) }}">Hotels &amp; resorts</a>
            <a href="{{ route('explore', ['type' => 'spa']) }}">Spa &amp; wellness</a>
            <a href="{{ route('explore', ['type' => 'art']) }}">Art</a>
            <a href="{{ route('explore', ['type' => 'history']) }}">History</a>
        </nav>

        @forelse ($recommendations as $islandGroup => $groupRecommendations)
            <section class="recommended-region" aria-labelledby="region-{{ Str::slug($islandGroup) }}">
                <h3 class="recommended-region-heading" id="region-{{ Str::slug($islandGroup) }}">{{ $islandGroup }} <span>Recommended places and itineraries</span></h3>
                <div class="recommended-grid">
                    @foreach ($groupRecommendations as $destination)
                        @php
                            $location = collect([$destination->municipality_name, $destination->province_name, $destination->region_name])
                                ->filter(fn (?string $part): bool => $part !== null && $part !== $destination->name)
                                ->unique()
                                ->implode(', ');
                            $typeLabels = ['food' => 'Food', 'hotels' => 'Stay', 'mountain' => 'Mountain', 'sea' => 'Sea', 'adventure' => 'Adventure', 'spa' => 'Spa', 'art' => 'Art', 'history' => 'History'];
                        @endphp
                        <article class="recommended-card">
                            <a class="recommended-image" href="{{ route('destinations.show', $destination->slug) }}" aria-label="View {{ $destination->name }} details">
                                @if ($destination->image_url)
                                    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }} in the Philippines" loading="lazy">
                                @else
                                    <span class="recommended-image-placeholder" aria-hidden="true">&#9678;</span>
                                @endif
                            </a>
                            <div class="recommended-copy">
                                <div class="recommended-tags"><span>{{ $destination->category }}</span><span>{{ $destination->recommended_days }} days</span>@foreach ($destination->experience_types as $type)<span>{{ $typeLabels[$type] }}</span>@endforeach</div>
                                <h3><a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->name }}</a></h3>
                                <p class="recommended-location">{{ $location }}</p>
                                <p class="recommended-summary">{{ $destination->summary }}</p>
                                <div class="recommended-actions">
                                    <a href="{{ route('destinations.show', $destination->slug) }}">Details &amp; activities</a>
                                    <form class="recommended-save-form" method="POST" action="{{ route('destinations.save-itinerary', $destination->slug) }}">
                                        @csrf
                                        <input type="hidden" name="days" value="{{ $destination->recommended_days }}">
                                        <button class="primary" type="submit">Save trip</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="home-empty">No Philippine destinations are available yet. Open Explore to browse the directory.</p>
        @endforelse
    </section>

    <section class="community-home-section" aria-labelledby="community-heading">
        <div class="home-section-heading">
            <div><h2 id="community-heading">Community itineraries</h2><p>Find trip plans shared by other TripPlan travelers.</p></div>
            <a href="{{ route('community-itineraries.index') }}">Browse all <span aria-hidden="true">&rsaquo;</span></a>
        </div>
        <form class="community-home-search" method="GET" action="{{ route('home') }}" role="search">
            <input type="search" name="itinerary_q" value="{{ $itinerarySearch }}" placeholder="Search shared trips or destinations" aria-label="Search shared itineraries">
            <button type="submit">Search itineraries</button>
        </form>
        <div class="community-home-grid">
            @forelse ($communityItineraries as $communityItinerary)
                @php $communityDuration = max(1, $communityItinerary->start_date->diffInDays($communityItinerary->end_date) + 1); @endphp
                <article class="community-home-card">
                    <h3><a href="{{ route('community-itineraries.show', $communityItinerary) }}">{{ $communityItinerary->name }}</a></h3>
                    <p>{{ $communityItinerary->destination }}</p>
                    <p class="community-home-meta">{{ $communityDuration }} {{ $communityDuration === 1 ? 'day' : 'days' }} &middot; Shared by {{ $communityItinerary->user->name }}</p>
                    <div class="community-home-actions">
                        <a href="{{ route('community-itineraries.show', $communityItinerary) }}">View details</a>
                        <form method="POST" action="{{ route('community-itineraries.use', $communityItinerary) }}">
                            @csrf
                            <button type="submit">Use itinerary</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="community-home-empty">No shared itineraries yet. Publish one from My Trips to help other travelers.</p>
            @endforelse
        </div>
    </section>
</section>
@endsection
