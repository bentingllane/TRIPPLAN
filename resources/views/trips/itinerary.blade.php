@extends('layouts.app')

@section('title', 'Your itinerary')

@push('styles')
<style>
    .itinerary-page { max-width: 1180px; margin: 0 auto; }
    .itinerary-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 22px; }
    .itinerary-heading { display: flex; align-items: center; gap: 14px; }
    .itinerary-back { color: #23445e; font-size: 27px; text-decoration: none; }
    .itinerary-heading h1 { margin: 0; font-size: 27px; }
    .share-button { display: grid; width: 44px; height: 44px; place-items: center; border: 1px solid #dfe7ee; border-radius: 50%; color: #25445e; background: white; font-size: 21px; text-decoration: none; cursor: pointer; }
    .trip-summary { display: flex; align-items: center; gap: 20px; margin-bottom: 18px; padding: 16px; border: 1px solid #e8eef3; border-radius: 18px; background: white; box-shadow: 0 5px 18px rgba(24,52,79,.05); }
    .trip-cover { width: 150px; height: 104px; flex: none; border-radius: 12px; background: #d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=500&auto=format&fit=crop') center/cover; }
    .trip-summary-copy { flex: 1; }
    .trip-summary-copy h2 { margin: 0 0 7px; font-size: 21px; }
    .trip-summary-meta { margin: 0 0 7px; color: #8090a0; font-size: 13px; }
    .trip-summary-stats { margin: 0; color: #0879df; font-size: 13px; font-weight: 700; }
    .trip-saved { color: #128563; }
    .trip-saved span { color: #35a985; }
    .quick-actions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 22px; }
    .quick-action { display: flex; min-height: 54px; align-items: center; justify-content: center; gap: 10px; border: 0; border-radius: 12px; color: #0879df; background: #e8f3ff; text-decoration: none; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
    .quick-action:hover { background: #dceeff; }
    .detail-panel { display: none; margin: -10px 0 20px; padding: 17px 20px; border: 1px solid #e2ebf2; border-radius: 12px; background: white; color: #526579; font-size: 14px; }
    .detail-panel.is-open { display: block; }
    .detail-panel strong { color: #17324d; }
    .day-tabs { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px; margin-bottom: 22px; }
    .day-tab { min-height: 45px; border: 1px solid #dfe7ee; border-radius: 999px; color: #70849a; background: white; font: inherit; font-size: 13px; cursor: pointer; }
    .day-tab.is-active { border-color: #0879df; color: white; background: #0879df; }
    .day-content { display: none; }
    .day-content.is-active { display: block; }
    .day-heading { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 8px; }
    .day-heading h2 { margin: 0; font-size: 21px; }
    .day-heading a { color: #0879df; text-decoration: none; font-size: 13px; font-weight: 700; }
    .weather-line { margin: 0 0 18px; color: #8190a0; font-size: 13px; }
    .timeline { display: grid; gap: 12px; }
    .timeline-item { display: grid; grid-template-columns: 72px 34px minmax(0, 1fr); align-items: center; gap: 12px; }
    .timeline-time { align-self: start; padding-top: 15px; color: #71869a; font-size: 13px; }
    .timeline-marker { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; color: #0879df; background: #e8f3ff; font-size: 12px; }
    .timeline-card { display: flex; min-height: 105px; align-items: center; gap: 15px; padding: 10px; border: 1px solid #edf1f4; border-radius: 14px; background: white; }
    .timeline-card img { width: 115px; height: 84px; flex: none; border-radius: 10px; object-fit: cover; }
    .timeline-card h3 { margin: 0 0 6px; font-size: 15px; }
    .timeline-card p { margin: 0; color: #8090a0; font-size: 12px; }
    .add-activity { display: flex; width: calc(100% - 118px); min-height: 54px; align-items: center; justify-content: center; gap: 10px; margin: 18px 0 0 118px; border-radius: 12px; color: #0879df; background: #e8f3ff; text-decoration: none; font-size: 14px; font-weight: 700; }
    .add-activity:hover { background: #dceeff; }
    @media (max-width: 900px) {
        .itinerary-page { padding: 0 1px; }
        .itinerary-toolbar { margin-bottom: 16px; }
        .itinerary-heading { gap: 9px; }
        .itinerary-back { font-size: 22px; }
        .itinerary-heading h1 { font-size: 16px; }
        .share-button { width: 34px; height: 34px; font-size: 17px; }
        .trip-summary { gap: 9px; margin-bottom: 12px; padding: 8px; border-radius: 13px; }
        .trip-cover { width: 50px; height: 56px; border-radius: 8px; }
        .trip-summary-copy h2 { margin-bottom: 4px; font-size: 13px; }
        .trip-summary-meta, .trip-summary-stats { margin-bottom: 3px; font-size: 8px; }
        .quick-actions { gap: 6px; margin-bottom: 14px; }
        .quick-action { min-height: 35px; gap: 5px; border-radius: 8px; font-size: 9px; }
        .detail-panel { margin: -7px 0 13px; padding: 11px; font-size: 10px; }
        .day-tabs { gap: 5px; margin-bottom: 15px; }
        .day-tab { min-height: 29px; font-size: 9px; }
        .day-heading { margin-bottom: 5px; }
        .day-heading h2 { font-size: 13px; }
        .day-heading a { font-size: 9px; }
        .weather-line { margin-bottom: 11px; font-size: 8px; }
        .timeline { gap: 8px; }
        .timeline-item { grid-template-columns: 34px 27px minmax(0, 1fr); gap: 7px; }
        .timeline-time { padding-top: 8px; font-size: 8px; }
        .timeline-marker { width: 21px; height: 21px; font-size: 9px; }
        .timeline-card { min-height: 59px; gap: 7px; padding: 5px; border-radius: 10px; }
        .timeline-card img { width: 47px; height: 48px; border-radius: 7px; }
        .timeline-card h3 { margin-bottom: 4px; font-size: 9px; }
        .timeline-card p { font-size: 7px; }
        .add-activity { width: calc(100% - 68px); min-height: 35px; gap: 6px; margin: 12px 0 0 68px; border-radius: 8px; font-size: 9px; }
    }
</style>
@endpush

@section('content')
<section class="itinerary-page">
    <header class="itinerary-toolbar">
        <div class="itinerary-heading"><a class="itinerary-back" href="{{ route('trips.activities') }}" aria-label="Back to activities">‹</a><h1>Your itinerary</h1></div>
        @if ($tripRecord)
            <a class="share-button" href="{{ route('trips.share', $tripRecord) }}" aria-label="Share itinerary">♧</a>
        @endif
    </header>

    <article class="trip-summary">
        <div class="trip-cover" role="img" aria-label="{{ $trip['destination'] }} landscape"></div>
        <div class="trip-summary-copy">
            <h2>{{ $trip['name'] }}</h2>
            <p class="trip-summary-meta">{{ \Carbon\Carbon::parse($trip['start_date'])->format('d M') }}–{{ \Carbon\Carbon::parse($trip['end_date'])->format('d M Y') }} · {{ $trip['travelers'] }} travelers</p>
            <p class="trip-summary-stats">{{ count($days) }} days · {{ $activityCount }} activities · <span class="trip-saved">Saved <span>✓</span></span></p>
        </div>
    </article>

    <div class="quick-actions">
        @if ($tripRecord)
            <a class="quick-action" href="{{ route('trips.route', $tripRecord) }}"><span aria-hidden="true">⌖</span> Map</a>
        @else
            <a class="quick-action" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($trip['destination']) }}" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">⌖</span> Map</a>
        @endif
        <a class="quick-action" href="{{ route('trips.budget', $tripRecord ?? (int) session('trip_record_id')) }}"><span aria-hidden="true">▣</span> Budget</a>
        @if ($tripRecord)
            <a class="quick-action" href="{{ route('trips.crew', $tripRecord) }}"><span aria-hidden="true">Crew</span> Travel crew</a>
        @else
            <button class="quick-action" type="button" data-panel="group-panel"><span aria-hidden="true">Crew</span> Group</button>
        @endif
    </div>
    <div class="detail-panel" id="group-panel"><strong>{{ $trip['travelers'] }} travelers</strong> are included in this itinerary. Travel style: {{ ucfirst($trip['travel_style']) }}.</div>

    <div class="day-tabs" role="tablist" aria-label="Itinerary days">
        @foreach ($days as $index => $day)
            <button class="day-tab {{ $index === $activeDayIndex ? 'is-active' : '' }}" type="button" role="tab" aria-selected="{{ $index === $activeDayIndex ? 'true' : 'false' }}" data-day="{{ $index }}">Day {{ $index + 1 }}</button>
        @endforeach
    </div>

    @foreach ($days as $index => $day)
        <section class="day-content {{ $index === $activeDayIndex ? 'is-active' : '' }}" id="day-content-{{ $index }}" role="tabpanel">
            <div class="day-heading"><h2>{{ $day['label'] }}</h2><a href="{{ route('trips.activities') }}">Edit day</a></div>
            <p class="weather-line"><span aria-hidden="true">☼</span> &nbsp; {{ $day['weather'] }}</p>
            <div class="timeline">
                @foreach ($day['activities'] as $activityIndex => $activity)
                    <article class="timeline-item">
                        <time class="timeline-time">{{ $activity['time'] }}</time>
                        <span class="timeline-marker">{{ $activityIndex + 1 }}</span>
                        <div class="timeline-card">
                            <img src="{{ $activity['image'] }}" alt="{{ $activity['name'] }}">
                            <div><h3>{{ $activity['name'] }}</h3><p>{{ $activity['details'] }}</p></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    <a class="add-activity" href="{{ route('trips.activities') }}"><span aria-hidden="true">＋</span> Add an activity</a>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.day-tab').forEach((button) => button.addEventListener('click', () => {
        document.querySelectorAll('.day-tab').forEach((tab) => {
            const isSelected = tab === button;
            tab.classList.toggle('is-active', isSelected);
            tab.setAttribute('aria-selected', String(isSelected));
        });

        document.querySelectorAll('.day-content').forEach((panel) => {
            panel.classList.toggle('is-active', panel.id === `day-content-${button.dataset.day}`);
        });
    }));

    document.querySelectorAll('[data-panel]').forEach((button) => button.addEventListener('click', () => {
        const selectedPanel = document.getElementById(button.dataset.panel);
        document.querySelectorAll('.detail-panel').forEach((panel) => {
            if (panel !== selectedPanel) {
                panel.classList.remove('is-open');
            }
        });
        selectedPanel.classList.toggle('is-open');
    }));

</script>
@endpush

