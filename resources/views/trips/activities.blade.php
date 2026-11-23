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
    .activity-type-filter { display:flex; align-items:center; gap:10px; margin:0 0 16px; color:#718096; font-size:12px; }
    .activity-type-filter select { min-height:39px; padding:0 12px; border:1px solid #dfe7ee; border-radius:9px; color:#526579; background:white; font:inherit; }
    .map-link { color: #0879df; text-decoration: none; font-size: 14px; font-weight: 700; }
    .activity-section-heading { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 15px; }
    .activity-section-heading h2 { margin: 0; font-size: 25px; }
    .activity-section-heading span { color: #7b8794; font-size: 13px; }
    .activity-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
    .activity-card { overflow: hidden; border: 2px solid transparent; border-radius: 15px; background: white; box-shadow: 0 5px 18px rgba(24,52,79,.055); }
    .activity-card:has(.place-choice input:checked) { border-color: #c6eadc; }
    .activity-card[hidden] { display: none; }
    .place-choice { display: flex; min-height: 155px; align-items: center; gap: 15px; padding: 12px; cursor: pointer; }
    .place-choice input { width: 20px; height: 20px; flex: none; accent-color: #0879df; }
    .place-choice img { width: 130px; height: 125px; flex: none; border-radius: 10px; object-fit: cover; }
    .activity-copy { flex: 1; align-self: center; padding: 10px 4px; }
    .activity-copy h3 { margin: 0 28px 7px 0; font-size: 16px; }
    .activity-meta { margin: 0 0 8px; color: #7b8794; font-size: 12px; }
    .activity-price { margin: 0; color: #0879df; font-size: 13px; font-weight: 700; }
    .activity-price { color: #0879df; font-size: 12px; font-weight: 700; }
    .place-activity-toggle { display: flex; width: 100%; align-items: center; justify-content: space-between; padding: 12px 16px; border: 0; border-top: 1px solid #edf1f4; color: #0879df; background: #f7fbff; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
    .place-activity-toggle span { font-size: 18px; }
    .place-activity-options { padding: 13px 16px 16px; border-top: 1px solid #edf1f4; }
    .place-activity-options[hidden] { display: none; }
    .place-activity-intro { margin: 0 0 9px; color: #718096; font-size: 12px; }
    .place-activity-option { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-top: 1px solid #edf1f4; cursor: pointer; }
    .place-activity-option[hidden] { display:none; }
    .place-activity-option input { width: 18px; height: 18px; flex: none; margin-top: 2px; accent-color: #0879df; }
    .place-activity-option span { display: flex; flex: 1; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .place-activity-option strong { color: #17324d; font-size: 13px; }
    .place-activity-option small { color: #0879df; font-size: 11px; font-weight: 700; text-align: right; }
    .activity-count-row { display: flex; justify-content: space-between; gap: 10px; margin: 17px 0 18px; color: #213e59; font-size: 13px; font-weight: 700; }
    .activity-count-row span:last-child { color: #8190a0; font-weight: 400; }
    .activity-estimate-summary { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:12px; padding:15px 17px; border:1px solid #dcebf8; border-radius:12px; background:#f5faff; }
    .activity-estimate-summary span { display:block; color:#718096; font-size:12px; }
    .activity-estimate-summary strong { display:block; margin-top:4px; color:#0879df; font-size:17px; }
    .activity-estimate-summary small { display:block; margin-top:4px; color:#8190a0; font-size:10px; }
    .activity-submit-actions { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .activity-error, .activity-empty { display: none; padding: 12px 15px; border-radius: 10px; color: #9f2637; background: #fff0f1; font-size: 13px; }
    .activity-empty { color: #718096; background: white; text-align: center; }
    .review-button { display: flex; width: 100%; min-height: 56px; align-items: center; justify-content: center; gap: 10px; border: 0; border-radius: 11px; color: white; background: #0879df; font: inherit; font-size: 15px; font-weight: 700; cursor: pointer; }
    .review-button:hover { background: #0565bd; }
    .budget-button { display:flex; width:100%; min-height:56px; align-items:center; justify-content:center; gap:9px; border:1px solid #0879df; border-radius:11px; color:#0879df; background:white; font:inherit; font-size:14px; font-weight:700; cursor:pointer; }
    .budget-button:hover { background:#f1f8ff; }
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
        .activity-type-filter { gap:6px; margin-bottom:9px; font-size:8px; }
        .activity-type-filter select { min-height:30px; padding:0 8px; border-radius:7px; font-size:8px; }
        .map-link { font-size: 9px; white-space: nowrap; }
        .activity-section-heading { margin-bottom: 9px; }
        .activity-section-heading h2 { font-size: 16px; }
        .activity-section-heading span { font-size: 9px; }
        .activity-grid { grid-template-columns: 1fr; gap: 8px; }
        .activity-card { border-radius: 11px; }
        .place-choice { min-height: 81px; gap: 8px; padding: 7px; }
        .place-choice input { width: 16px; height: 16px; }
        .place-choice img { width: 58px; height: 62px; border-radius: 7px; }
        .activity-copy { padding: 7px 4px; }
        .activity-copy h3 { margin: 0 22px 4px 0; font-size: 10px; }
        .activity-meta { margin-bottom: 4px; font-size: 8px; }
        .activity-price { font-size: 8px; }
        .place-activity-toggle { padding: 8px 10px; font-size: 9px; }
        .place-activity-options { padding: 8px 10px; }
        .place-activity-intro { margin-bottom: 5px; font-size: 8px; }
        .place-activity-option { gap: 7px; padding: 7px 0; }
        .place-activity-option input { width: 14px; height: 14px; }
        .place-activity-option span { flex-direction: column; gap: 3px; }
        .place-activity-option strong, .place-activity-option small { font-size: 8px; text-align: left; }
        .activity-count-row { margin: 12px 0; font-size: 9px; }
        .activity-estimate-summary { gap:7px; margin-bottom:8px; padding:9px; border-radius:8px; }
        .activity-estimate-summary span { font-size:8px; }
        .activity-estimate-summary strong { margin-top:3px; font-size:11px; }
        .activity-estimate-summary small { font-size:7px; }
        .activity-submit-actions { grid-template-columns:1fr; gap:7px; }
        .review-button, .budget-button { min-height:39px; border-radius:8px; font-size:9px; }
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
        <input type="hidden" name="place_activity_schedule" id="place-activity-schedule" value="{{ json_encode($placeActivitySchedule) }}">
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

        <label class="activity-type-filter" for="activity-type-filter">Filter activity ideas
            <select id="activity-type-filter">
                <option value="all">All types</option>
                <option value="relaxing">Relaxing</option>
                <option value="adventure">Adventure</option>
                <option value="food-trip">Food trip</option>
                <option value="culture">Culture</option>
                <option value="nature">Nature</option>
            </select>
        </label>

        <div class="activity-section-heading">
            <h2>Places near your destination</h2>
                <span id="selected-count">{{ count($selectedActivities) }} places selected</span>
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
                    $placeVisitEstimate = $place->estimatedVisitExpense();
                @endphp
                <article class="activity-card {{ $isSelected ? 'is-open' : '' }}" data-category="{{ Str::slug($place->category) }}" data-search="{{ $placeSearch }}" data-visit-estimate-min="{{ $placeVisitEstimate['min'] }}" data-visit-estimate-max="{{ $placeVisitEstimate['max'] }}">
                    <label class="place-choice">
                        <input class="place-choice-input" type="checkbox" name="activities[]" value="{{ $place->slug }}" @checked($isSelected)>
                        @if ($place->image_url)
                            <img src="{{ $place->image_url }}" alt="{{ $place->name }} in {{ $placeLocation }}" loading="lazy">
                        @endif
                        <div class="activity-copy"><h3>{{ $place->name }}</h3><p class="activity-meta">{{ $place->category }}{{ $placeLocation !== '' ? ' / '.$placeLocation : '' }}</p><p class="activity-price">Select this place, then choose activities below</p></div>
                    </label>
                    <button class="place-activity-toggle" type="button" aria-expanded="{{ $isSelected ? 'true' : 'false' }}"><span>Choose activities at {{ $place->name }}</span><span aria-hidden="true">{{ $isSelected ? '−' : '+' }}</span></button>
                    <div class="place-activity-options" @unless ($isSelected) hidden @endunless>
                        <p class="place-activity-intro">Choose one or more. Estimated cost is per person and may vary.</p>
                        @foreach ($place->suggestedActivities() as $activityOption)
                            <label class="place-activity-option">
                                <input class="place-activity-choice" type="checkbox" data-activity-key="{{ $activityOption['key'] }}" data-estimate-min="{{ $activityOption['estimate_min'] }}" data-estimate-max="{{ $activityOption['estimate_max'] }}" @checked(in_array($activityOption['key'], $selectedPlaceActivitySchedule[$place->slug] ?? [], true))>
                                <span data-activity-type="{{ Str::slug($activityOption['type']) }}"><strong>{{ $activityOption['name'] }}</strong><small>{{ $activityOption['type'] }} · Estimate: {{ $activityOption['estimate'] }}</small></span>
                            </label>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
        <p class="activity-empty" id="activity-empty">No places match this filter.</p>
        @if ($errors->any())
            <p class="activity-error" style="display:block">{{ $errors->first() }}</p>
        @endif

        <div class="activity-count-row"><span id="count-label">{{ count($selectedActivities) }} places added</span><span id="selected-date-label">{{ \Carbon\Carbon::parse($selectedDate)->format('l, d F') }}</span></div>
        <div class="activity-estimate-summary" aria-live="polite">
            <div><span>Estimated for selected activities today · per person</span><strong id="daily-estimate">PHP 0–0</strong><small id="group-estimate">Group estimate for {{ $trip['travelers'] }} travelers: PHP 0–0</small></div>
            <span id="estimate-hint">Choose a place or activity to see its estimate.</span>
        </div>
        <div class="activity-submit-actions">
            <button class="review-button" type="submit" name="next" value="review"><span aria-hidden="true">➜</span> Review itinerary</button>
            <button class="budget-button" type="submit" name="next" value="budget"><span aria-hidden="true">▣</span> Save and view Budget &amp; Expenses</button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const activityCards = [...document.querySelectorAll('.activity-card')];
    const filterButtons = [...document.querySelectorAll('.activity-filter')];
    const dateButtons = [...document.querySelectorAll('.day-button')];
    const activitySearchInput = document.getElementById('activity-search-input');
    const activityTypeFilter = document.getElementById('activity-type-filter');
    const activitySearch = document.getElementById('activities-search');
    const activityDateInput = document.getElementById('activity-date');
    const activityScheduleInput = document.getElementById('activity-schedule');
    const placeActivityScheduleInput = document.getElementById('place-activity-schedule');
    const selectedCount = document.getElementById('selected-count');
    const countLabel = document.getElementById('count-label');
    const selectedDateLabel = document.getElementById('selected-date-label');
    const dailyEstimateLabel = document.getElementById('daily-estimate');
    const groupEstimateLabel = document.getElementById('group-estimate');
    const estimateHint = document.getElementById('estimate-hint');
    const emptyActivityMessage = document.getElementById('activity-empty');
    let activeFilter = 'all';
    let activeDate = activityDateInput.value;
    let activitySchedule = JSON.parse(activityScheduleInput.value || '{}');
    let placeActivitySchedule = JSON.parse(placeActivityScheduleInput.value || '{}');

    function updateActivityCount() {
        const selectedCountForDay = document.querySelectorAll('.place-choice-input:checked').length;
        const selectedActivitiesForDay = document.querySelectorAll('.place-activity-choice:checked').length;
        selectedCount.textContent = `${selectedCountForDay} places selected`;
        countLabel.textContent = `${selectedCountForDay} places · ${selectedActivitiesForDay} activities chosen`;
    }

    function updateActivityEstimate() {
        let estimatedMin = 0;
        let estimatedMax = 0;
        let selectedPlaces = 0;

        activityCards.forEach((card) => {
            if (!card.querySelector('.place-choice-input').checked) {
                return;
            }

            selectedPlaces++;
            const selectedActivities = [...card.querySelectorAll('.place-activity-choice:checked')];

            if (selectedActivities.length === 0) {
                estimatedMin += Number(card.dataset.visitEstimateMin);
                estimatedMax += Number(card.dataset.visitEstimateMax);
                return;
            }

            selectedActivities.forEach((activityInput) => {
                estimatedMin += Number(activityInput.dataset.estimateMin);
                estimatedMax += Number(activityInput.dataset.estimateMax);
            });
        });

        const travelers = {{ (int) $trip['travelers'] }};
        dailyEstimateLabel.textContent = `PHP ${estimatedMin.toLocaleString('en-PH')}–${estimatedMax.toLocaleString('en-PH')}`;
        groupEstimateLabel.textContent = `Group estimate for ${travelers} travelers: PHP ${(estimatedMin * travelers).toLocaleString('en-PH')}–${(estimatedMax * travelers).toLocaleString('en-PH')}`;
        estimateHint.textContent = selectedPlaces ? `${selectedPlaces} selected place${selectedPlaces === 1 ? '' : 's'} · rough estimates only` : 'Choose a place or activity to see its estimate.';
    }

    function setPlaceActivitiesOpen(card, isOpen) {
        const options = card.querySelector('.place-activity-options');
        const toggle = card.querySelector('.place-activity-toggle');

        options.hidden = !isOpen;
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.lastElementChild.textContent = isOpen ? '−' : '+';
        card.classList.toggle('is-open', isOpen);
    }

    function saveActiveDateSelections() {
        const selectedPlaceSlugs = [];
        const selectedActivityKeysByPlace = {};

        activityCards.forEach((card) => {
            const placeInput = card.querySelector('.place-choice-input');

            if (!placeInput.checked) {
                return;
            }

            selectedPlaceSlugs.push(placeInput.value);
            selectedActivityKeysByPlace[placeInput.value] = [...card.querySelectorAll('.place-activity-choice:checked')]
                .map((activityInput) => activityInput.dataset.activityKey);
        });

        activitySchedule[activeDate] = selectedPlaceSlugs;
        placeActivitySchedule[activeDate] = selectedActivityKeysByPlace;
        activityScheduleInput.value = JSON.stringify(activitySchedule);
        placeActivityScheduleInput.value = JSON.stringify(placeActivitySchedule);
        updateActivityCount();
        updateActivityEstimate();
    }

    function showDateSelections(date) {
        activeDate = date;
        activityDateInput.value = date;
        const selected = new Set(activitySchedule[date] || []);
        const selectedActivities = placeActivitySchedule[date] || {};

        activityCards.forEach((card) => {
            const placeInput = card.querySelector('.place-choice-input');
            const isPlaceSelected = selected.has(placeInput.value);

            placeInput.checked = isPlaceSelected;
            card.querySelectorAll('.place-activity-choice').forEach((activityInput) => {
                activityInput.checked = (selectedActivities[placeInput.value] || []).includes(activityInput.dataset.activityKey);
            });
            setPlaceActivitiesOpen(card, isPlaceSelected);
        });

        const selectedDate = new Date(`${date}T00:00:00`);
        selectedDateLabel.textContent = new Intl.DateTimeFormat('en', { weekday: 'long', day: '2-digit', month: 'long' }).format(selectedDate);
        updateActivityCount();
        updateActivityEstimate();
    }

    function filterActivities() {
        const query = activitySearchInput.value.trim().toLowerCase();
        const activityType = activityTypeFilter.value;
        let visible = 0;

        activityCards.forEach((card) => {
            const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
            const matchesSearch = !query || card.dataset.search.includes(query) || card.innerText.toLowerCase().includes(query);

            card.querySelectorAll('.place-activity-option').forEach((option) => {
                option.hidden = activityType !== 'all' && option.querySelector('[data-activity-type]').dataset.activityType !== activityType;
            });

            card.hidden = !matchesCategory || !matchesSearch;
            visible += card.hidden ? 0 : 1;
        });

        emptyActivityMessage.style.display = visible ? 'none' : 'block';
    }

    activityCards.forEach((card) => {
        const placeInput = card.querySelector('.place-choice-input');
        const toggle = card.querySelector('.place-activity-toggle');

        placeInput.addEventListener('change', () => {
            setPlaceActivitiesOpen(card, placeInput.checked);
            saveActiveDateSelections();
        });

        toggle.addEventListener('click', () => {
            if (!placeInput.checked) {
                placeInput.checked = true;
            }

            setPlaceActivitiesOpen(card, toggle.getAttribute('aria-expanded') !== 'true');
            saveActiveDateSelections();
        });

        card.querySelectorAll('.place-activity-choice').forEach((activityInput) => activityInput.addEventListener('change', () => {
            if (activityInput.checked && !placeInput.checked) {
                placeInput.checked = true;
                setPlaceActivitiesOpen(card, true);
            }

            saveActiveDateSelections();
        }));
    });
    filterButtons.forEach((button) => button.addEventListener('click', () => {
        activeFilter = button.dataset.filter;
        filterButtons.forEach((filterButton) => filterButton.classList.toggle('is-active', filterButton === button));
        filterActivities();
    }));
    activitySearchInput.addEventListener('input', filterActivities);
    activityTypeFilter.addEventListener('change', filterActivities);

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
    updateActivityEstimate();
</script>
@endpush
