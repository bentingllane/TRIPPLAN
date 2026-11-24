@extends('layouts.app')

@section('title', 'Community itineraries')

@push('styles')
<style>
    .community-page { max-width:1160px; margin:0 auto; }
    .community-hero { margin-bottom:22px; padding:30px; border-radius:18px; color:#fff; background:linear-gradient(115deg,#075985,#0879df 68%,#40a8d5); }
    .community-hero p { margin:0 0 7px; color:#d9effc; font-size:11px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .community-hero h1 { margin:0 0 8px; font-size:30px; }
    .community-hero span { color:#e8f5fc; font-size:13px; }
    .community-search { display:flex; gap:8px; margin:0 0 19px; padding:7px; border:1px solid #e2e9f0; border-radius:11px; background:#fff; }
    .community-search input { flex:1; min-width:0; min-height:40px; padding:0 11px; border:0; outline:0; font:inherit; font-size:13px; }
    .community-search button,.community-use { min-height:39px; padding:0 14px; border:0; border-radius:8px; color:#fff; background:#0879df; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .community-search button:hover,.community-use:hover { background:#0565bd; }
    .community-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
    .community-card { display:flex; min-width:0; flex-direction:column; padding:17px; border:1px solid #e4ebf1; border-radius:14px; background:#fff; box-shadow:0 4px 14px rgba(24,52,79,.045); }
    .community-card h2 { margin:0 0 5px; font-size:16px; }
    .community-card h2 a { color:#18344f; text-decoration:none; }
    .community-card h2 a:hover { color:#0879df; }
    .community-card-destination { margin:0 0 10px; color:#0879df; font-size:11px; font-weight:700; }
    .community-card-meta { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:13px; }
    .community-card-meta span { padding:5px 8px; border-radius:99px; color:#60758a; background:#f1f5f8; font-size:9px; font-weight:700; }
    .community-card-author { margin:auto 0 12px; color:#8190a0; font-size:10px; }
    .community-card-actions { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
    .community-card-actions a { display:inline-flex; min-height:36px; align-items:center; padding:0 11px; border:1px solid #dce5ed; border-radius:8px; color:#506a80; font-size:10px; font-weight:750; text-decoration:none; }
    .community-empty { grid-column:1/-1; padding:36px 18px; border:1px dashed #d6e1ea; border-radius:13px; color:#718096; background:#fff; text-align:center; font-size:13px; }
    .community-pagination { margin-top:20px; }
    @media(max-width:900px) {
        .community-hero { margin-bottom:14px; padding:18px; border-radius:13px; }
        .community-hero p { font-size:9px; }
        .community-hero h1 { font-size:22px; }
        .community-hero span { font-size:11px; }
        .community-search input { font-size:11px; }
        .community-search button { min-height:35px; font-size:10px; }
        .community-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
        .community-card { padding:10px; border-radius:10px; }
        .community-card h2 { font-size:13px; }
        .community-card-destination { font-size:9px; }
        .community-card-meta { gap:4px; margin-bottom:9px; }
        .community-card-meta span { padding:4px 6px; font-size:8px; }
        .community-card-author { font-size:9px; }
        .community-card-actions { gap:5px; }
        .community-card-actions a,.community-use { min-height:32px; padding:0 8px; font-size:9px; }
    }
</style>
@endpush

@section('content')
<section class="community-page">
    <header class="community-hero">
        <p>Shared by TripPlan travelers</p>
        <h1>Community itineraries</h1>
        <span>Search trip ideas and save a copy to your own My Trips.</span>
    </header>

    <form class="community-search" method="GET" action="{{ route('community-itineraries.index') }}" role="search">
        <input type="search" name="q" value="{{ $searchTerm }}" placeholder="Search itinerary names or destinations" aria-label="Search community itineraries">
        <button type="submit">Search</button>
    </form>

    <div class="community-grid">
        @forelse ($itineraries as $itinerary)
            @php
                $duration = max(1, $itinerary->start_date->diffInDays($itinerary->end_date) + 1);
                $scheduledActivityCount = collect($itinerary->place_activity_schedule ?? [])->flatten()->unique()->count();
                $activityCount = $scheduledActivityCount ?: count($itinerary->activities ?? []);
            @endphp
            <article class="community-card">
                <h2><a href="{{ route('community-itineraries.show', $itinerary) }}">{{ $itinerary->name }}</a></h2>
                <p class="community-card-destination">{{ $itinerary->destination }}</p>
                <div class="community-card-meta"><span>{{ $duration }} {{ $duration === 1 ? 'day' : 'days' }}</span><span>{{ $activityCount }} activities</span></div>
                <p class="community-card-author">Shared by {{ $itinerary->user->name }}</p>
                <div class="community-card-actions">
                    <a href="{{ route('community-itineraries.show', $itinerary) }}">View itinerary</a>
                    <form method="POST" action="{{ route('community-itineraries.use', $itinerary) }}">
                        @csrf
                        <button class="community-use" type="submit">Use itinerary</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="community-empty">No shared itineraries match yet. Try another search or publish one of your own trips from My Trips.</p>
        @endforelse
    </div>

    @if ($itineraries->hasPages())
        <div class="community-pagination">{{ $itineraries->links() }}</div>
    @endif
</section>
@endsection
