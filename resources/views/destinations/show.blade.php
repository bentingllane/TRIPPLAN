@extends('layouts.app')

@section('title', $destination->name)

@push('styles')
<style>
    .destination-guide { max-width:1160px; margin:0 auto; }
    .guide-back { display:inline-flex; align-items:center; gap:9px; margin-bottom:17px; color:#0879df; text-decoration:none; font-size:13px; font-weight:700; }
    .guide-layout { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(360px,.9fr); gap:30px; align-items:stretch; }
    .guide-image { min-height:440px; overflow:hidden; border-radius:20px; background:linear-gradient(140deg,#155e75,#0e7490 52%,#38a3a5); }
    .guide-image img { width:100%; height:100%; min-height:440px; object-fit:cover; }
    .guide-image-placeholder { display:grid; min-height:440px; place-items:center; color:white; background:radial-gradient(circle at 70% 30%,rgba(255,255,255,.35),transparent 26%),linear-gradient(135deg,#155e75,#0e7490 52%,#38a3a5); }
    .guide-image-placeholder span { display:grid; width:84px; height:84px; place-items:center; border:1px solid rgba(255,255,255,.65); border-radius:50%; background:rgba(255,255,255,.14); font-size:32px; }
    .guide-copy { display:flex; flex-direction:column; justify-content:center; }
    .guide-category { display:inline-flex; width:fit-content; margin-bottom:12px; padding:7px 11px; border-radius:99px; color:#0879df; background:#e8f3ff; font-size:11px; font-weight:800; }
    .guide-location { margin:0 0 7px; color:#71869a; font-size:13px; }
    .guide-copy h1 { margin:0 0 12px; color:#17324d; font-size:clamp(36px,4vw,54px); line-height:1.08; }
    .guide-description { margin:0 0 21px; color:#657a8e; font-size:16px; line-height:1.7; }
    .guide-quick-facts { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .fact-card { min-height:76px; padding:13px 15px; border:1px solid #e6edf2; border-radius:12px; background:#fff; }
    .fact-card span { display:block; margin-bottom:6px; color:#8190a0; font-size:11px; }
    .fact-card strong { color:#17324d; font-size:13px; }
    .guide-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:17px; }
    .guide-actions a { display:inline-flex; min-height:43px; align-items:center; justify-content:center; padding:0 15px; border:1px solid #dce5ed; border-radius:9px; color:#0879df; background:white; text-decoration:none; font-size:12px; font-weight:700; }
    .guide-actions a:first-child { border-color:#0879df; color:white; background:#0879df; }
    .guide-sections { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin-top:23px; }
    .guide-section { padding:20px; border:1px solid #e6edf2; border-radius:15px; background:#fff; }
    .guide-section h2 { margin:0 0 12px; font-size:17px; }
    .guide-section p,.guide-section li { color:#687d91; font-size:13px; line-height:1.6; }
    .guide-section p { margin:0; }
    .guide-section ul { margin:0; padding-left:19px; }
    .expense-estimate { grid-column:1/-1; }
    .expense-list { list-style:none; padding:0 !important; }
    .expense-list li { display:flex; justify-content:space-between; gap:16px; padding:9px 0; border-bottom:1px solid #edf1f4; }
    .expense-list li:last-child { border-bottom:0; }
    .expense-list strong { color:#17324d; white-space:nowrap; }
    .expense-note { margin-top:12px !important; font-size:11px !important; }
    .activity-filters { display:flex; flex-wrap:wrap; gap:7px; margin:0 0 14px; }
    .activity-filter { min-height:34px; padding:0 12px; border:1px solid #dce5ed; border-radius:99px; color:#526579; background:#fff; font:inherit; font-size:11px; font-weight:700; cursor:pointer; }
    .activity-filter[aria-pressed="true"] { border-color:#0879df; color:#fff; background:#0879df; }
    .destination-activity-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; padding:0 !important; list-style:none; }
    .destination-activity { min-height:82px; padding:12px; border:1px solid #e6edf2; border-radius:11px; background:#fbfdff; }
    .destination-activity[hidden] { display:none; }
    .destination-activity strong { display:block; color:#294760; font-size:12px; }
    .destination-activity small { display:block; margin-top:5px; color:#8190a0; font-size:10px; }
    .destination-activity > span { display:block; margin-top:7px; color:#0879df; font-size:11px; font-weight:750; }
    .guide-source { margin:17px 0 5px; color:#8190a0; font-size:11px; }
    .guide-source a { color:#0879df; text-decoration:none; }
    .guide-image-credit { margin-top:8px; color:#e8f2f7; font-size:10px; text-align:right; }
    .recommended-itinerary { grid-column:1/-1; padding:22px; border-color:#d9eaf7; background:linear-gradient(145deg,#f5faff,#fff 68%); }
    .itinerary-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; margin-bottom:16px; }
    .itinerary-heading h2 { margin:0 0 5px; font-size:21px; }
    .itinerary-heading p { margin:0; color:#71869a; font-size:12px; }
    .itinerary-duration { flex:none; padding:8px 11px; border-radius:99px; color:#0879df; background:#e8f3ff; font-size:11px; font-weight:800; }
    .itinerary-day-picker { display:flex; align-items:center; gap:9px; margin:0 0 14px; }
    .itinerary-day-picker label { color:#526579; font-size:12px; font-weight:700; }
    .itinerary-day-picker select { min-height:38px; padding:0 10px; border:1px solid #dfe7ee; border-radius:8px; color:#294760; background:#fff; font:inherit; font-size:12px; }
    .itinerary-day-picker button,.save-recommended-trip { display:inline-flex; min-height:38px; align-items:center; justify-content:center; padding:0 13px; border:1px solid #0879df; border-radius:8px; color:#fff; background:#0879df; font:inherit; font-size:12px; font-weight:750; cursor:pointer; }
    .itinerary-day-picker button:hover,.save-recommended-trip:hover { border-color:#0565bd; background:#0565bd; }
    .itinerary-days { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
    .itinerary-day { padding:15px; border:1px solid #e5edf4; border-radius:12px; background:#fff; }
    .itinerary-day h3 { margin:0 0 11px; color:#18344f; font-size:14px; }
    .itinerary-activity { display:flex; justify-content:space-between; gap:10px; padding:10px 0; border-top:1px solid #edf1f5; }
    .itinerary-activity strong { display:block; color:#294760; font-size:12px; }
    .itinerary-activity small { display:block; margin-top:4px; color:#8190a0; font-size:10px; }
    .itinerary-activity > span { flex:none; color:#0879df; font-size:10px; font-weight:750; text-align:right; }
    .itinerary-day-total { display:flex; justify-content:space-between; gap:8px; margin-top:8px; padding-top:10px; border-top:1px solid #e7edf2; color:#71869a; font-size:10px; }
    .itinerary-day-total strong { color:#18344f; }
    .itinerary-estimate-note { margin:13px 0 0 !important; color:#8190a0 !important; font-size:10px !important; }
    .guide-actions a.build-itinerary { border-color:#0879df; color:#fff; background:#0879df; }
    .guide-actions a.build-itinerary:hover { border-color:#0565bd; background:#0565bd; }
    @media(max-width:900px) {
        .destination-guide { padding:0 1px; }
        .guide-back { margin-bottom:11px; font-size:11px; }
        .guide-layout { display:flex; flex-direction:column; gap:12px; }
        .guide-image,.guide-image img,.guide-image-placeholder { min-height:0; aspect-ratio:1.7; border-radius:13px; }
        .guide-image img { height:100%; }
        .guide-image-placeholder span { width:46px; height:46px; font-size:19px; }
        .guide-copy { display:block; }
        .guide-category { margin-bottom:7px; padding:5px 8px; font-size:9px; }
        .guide-location { margin-bottom:4px; font-size:10px; }
        .guide-copy h1 { margin-bottom:7px; font-size:25px; }
        .guide-description { margin-bottom:11px; font-size:12px; line-height:1.55; }
        .guide-quick-facts { gap:6px; }
        .fact-card { min-height:58px; padding:8px; border-radius:9px; }
        .fact-card span { margin-bottom:3px; font-size:9px; }
        .fact-card strong { font-size:11px; }
        .guide-actions { gap:6px; margin-top:10px; }
        .guide-actions a { min-height:37px; padding:0 9px; border-radius:7px; font-size:10px; }
        .guide-sections { grid-template-columns:1fr; gap:8px; margin-top:12px; }
        .guide-section { padding:13px; border-radius:10px; }
        .guide-section h2 { margin-bottom:7px; font-size:14px; }
        .guide-section p,.guide-section li { font-size:11px; line-height:1.5; }
        .guide-section ul { padding-left:15px; }
        .destination-activity-list { grid-template-columns:1fr; gap:6px; }
        .destination-activity { min-height:0; padding:10px; }
        .activity-filters { gap:5px; margin-bottom:9px; }
        .activity-filter { min-height:31px; padding:0 9px; font-size:10px; }
        .recommended-itinerary { padding:13px; }
        .itinerary-heading { gap:8px; margin-bottom:10px; }
        .itinerary-heading h2 { font-size:16px; }
        .itinerary-heading p { font-size:10px; }
        .itinerary-duration { padding:6px 8px; font-size:9px; }
        .itinerary-day-picker { flex-wrap:wrap; gap:6px; margin-bottom:9px; }
        .itinerary-day-picker label { font-size:10px; }
        .itinerary-day-picker select,.itinerary-day-picker button,.save-recommended-trip { min-height:34px; font-size:10px; }
        .itinerary-day-picker select { padding:0 8px; }
        .itinerary-day-picker button,.save-recommended-trip { padding:0 10px; }
        .itinerary-days { grid-template-columns:1fr; gap:8px; }
        .itinerary-day { padding:11px; }
        .itinerary-day h3 { font-size:13px; }
        .itinerary-activity strong { font-size:11px; }
        .itinerary-activity small,.itinerary-activity > span { font-size:9px; }
        .itinerary-day-total { font-size:9px; }
        .itinerary-estimate-note { font-size:9px !important; }
        .guide-source { margin-top:11px; font-size:9px; }
        .guide-image-credit { font-size:8px; }
    }
</style>
@endpush

@section('content')
@php
    $locationParts = array_filter([$destination->municipality_name, $destination->province_name, $destination->region_name]);
    $fullLocation = implode(', ', $locationParts);
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($destination->name.', '.$fullLocation);
    $destinationActivities = $destination->suggestedActivities();
    $activityTypes = collect($destinationActivities)->pluck('type')->unique()->values();
@endphp
<article class="destination-guide">
    <a class="guide-back" href="{{ route('explore') }}"><span aria-hidden="true">&lsaquo;</span> Back to Philippine destinations</a>
    <div class="guide-layout">
        <div>
            <div class="guide-image">
                @if ($destination->image_url)
                    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }} in {{ $fullLocation }}">
                    @if ($destination->image_credit)<p class="guide-image-credit">{{ $destination->image_credit }}</p>@endif
                @else
                    <div class="guide-image-placeholder" role="img" aria-label="Photo not available for {{ $destination->name }}"><span aria-hidden="true">&#9678;</span></div>
                @endif
            </div>
        </div>
        <section class="guide-copy">
            <span class="guide-category">{{ $destination->category }}</span>
            <p class="guide-location">{{ $fullLocation }}</p>
            <h1>{{ $destination->name }}</h1>
            <p class="guide-description">{{ $destination->description }}</p>
            <div class="guide-quick-facts">
                <div class="fact-card"><span>Region</span><strong>{{ $destination->region_name }}</strong></div>
                <div class="fact-card"><span>Province</span><strong>{{ $destination->province_name ?? 'Not applicable' }}</strong></div>
                <div class="fact-card"><span>Best time to visit</span><strong>{{ $destination->best_time ?: 'Not available' }}</strong></div>
                <div class="fact-card"><span>Entrance fee</span><strong>{{ $destination->entrance_fee ?: 'Not available' }}</strong></div>
                <div class="fact-card"><span>Operating hours</span><strong>{{ $destination->operating_hours ?: 'Not available' }}</strong></div>
                <div class="fact-card"><span>Exact city / municipality</span><strong>{{ $destination->municipality_name ?: 'Not available' }}</strong></div>
            </div>
            <div class="guide-actions"><a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">Open map location</a><a href="{{ route('explore', ['region' => $destination->region_name, 'province' => $destination->province_name]) }}">More in this area</a></div>
        </section>
    </div>

    <div class="guide-sections">
        <section class="guide-section recommended-itinerary" aria-labelledby="recommended-itinerary-heading">
            <div class="itinerary-heading">
                <div><h2 id="recommended-itinerary-heading">Recommended {{ $recommendedItinerary['days'] }}-day itinerary</h2><p>{{ $recommendedItinerary['activity_count'] }} suggested activities, arranged by day</p></div>
                <span class="itinerary-duration">{{ $recommendedItinerary['days'] }} days</span>
            </div>
            <form class="itinerary-day-picker" method="GET" action="{{ route('destinations.show', $destination->slug) }}">
                <label for="itinerary-days">Trip length</label>
                <select id="itinerary-days" name="days">
                    @for ($day = 1; $day <= 7; $day++)
                        <option value="{{ $day }}" @selected($recommendedItinerary['days'] === $day)>{{ $day }} {{ $day === 1 ? 'day' : 'days' }}</option>
                    @endfor
                </select>
                <button type="submit">Update itinerary</button>
            </form>
            <div class="itinerary-days">
                @foreach ($recommendedItinerary['schedule'] as $dayPlan)
                    <article class="itinerary-day">
                        <h3>Day {{ $dayPlan['day'] }}</h3>
                        @foreach ($dayPlan['activities'] as $activity)
                            <div class="itinerary-activity">
                                <div><strong>{{ $activity['name'] }}</strong><small>{{ $activity['type'] }}</small></div>
                                <span>PHP {{ number_format($activity['estimate_min']) }}–{{ number_format($activity['estimate_max']) }}<br>per person</span>
                            </div>
                        @endforeach
                        <div class="itinerary-day-total"><span>Activity estimate for the day</span><strong>PHP {{ number_format(array_sum(array_column($dayPlan['activities'], 'estimate_min'))) }}–{{ number_format(array_sum(array_column($dayPlan['activities'], 'estimate_max'))) }}</strong></div>
                    </article>
                @endforeach
            </div>
            <p class="itinerary-estimate-note">Suggested activity costs total PHP {{ number_format($recommendedItinerary['estimate_min']) }}–{{ number_format($recommendedItinerary['estimate_max']) }} per person for {{ $recommendedItinerary['days'] }} days. Estimates are approximate; transport and accommodation are not included.</p>
            <form method="POST" action="{{ route('destinations.save-itinerary', $destination->slug) }}">
                @csrf
                <input type="hidden" name="days" value="{{ $recommendedItinerary['days'] }}">
                <button class="save-recommended-trip" type="submit">Save trip to My Trips</button>
            </form>
        </section>
        <section class="guide-section"><h2>Activities at this place</h2><p style="margin-bottom:13px">Choose a category to see what you can do here, with a rough cost per person.</p>
            <div class="activity-filters" role="group" aria-label="Filter activities by category">
                <button class="activity-filter" type="button" data-activity-filter="all" aria-pressed="true">All activities</button>
                @foreach ($activityTypes as $activityType)
                    <button class="activity-filter" type="button" data-activity-filter="{{ Str::slug($activityType) }}" aria-pressed="false">{{ $activityType }}</button>
                @endforeach
            </div>
            @if (count($destinationActivities))
                <ul class="destination-activity-list">
                    @foreach ($destinationActivities as $activity)
                        <li class="destination-activity" data-activity-category="{{ Str::slug($activity['type']) }}">
                            <strong>{{ $activity['name'] }}</strong>
                            <small>{{ $activity['type'] }}</small>
                            <span>₱{{ number_format($activity['estimate_min']) }}–₱{{ number_format($activity['estimate_max']) }} per person</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No activity suggestions are available yet.</p>
            @endif
        </section>
        <section class="guide-section"><h2>Travel tips</h2><p>{{ $destination->travel_tips ?: 'Not available' }}</p></section>
        <section class="guide-section"><h2>Nearby attractions</h2>
            @if (is_array($destination->nearby_attractions) && count($destination->nearby_attractions))<ul>@foreach ($destination->nearby_attractions as $attraction)<li>{{ $attraction }}</li>@endforeach</ul>@else<p>Not available</p>@endif
        </section>
        <section class="guide-section expense-estimate"><h2>Possible expenses per person</h2>
            <ul class="expense-list">@foreach ($destination->possibleExpenses() as $expense)<li><span>{{ $expense['label'] }}@if ($expense['optional']) <small>(optional)</small>@endif</span><strong>{{ $expense['amount'] }}</strong></li>@endforeach</ul>
            <p class="expense-note">Rough planning estimates only. Amounts can change and may vary by route, provider, and choices. Intercity travel and accommodation are not included. Check current fees with the local tourism office before your visit.</p>
        </section>
        <section class="guide-section"><h2>Location</h2><p>{{ $fullLocation ?: 'Not available' }}</p><p style="margin-top:10px"><a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">View this location in Google Maps</a></p></section>
    </div>
    <p class="guide-source">Information source: <a href="{{ $destination->source_url }}" target="_blank" rel="noopener noreferrer">{{ $destination->source_name }}</a>@if ($destination->image_source_url) &middot; Photo: <a href="{{ $destination->image_source_url }}" target="_blank" rel="noopener noreferrer">{{ $destination->image_credit ?: 'Image source' }}</a>@endif</p>
</article>
<script>
    document.querySelectorAll('[data-activity-filter]').forEach((filterButton) => {
        filterButton.addEventListener('click', () => {
            const selectedCategory = filterButton.dataset.activityFilter;

            document.querySelectorAll('[data-activity-filter]').forEach((button) => {
                button.setAttribute('aria-pressed', String(button === filterButton));
            });

            document.querySelectorAll('[data-activity-category]').forEach((activity) => {
                activity.hidden = selectedCategory !== 'all' && activity.dataset.activityCategory !== selectedCategory;
            });
        });
    });
</script>
@endsection
