@extends('layouts.app')

@section('title', 'Add activities')

@push('styles')
<style>
    .activities-page { max-width: 1180px; margin: 0 auto; }
    .activities-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 24px; }
    .activities-title { display: flex; align-items: center; gap: 15px; }
    .activities-back { color: #23445e; font-size: 27px; text-decoration: none; }
    .activities-title h1 { margin: 0; font-size: 26px; }
    .activities-title p { margin: 4px 0 0; color: #8190a0; font-size: 13px; }
    .activities-search-toggle { width: 44px; height: 44px; border: 1px solid #dfe7ee; border-radius: 50%; color: #25445e; background: white; font-size: 21px; cursor: pointer; }
    .activities-search { display: none; margin-bottom: 18px; }
    .activities-search.is-open { display: block; }
    .activities-search input { width: 100%; padding: 14px 16px; border: 1px solid #dfe7ee; border-radius: 11px; font: inherit; }
    .wizard-progress { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 26px; }
    .wizard-progress span { height: 4px; border-radius: 8px; background: #dfe7ee; }
    .wizard-progress span.is-complete { background: #0879df; }
    .date-strip { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
    .day-button { min-height: 78px; padding: 10px; border: 1px solid #e4eaf0; border-radius: 13px; color: #73869a; background: white; cursor: pointer; }
    .day-button span { display: block; }
    .day-button .weekday { margin-bottom: 6px; font-size: 12px; }
    .day-button .day-number { color: #17324d; font-size: 22px; }
    .day-button.is-active { border-color: #0879df; color: white; background: #0879df; }
    .day-button.is-active .day-number { color: white; }
    .activity-filter-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin: 16px 0 21px; }
    .activity-filters { display: flex; flex-wrap: wrap; gap: 9px; }
    .activity-filter { padding: 10px 17px; border: 1px solid #dfe7ee; border-radius: 999px; color: #6a7e92; background: white; font: inherit; font-size: 13px; cursor: pointer; }
    .activity-filter.is-active { border-color: #0879df; color: white; background: #0879df; }
    .map-link { color: #0879df; text-decoration: none; font-size: 14px; font-weight: 700; }
    .activity-section-heading { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 15px; }
    .activity-section-heading h2 { margin: 0; font-size: 25px; }
    .activity-section-heading span { color: #7b8794; font-size: 13px; }
    .activity-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
    .activity-card { position: relative; display: flex; min-height: 165px; overflow: hidden; border: 2px solid transparent; border-radius: 15px; background: white; box-shadow: 0 5px 18px rgba(24,52,79,.055); cursor: pointer; }
    .activity-card:has(input:checked) { border-color: #c6eadc; }
    .activity-card[hidden] { display: none; }
    .activity-card input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .activity-card img { width: 155px; min-height: 100%; object-fit: cover; }
    .activity-copy { flex: 1; align-self: center; padding: 17px 18px; }
    .activity-copy h3 { margin: 0 28px 7px 0; font-size: 16px; }
    .activity-meta { margin: 0 0 8px; color: #7b8794; font-size: 12px; }
    .activity-price { margin: 0; color: #0879df; font-size: 13px; font-weight: 700; }
    .activity-check { position: absolute; top: 50%; right: 16px; display: grid; width: 28px; height: 28px; place-items: center; border-radius: 50%; color: #087b60; background: #e4f5ed; font-size: 15px; transform: translateY(-50%); }
    .activity-card input:not(:checked) ~ .activity-check { color: #0879df; background: #e8f4ff; }
    .activity-count-row { display: flex; justify-content: space-between; gap: 10px; margin: 17px 0 18px; color: #213e59; font-size: 13px; font-weight: 700; }
    .activity-count-row span:last-child { color: #8190a0; font-weight: 400; }
    .activity-error, .activity-empty { display: none; padding: 12px 15px; border-radius: 10px; color: #9f2637; background: #fff0f1; font-size: 13px; }
    .activity-empty { color: #718096; background: white; text-align: center; }
    .review-button { display: flex; width: 100%; min-height: 56px; align-items: center; justify-content: center; gap: 10px; border: 0; border-radius: 11px; color: white; background: #0879df; font: inherit; font-size: 15px; font-weight: 700; cursor: pointer; }
    .review-button:hover { background: #0565bd; }
    @media (max-width: 900px) {
        .activities-page { padding: 0 1px; }
        .activities-toolbar { margin-bottom: 15px; }
        .activities-title { gap: 10px; }
        .activities-back { font-size: 22px; }
        .activities-title h1 { font-size: 16px; }
        .activities-title p { margin-top: 2px; font-size: 9px; }
        .activities-search-toggle { width: 34px; height: 34px; font-size: 17px; }
        .activities-search input { padding: 10px; font-size: 11px; }
        .wizard-progress { gap: 5px; margin-bottom: 15px; }
        .wizard-progress span { height: 3px; }
        .date-strip { gap: 5px; margin-bottom: 12px; }
        .day-button { min-height: 56px; padding: 5px; border-radius: 9px; }
        .day-button .weekday { margin-bottom: 3px; font-size: 8px; }
        .day-button .day-number { font-size: 13px; }
        .activity-filter-row { align-items: flex-start; margin: 10px 0 16px; }
        .activity-filters { gap: 5px; }
        .activity-filter { padding: 7px 10px; font-size: 9px; }
        .map-link { font-size: 9px; white-space: nowrap; }
        .activity-section-heading { margin-bottom: 9px; }
        .activity-section-heading h2 { font-size: 16px; }
        .activity-section-heading span { font-size: 9px; }
        .activity-grid { grid-template-columns: 1fr; gap: 8px; }
        .activity-card { min-height: 91px; border-radius: 11px; }
        .activity-card img { width: 66px; }
        .activity-copy { padding: 9px 10px; }
        .activity-copy h3 { margin: 0 22px 4px 0; font-size: 10px; }
        .activity-meta { margin-bottom: 4px; font-size: 8px; }
        .activity-price { font-size: 9px; }
        .activity-check { right: 8px; width: 21px; height: 21px; font-size: 11px; }
        .activity-count-row { margin: 12px 0; font-size: 9px; }
        .review-button { min-height: 43px; border-radius: 8px; font-size: 11px; }
    }
</style>
@endpush

@section('content')
@php
    $selectedActivities = $selectedActivitySlugs;
@endphp
<section class="activities-page">
    <header class="activities-toolbar">
        <div class="activities-title">
            <a class="activities-back" href="{{ route('trips.create', ['destination' => Str::before($trip['destination'], ',')]) }}" aria-label="Back to trip details">‹</a>
            <div><h1>Add activities</h1><p>{{ $trip['name'] }} · {{ \Carbon\Carbon::parse($trip['start_date'])->format('d M') }}–{{ \Carbon\Carbon::parse($trip['end_date'])->format('d M') }}</p></div>
        </div>
        <button class="activities-search-toggle" type="button" id="search-toggle" aria-label="Search activities">⌕</button>
    </header>

    <div class="wizard-progress" aria-label="Trip creation progress"><span class="is-complete"></span><span class="is-complete"></span><span></span></div>

    <form method="POST" action="{{ route('trips.activities.store') }}" id="activity-form">
        @csrf
        <input type="hidden" name="activity_date" id="activity-date" value="{{ $selectedDate }}">
        <input type="hidden" name="activity_schedule" id="activity-schedule" value="{{ json_encode($activitySchedule) }}">
        <label class="activities-search" id="activities-search"><input type="search" id="activity-search-input" placeholder="Search activities" aria-label="Search activities"></label>

        <div class="date-strip" id="date-strip">
            @foreach ($days as $index => $day)
                <button class="day-button {{ $selectedDate === $day['date'] ? 'is-active' : '' }}" type="button" data-date="{{ $day['date'] }}">
                    <span class="weekday">{{ $day['weekday'] }}</span>
                    <span class="day-number">{{ $day['day'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="activity-filter-row">
            <div class="activity-filters" role="group" aria-label="Filter activities">
                <button class="activity-filter is-active" type="button" data-filter="all">All places</button>
                @foreach ($categories as $category)
                    <button class="activity-filter" type="button" data-filter="{{ Str::slug($category) }}">{{ $category }}</button>
                @endforeach
            </div>
            <a class="map-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($trip['destination']) }}" target="_blank" rel="noopener noreferrer">Map view</a>
        </div>

        <div class="activity-section-heading">
            <h2>Places near your destination</h2>
            <span id="selected-count">{{ count($selectedActivities) }} places added</span>
        </div>

        <div class="activity-grid" id="activity-grid">
            @foreach ($places as $place)
                @php
                    $placeLocation = collect([$place->municipality_name, $place->province_name, $place->region_name])
                        ->filter(fn (?string $part): bool => $part !== null && $part !== $place->name)
                        ->unique()
                        ->implode(', ');
                    $placeSearch = Str::lower($place->name.' '.$placeLocation.' '.$place->category.' '.$place->summary);
                    $isSelected = in_array($place->slug, $selectedActivities, true);
                @endphp
                <label class="activity-card" data-category="{{ Str::slug($place->category) }}" data-search="{{ $placeSearch }}">
                    <input type="checkbox" name="activities[]" value="{{ $place->slug }}" @checked($isSelected)>
                    @if ($place->image_url)
                        <img src="{{ $place->image_url }}" alt="{{ $place->name }} in {{ $placeLocation }}" loading="lazy">
                    @endif
                    <div class="activity-copy"><h3>{{ $place->name }}</h3><p class="activity-meta">{{ $place->category }}{{ $placeLocation !== '' ? ' / '.$placeLocation : '' }}</p><p class="activity-price">Add to this day</p></div>
                    <span class="activity-check" aria-hidden="true">@if ($isSelected)&#10003;@else&#43;@endif</span>
                </label>
            @endforeach
        </div>
        <p class="activity-empty" id="activity-empty">No places match this filter.</p>
        @if ($errors->any())
            <p class="activity-error" style="display:block">{{ $errors->first() }}</p>
        @endif

        <div class="activity-count-row"><span id="count-label">{{ count($selectedActivities) }} places added</span><span id="selected-date-label">{{ \Carbon\Carbon::parse($selectedDate)->format('l, d F') }}</span></div>
        <button class="review-button" type="submit"><span aria-hidden="true">➜</span> Review itinerary</button>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const activityCards = [...document.querySelectorAll('.activity-card')];
    const filterButtons = [...document.querySelectorAll('.activity-filter')];
    const dateButtons = [...document.querySelectorAll('.day-button')];
    const activitySearchInput = document.getElementById('activity-search-input');
    const activitySearch = document.getElementById('activities-search');
    const activityDateInput = document.getElementById('activity-date');
    const activityScheduleInput = document.getElementById('activity-schedule');
    const selectedCount = document.getElementById('selected-count');
    const countLabel = document.getElementById('count-label');
    const selectedDateLabel = document.getElementById('selected-date-label');
    const emptyActivityMessage = document.getElementById('activity-empty');
    let activeFilter = 'all';
    let activeDate = activityDateInput.value;
    let activitySchedule = JSON.parse(activityScheduleInput.value || '{}');

    function updateActivityCount() {
        const selectedCountForDay = document.querySelectorAll('.activity-card input:checked').length;
        selectedCount.textContent = `${selectedCountForDay} places added`;
        countLabel.textContent = `${selectedCountForDay} places added`;
    }

    function saveActiveDateSelections() {
        activitySchedule[activeDate] = activityCards
            .map((card) => card.querySelector('input'))
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => checkbox.value);
        activityScheduleInput.value = JSON.stringify(activitySchedule);
        updateActivityCount();
    }

    function showDateSelections(date) {
        activeDate = date;
        activityDateInput.value = date;
        const selected = new Set(activitySchedule[date] || []);

        activityCards.forEach((card) => {
            card.querySelector('input').checked = selected.has(card.querySelector('input').value);
        });

        const selectedDate = new Date(`${date}T00:00:00`);
        selectedDateLabel.textContent = new Intl.DateTimeFormat('en', { weekday: 'long', day: '2-digit', month: 'long' }).format(selectedDate);
        updateActivityCount();
    }

    function filterActivities() {
        const query = activitySearchInput.value.trim().toLowerCase();
        let visible = 0;

        activityCards.forEach((card) => {
            const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
            const matchesSearch = !query || card.dataset.search.includes(query) || card.innerText.toLowerCase().includes(query);
            card.hidden = !matchesCategory || !matchesSearch;
            visible += card.hidden ? 0 : 1;
        });

        emptyActivityMessage.style.display = visible ? 'none' : 'block';
    }

    activityCards.forEach((card) => card.querySelector('input').addEventListener('change', saveActiveDateSelections));
    filterButtons.forEach((button) => button.addEventListener('click', () => {
        activeFilter = button.dataset.filter;
        filterButtons.forEach((filterButton) => filterButton.classList.toggle('is-active', filterButton === button));
        filterActivities();
    }));
    activitySearchInput.addEventListener('input', filterActivities);

    document.getElementById('search-toggle').addEventListener('click', () => {
        activitySearch.classList.toggle('is-open');
        if (activitySearch.classList.contains('is-open')) {
            activitySearchInput.focus();
        }
    });

    dateButtons.forEach((button) => button.addEventListener('click', () => {
        saveActiveDateSelections();
        dateButtons.forEach((dateButton) => dateButton.classList.toggle('is-active', dateButton === button));
        showDateSelections(button.dataset.date);
    }));

    document.getElementById('activity-form').addEventListener('submit', saveActiveDateSelections);
    filterActivities();
    updateActivityCount();
</script>
@endpush
