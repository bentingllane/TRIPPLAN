@extends('layouts.app')

@section('title', 'Create trip - Details')

@push('styles')
<style>
    .trip-create { max-width: 1080px; margin: 0 auto; }
    .wizard-heading { display: flex; align-items: center; gap: 17px; margin-bottom: 28px; }
    .wizard-back { display: grid; width: 44px; height: 44px; place-items: center; border: 1px solid #e1e9ef; border-radius: 50%; color: #23445e; background: white; font-size: 25px; text-decoration: none; }
    .wizard-heading h1 { margin: 0; font-size: 29px; }
    .stepper { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 36px; }
    .step { padding-bottom: 11px; border-bottom: 4px solid #dfe7ee; color: #8090a0; font-size: 13px; }
    .step.is-active { border-color: #0879df; color: #0879df; font-weight: 700; }
    .step span { margin-right: 6px; }
    .form-intro { margin-bottom: 25px; }
    .form-intro h2 { margin: 0 0 8px; font-size: 36px; }
    .form-intro p { margin: 0; color: #7b8794; font-size: 15px; }
    .trip-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 22px; }
    .field { min-width: 0; }
    .field--wide { grid-column: 1 / -1; }
    .field label, .style-heading { display: block; margin-bottom: 9px; color: #17324d; font-size: 14px; font-weight: 700; }
    .field input, .field select { width: 100%; min-height: 54px; padding: 0 16px; border: 1px solid #dfe7ee; border-radius: 12px; outline: 0; color: #17324d; background: white; font: inherit; font-size: 15px; }
    .field input:focus, .field select:focus { border-color: #1685dc; box-shadow: 0 0 0 3px rgba(22,133,220,.12); }
    .date-input { display: flex; align-items: center; gap: 11px; padding: 0 15px; border: 1px solid #dfe7ee; border-radius: 12px; background: white; }
    .date-input span { color: #7890a4; font-size: 19px; }
    .date-input input { min-width: 0; padding: 0; border: 0; box-shadow: none !important; }
    .traveler-control { display: flex; align-items: center; gap: 14px; min-height: 54px; padding: 0 15px; border: 1px solid #dfe7ee; border-radius: 12px; background: white; }
    .traveler-control > span { flex: 1; color: #536a80; font-size: 14px; }
    .traveler-control button { display: grid; width: 32px; height: 32px; place-items: center; border: 1px solid #d2dce5; border-radius: 50%; color: #557087; background: white; font-size: 19px; cursor: pointer; }
    .traveler-control button:hover { border-color: #0879df; color: #0879df; }
    .traveler-control input { width: 24px; min-height: auto; padding: 0; border: 0; text-align: center; }
    .budget-input { position: relative; }
    .budget-input span { position: absolute; top: 50%; left: 16px; color: #71869a; transform: translateY(-50%); }
    .budget-input input { padding-left: 43px; }
    .field-hint { margin: 8px 0 0; color: #8a99a8; font-size: 12px; }
    .style-options { display: flex; flex-wrap: wrap; gap: 10px; }
    .style-option input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .style-option span { display: inline-flex; min-height: 42px; align-items: center; padding: 0 18px; border: 1px solid #dfe7ee; border-radius: 999px; color: #61758a; background: white; font-size: 13px; cursor: pointer; }
    .style-option input:checked + span { border-color: #0879df; color: white; background: #0879df; }
    .continue-button { display: flex; width: 100%; min-height: 56px; grid-column: 1 / -1; align-items: center; justify-content: center; gap: 11px; margin-top: 4px; border: 0; border-radius: 11px; color: white; background: #0879df; font: inherit; font-size: 15px; font-weight: 700; cursor: pointer; }
    .continue-button:hover { background: #0565bd; }
    .validation-errors { grid-column: 1 / -1; margin: 0; padding: 14px 18px 14px 34px; border-radius: 11px; color: #9f2637; background: #fff0f1; font-size: 13px; }
    @media (max-width: 900px) {
        .trip-create { padding: 0 1px; }
        .wizard-heading { gap: 11px; margin-bottom: 20px; }
        .wizard-back { width: 33px; height: 33px; font-size: 20px; }
        .wizard-heading h1 { font-size: 16px; }
        .stepper { gap: 8px; margin-bottom: 24px; }
        .step { padding-bottom: 8px; font-size: 9px; }
        .step span { margin-right: 3px; }
        .form-intro { margin-bottom: 17px; }
        .form-intro h2 { margin-bottom: 5px; font-size: 21px; }
        .form-intro p { font-size: 11px; }
        .trip-form { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px 10px; }
        .field label, .style-heading { margin-bottom: 6px; font-size: 10px; }
        .field input, .field select { min-height: 43px; padding: 0 10px; border-radius: 9px; font-size: 11px; }
        .date-input { gap: 7px; padding: 0 9px; border-radius: 9px; }
        .date-input span { font-size: 15px; }
        .date-input input { padding: 0; }
        .traveler-control { gap: 7px; min-height: 43px; padding: 0 8px; border-radius: 9px; }
        .traveler-control > span { font-size: 10px; }
        .traveler-control button { width: 26px; height: 26px; font-size: 15px; }
        .traveler-control input { width: 18px; padding: 0; }
        .budget-input span { left: 10px; font-size: 11px; }
        .budget-input input { padding-left: 32px; }
        .field-hint { margin-top: 5px; font-size: 9px; }
        .style-options { gap: 6px; }
        .style-option span { min-height: 34px; padding: 0 12px; font-size: 10px; }
        .continue-button { min-height: 43px; margin-top: 1px; border-radius: 8px; font-size: 11px; }
        .validation-errors { padding: 11px 13px 11px 28px; font-size: 11px; }
    }
</style>
@endpush

@section('content')
<div class="trip-create">
    <div class="wizard-heading">
        <a class="wizard-back" href="{{ route('destinations.show', $destination) }}" aria-label="Back to destination guide">‹</a>
        <h1>Create your trip</h1>
    </div>

    <div class="stepper" aria-label="Trip creation progress">
        <div class="step is-active"><span>1</span>Trip details</div>
        <div class="step"><span>2</span>Activities</div>
        <div class="step"><span>3</span>Review</div>
    </div>

    <div class="form-intro">
        <h2>Make room for adventure.</h2>
        <p>A few details. A whole trip to look forward to.</p>
    </div>

    <form class="trip-form" method="POST" action="{{ route('trips.store') }}">
        @csrf
        @if ($errors->any())
            <ul class="validation-errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="field field--wide">
            <label for="trip-name">Trip name</label>
            <input id="trip-name" name="name" type="text" value="{{ old('name', $destinationName.' escape') }}" maxlength="120" required>
        </div>

        <div class="field field--wide">
            <label for="destination">Destination</label>
            <select id="destination" name="destination" required>
                @foreach ($destinations as $destinationOption)
                    <option value="{{ $destinationOption['slug'] }}" @selected(old('destination', $destination) === $destinationOption['slug'])>{{ $destinationOption['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="start-date">Start date</label>
            <div class="date-input"><span aria-hidden="true">▦</span><input id="start-date" name="start_date" type="date" value="{{ old('start_date', $startDate) }}" min="{{ now()->toDateString() }}" required></div>
        </div>
        <div class="field">
            <label for="end-date">End date</label>
            <div class="date-input"><span aria-hidden="true">▦</span><input id="end-date" name="end_date" type="date" value="{{ old('end_date', $endDate) }}" min="{{ old('start_date', $startDate) }}" required></div>
        </div>

        <div class="field">
            <label for="travelers">Group size</label>
            <div class="traveler-control">
                <span>♙ &nbsp; Travelers</span>
                <button id="decrease-travelers" type="button" aria-label="Remove one traveler">−</button>
                <input id="travelers" name="travelers" type="number" value="{{ old('travelers', $defaultTravelers) }}" min="1" max="20" readonly aria-label="Number of travelers">
                <button id="increase-travelers" type="button" aria-label="Add one traveler">＋</button>
            </div>
        </div>
        <div class="field">
            <label for="group-budget">Group budget · PHP</label>
            <div class="budget-input"><span>₱</span><input id="group-budget" name="group_budget" type="number" value="{{ old('group_budget', 48000) }}" min="0" max="100000000" step="100" required></div>
            <p class="field-hint" id="budget-hint">That's ₱12,000 per person for 5 days.</p>
        </div>

        <fieldset class="field field--wide" style="padding:0;border:0;margin:0">
            <legend class="style-heading">What's your travel style?</legend>
            <div class="style-options">
                <label class="style-option"><input type="radio" name="travel_style" value="relaxed" @checked(old('travel_style', $defaultTravelStyle) === 'relaxed')><span>Relaxed</span></label>
                <label class="style-option"><input type="radio" name="travel_style" value="adventure" @checked(old('travel_style', $defaultTravelStyle) === 'adventure')><span>Adventure</span></label>
                <label class="style-option"><input type="radio" name="travel_style" value="culture" @checked(old('travel_style', $defaultTravelStyle) === 'culture')><span>Culture</span></label>
            </div>
        </fieldset>

        <button class="continue-button" type="submit"><span aria-hidden="true">➜</span> Continue to activities</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const travelerInput = document.getElementById('travelers');
    const groupBudgetInput = document.getElementById('group-budget');
    const budgetHint = document.getElementById('budget-hint');
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');

    function updateBudgetHint() {
        const travelers = Number(travelerInput.value) || 1;
        const perPersonBudget = Math.round((Number(groupBudgetInput.value) || 0) / travelers);
        const startDate = new Date(`${startDateInput.value}T00:00:00`);
        const endDate = new Date(`${endDateInput.value}T00:00:00`);
        const dayCount = Math.max(1, Math.round((endDate - startDate) / 86400000) + 1);
        budgetHint.textContent = `That's ₱${perPersonBudget.toLocaleString('en-PH')} per person for ${dayCount} days.`;
    }

    document.getElementById('decrease-travelers').addEventListener('click', () => {
        travelerInput.value = Math.max(1, Number(travelerInput.value) - 1);
        updateBudgetHint();
    });

    document.getElementById('increase-travelers').addEventListener('click', () => {
        travelerInput.value = Math.min(20, Number(travelerInput.value) + 1);
        updateBudgetHint();
    });

    groupBudgetInput.addEventListener('input', updateBudgetHint);
    endDateInput.addEventListener('change', updateBudgetHint);
    startDateInput.addEventListener('change', () => {
        endDateInput.min = startDateInput.value;
        if (endDateInput.value <= startDateInput.value) {
            const nextDay = new Date(`${startDateInput.value}T00:00:00`);
            nextDay.setDate(nextDay.getDate() + 1);
            endDateInput.value = nextDay.toISOString().slice(0, 10);
        }
        updateBudgetHint();
    });

    updateBudgetHint();
</script>
@endpush
