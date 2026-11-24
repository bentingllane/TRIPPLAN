@extends('layouts.app')

@section('title', 'My Trips')

@push('styles')
<style>
    .my-trips-page { max-width:1180px; margin:0 auto; }
    .my-trips-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:26px; }
    .my-trips-tools { display:flex; align-items:center; gap:10px; }
    .feature-preview-link { display:inline-flex; min-height:48px; align-items:center; justify-content:center; padding:0 16px; border:1px solid #d9e5ef; border-radius:10px; color:#0879df; background:#fff; text-decoration:none; font-size:13px; font-weight:700; }
    .my-trips-heading p { margin:0 0 8px; color:#8190a0; font-size:14px; }
    .my-trips-heading h1 { margin:0; font-size:38px; }
    .create-trip-link { display:inline-flex; min-height:48px; align-items:center; justify-content:center; padding:0 18px; border-radius:10px; color:white; background:#0879df; text-decoration:none; font-size:14px; font-weight:700; }
    .trip-list { display:grid; gap:16px; }
    .my-trip-card { display:grid; grid-template-columns:170px minmax(0,1fr) minmax(190px,220px); align-items:center; gap:20px; padding:16px; border:1px solid #e7edf2; border-radius:17px; background:white; box-shadow:0 5px 18px rgba(24,52,79,.05); }
    .my-trip-cover { width:170px; height:126px; border-radius:12px; background:#d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=700&amp;auto=format&amp;fit=crop') center/cover; }
    .my-trip-copy { min-width:0; }
    .my-trip-copy h2 { margin:0 0 6px; overflow-wrap:anywhere; font-size:21px; }
    .my-trip-destination { margin:0 0 12px; color:#718096; font-size:13px; }
    .my-trip-meta { display:flex; flex-wrap:wrap; gap:15px; color:#536a80; font-size:13px; }
    .my-trip-meta span { white-space:nowrap; }
    .my-trip-actions { display:flex; flex-direction:column; gap:9px; min-width:0; width:100%; }
    .my-trip-actions a { display:flex; min-height:40px; align-items:center; justify-content:center; padding:0 12px; border-radius:9px; color:#0879df; background:#e8f3ff; text-decoration:none; font-size:12px; font-weight:700; }
    .my-trip-actions a:first-child { color:white; background:#0879df; }
    .my-trip-actions form { margin:0; }
    .trip-publication-button { width:100%; min-height:40px; padding:0 10px; border:1px solid #b9dafa; border-radius:9px; color:#0879df; background:#f5faff; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .trip-publication-button.is-public { color:#536a80; border-color:#dce5ed; background:#f1f5f8; }
    .trip-publication-note { margin:2px 0 0; color:#8190a0; font-size:9px; line-height:1.4; }
    .trip-delete-button { width:100%; min-height:38px; border:1px solid #f0cbd0; border-radius:9px; color:#b83242; background:#fff7f8; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .trip-delete-button:hover { border-color:#dc8892; background:#ffedef; }
    .trip-saved-message { margin-bottom:18px; padding:13px 16px; border:1px solid #bce8d0; border-radius:10px; color:#176b46; background:#e9f8f0; }
    .empty-trips { padding:55px 25px; border:1px dashed #cdd9e3; border-radius:17px; background:white; text-align:center; }
    .empty-trips h2 { margin:0 0 8px; font-size:24px; }
    .empty-trips p { margin:0 0 20px; color:#718096; }
    @media(max-width:1100px) {
        .my-trips-heading { align-items:center; margin-bottom:17px; }
        .my-trips-heading p { margin-bottom:5px; font-size:10px; }
        .my-trips-heading h1 { font-size:22px; }
        .create-trip-link { min-height:36px; padding:0 11px; border-radius:8px; font-size:10px; }
        .feature-preview-link { min-height:34px; padding:0 9px; border-radius:8px; font-size:9px; }
        .my-trips-tools { gap:5px; }
        .trip-list { gap:10px; }
        .my-trip-card { grid-template-columns:70px minmax(0,1fr); gap:10px; padding:9px; border-radius:12px; }
        .my-trip-cover { width:70px; height:75px; border-radius:8px; }
        .my-trip-copy h2 { margin-bottom:4px; font-size:12px; }
        .my-trip-destination { margin-bottom:7px; font-size:9px; }
        .my-trip-meta { gap:8px; font-size:8px; }
        .my-trip-actions { grid-column:1/-1; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); min-width:0; }
        .my-trip-actions a { flex:1; min-height:34px; font-size:9px; }
        .trip-publication-button { min-height:34px; border-radius:7px; font-size:9px; }
        .trip-delete-button { min-height:34px; border-radius:7px; font-size:9px; }
        .trip-publication-note { grid-column:1/-1; font-size:8px; }
        .trip-saved-message { margin-bottom:12px; padding:10px; font-size:10px; }
        .empty-trips { padding:35px 18px; }
        .empty-trips h2 { font-size:17px; }
        .empty-trips p { font-size:11px; }
    }
</style>
@endpush

@section('content')
<section class="my-trips-page">
    @if (session('trip_saved'))<p class="trip-saved-message">{{ session('trip_saved') }}</p>@endif
    @if (session('trip_publication_status'))<p class="trip-saved-message">{{ session('trip_publication_status') }}</p>@endif
    <header class="my-trips-heading">
        <div><p>Your saved adventures</p><h1>My Trips</h1></div>
        <div class="my-trips-tools"><a class="feature-preview-link" href="{{ route("feature-preview") }}">Feature preview</a><a class="create-trip-link" href="{{ route("trips.create") }}">+ &nbsp; Plan a new trip</a></div>
    </header>

    @if ($trips->isEmpty())
        <div class="empty-trips">
            <h2>Your next adventure starts here</h2>
            <p>Create a trip and it will be saved here for you.</p>
            <a class="create-trip-link" href="{{ route('trips.create') }}">Create your first trip</a>
        </div>
    @else
        <div class="trip-list">
            @foreach ($trips as $trip)
                @php
                    $scheduledActivityCount = collect($trip->place_activity_schedule ?? [])->flatten()->unique()->count();
                    $activityCount = $scheduledActivityCount ?: count($trip->activities ?? []);
                @endphp
                <article class="my-trip-card">
                    <div class="my-trip-cover" role="img" aria-label="{{ $trip->destination }}"></div>
                    <div class="my-trip-copy">
                        <h2>{{ $trip->name }}</h2>
                        <p class="my-trip-destination">{{ $trip->destination }}</p>
                        <div class="my-trip-meta">
                            <span>▦ &nbsp; {{ $trip->start_date->format('d M') }}–{{ $trip->end_date->format('d M Y') }}</span>
                            <span>♙ &nbsp; {{ $trip->travelers }} travelers</span>
                            <span>✦ &nbsp; {{ $activityCount }} activities</span>
                            <span>₱{{ number_format($trip->group_budget) }}</span>
                        </div>
                    </div>
                    <div class="my-trip-actions">
                        <a href="{{ route('trips.show', $trip) }}">View / edit itinerary</a>
                        <a href="{{ route('trips.route', $trip) }}">Explore route</a>
                        <a href="{{ route('trips.budget', $trip) }}">Budget &amp; expenses</a>
                        <a href="{{ route('trips.crew', $trip) }}">Travel crew</a>
                        <a href="{{ route('trips.share', $trip) }}">Share itinerary</a>
                        <form method="POST" action="{{ route('trips.publication.update', $trip) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_public" value="{{ $trip->is_public ? '0' : '1' }}">
                            <button class="trip-publication-button {{ $trip->is_public ? 'is-public' : '' }}" type="submit">{{ $trip->is_public ? 'Remove from homepage' : 'Publish on homepage' }}</button>
                        </form>
                        <form method="POST" action="{{ route('trips.destroy', $trip) }}" onsubmit="return confirm('Delete this trip and its expenses and messages? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button class="trip-delete-button" type="submit">Delete trip</button>
                        </form>
                        <p class="trip-publication-note">Publishing shows the itinerary name, destination, activities, duration, and your profile name. Dates, group size, budget, and expenses stay private.</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
