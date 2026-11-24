@extends('layouts.app')

@section('title', $trip->name)

@push('styles')
<style>
    .community-detail { max-width:1000px; margin:0 auto; }
    .community-detail-back { display:inline-flex; gap:7px; margin-bottom:17px; color:#0879df; font-size:12px; font-weight:750; text-decoration:none; }
    .community-detail-header { display:flex; align-items:flex-start; justify-content:space-between; gap:20px; margin-bottom:19px; padding:24px; border:1px solid #e4ebf1; border-radius:16px; background:#fff; }
    .community-detail-header h1 { margin:0 0 6px; font-size:27px; }
    .community-detail-header p { margin:0 0 8px; color:#0879df; font-size:13px; font-weight:700; }
    .community-detail-header small { color:#8190a0; font-size:11px; }
    .community-detail-form { flex:none; }
    .community-use { min-height:42px; padding:0 15px; border:0; border-radius:9px; color:#fff; background:#0879df; font:inherit; font-size:12px; font-weight:750; cursor:pointer; }
    .community-use:hover { background:#0565bd; }
    .community-days { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:13px; }
    .community-day { padding:17px; border:1px solid #e5edf4; border-radius:13px; background:#fff; }
    .community-day h2 { margin:0 0 10px; font-size:16px; }
    .community-activity { display:flex; justify-content:space-between; gap:13px; padding:11px 0; border-top:1px solid #edf1f5; }
    .community-activity strong { display:block; color:#294760; font-size:12px; }
    .community-activity small { display:block; margin-top:4px; color:#8190a0; font-size:10px; }
    .community-activity > span { flex:none; color:#0879df; font-size:10px; font-weight:750; text-align:right; }
    .community-disclosure { margin:13px 0 0; color:#8190a0; font-size:10px; }
    @media(max-width:900px) {
        .community-detail-back { margin-bottom:11px; font-size:10px; }
        .community-detail-header { flex-direction:column; gap:12px; padding:14px; border-radius:11px; }
        .community-detail-header h1 { font-size:20px; }
        .community-detail-header p { font-size:11px; }
        .community-detail-header small { font-size:10px; }
        .community-use { min-height:36px; font-size:10px; }
        .community-days { grid-template-columns:1fr; gap:8px; }
        .community-day { padding:12px; }
        .community-day h2 { font-size:14px; }
        .community-activity strong { font-size:11px; }
        .community-activity small,.community-activity > span { font-size:9px; }
        .community-disclosure { font-size:9px; }
    }
</style>
@endpush

@section('content')
<section class="community-detail">
    <a class="community-detail-back" href="{{ route('community-itineraries.index') }}"><span aria-hidden="true">&lsaquo;</span> Community itineraries</a>
    <header class="community-detail-header">
        <div>
            <h1>{{ $trip->name }}</h1>
            <p>{{ $trip->destination }}</p>
            <small>{{ $dayCount }} {{ $dayCount === 1 ? 'day' : 'days' }} &middot; Shared by {{ $trip->user->name }}</small>
        </div>
        <form class="community-detail-form" method="POST" action="{{ route('community-itineraries.use', $trip) }}">
            @csrf
            <button class="community-use" type="submit">Save a copy to My Trips</button>
        </form>
    </header>

    <div class="community-days">
        @foreach ($schedule as $day)
            <article class="community-day">
                <h2>Day {{ $day['day'] }}</h2>
                @forelse ($day['activities'] as $activity)
                    <div class="community-activity">
                        <div><strong>{{ $activity['name'] }}</strong><small>{{ $activity['place'] }} &middot; {{ $activity['type'] }}</small></div>
                        <span>{{ $activity['estimate'] }}</span>
                    </div>
                @empty
                    <p class="community-disclosure">No activities were added for this day.</p>
                @endforelse
            </article>
        @endforeach
    </div>
    <p class="community-disclosure">This published itinerary shows its name, destination, duration, activities, and the author's profile name. Travel dates, group size, group budget, expenses, and email addresses are not shared.</p>
</section>
@endsection
