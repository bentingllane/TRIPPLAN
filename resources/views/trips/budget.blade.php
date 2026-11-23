@extends('layouts.app')

@section('title', 'Budget & expenses')

@push('styles')
<style>
    .budget-page { max-width:1100px; margin:0 auto; }
    .budget-header { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:22px; }
    .budget-title { display:flex; align-items:center; gap:14px; }
    .budget-back { color:#23445e; font-size:27px; text-decoration:none; }
    .budget-title h1 { margin:0; font-size:27px; }
    .budget-title p { margin:4px 0 0; color:#8190a0; font-size:13px; }
    .filter-toggle { width:44px; height:44px; border:1px solid #dfe7ee; border-radius:50%; color:#25445e; background:white; font-size:20px; cursor:pointer; }
    .budget-overview { margin-bottom:20px; padding:27px 30px; border-radius:19px; color:white; background:#0879df; box-shadow:0 9px 25px rgba(8,121,223,.18); }
    .overview-label { margin:0 0 12px; color:rgba(255,255,255,.82); font-size:14px; }
    .total-line { display:flex; align-items:baseline; gap:12px; margin-bottom:18px; }
    .total-line strong { font-size:clamp(36px,5vw,52px); letter-spacing:-.03em; }
    .total-line span { color:rgba(255,255,255,.8); font-size:14px; }
    .budget-track { height:10px; overflow:hidden; border-radius:99px; background:rgba(255,255,255,.25); }
    .budget-progress { height:100%; border-radius:99px; background:white; transition:width .2s ease; }
    .budget-remaining { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:12px; color:rgba(255,255,255,.85); font-size:13px; }
    .budget-remaining strong { color:white; }
    .category-totals { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-bottom:28px; }
    .category-total { min-height:96px; padding:15px; border:1px solid #e9eef3; border-radius:14px; background:white; }
    .category-icon { display:block; margin-bottom:9px; color:#0879df; font-size:19px; }
    .category-label { display:block; margin-bottom:5px; color:#8190a0; font-size:12px; }
    .category-total strong { font-size:15px; }
    .planned-estimates { margin-bottom:24px; padding:20px; border:1px solid #dcebf8; border-radius:16px; background:#f5faff; }
    .planned-estimates-header { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; margin-bottom:15px; }
    .planned-estimates-header h2 { margin:0 0 5px; font-size:19px; }
    .planned-estimates-header p { margin:0; color:#8190a0; font-size:12px; }
    .planned-total { color:#0879df; font-size:20px; font-weight:800; text-align:right; white-space:nowrap; }
    .planned-total small { display:block; margin-top:4px; color:#718096; font-size:11px; font-weight:500; }
    .planned-forecast { display:flex; justify-content:space-between; gap:14px; margin-bottom:13px; padding:11px 13px; border-radius:9px; color:#526579; background:#e8f3ff; font-size:12px; }
    .planned-forecast strong { color:#17324d; }
    .planned-activity-filter { min-height:38px; margin-bottom:10px; padding:0 11px; border:1px solid #dfe7ee; border-radius:8px; background:white; color:#526579; font:inherit; font-size:12px; }
    .planned-activity-list { display:grid; gap:6px; }
    .planned-activity-row { display:flex; justify-content:space-between; gap:14px; padding:11px 12px; border:1px solid #e8eef3; border-radius:10px; background:white; }
    .planned-activity-row[hidden] { display:none; }
    .planned-activity-row strong { display:block; margin-bottom:4px; font-size:13px; }
    .planned-activity-meta { color:#8190a0; font-size:11px; }
    .planned-activity-cost { align-self:center; color:#0879df; font-size:12px; font-weight:700; white-space:nowrap; }
    .planned-activity-empty { padding:12px; border:1px dashed #d6e1ea; border-radius:9px; color:#718096; background:white; font-size:12px; }
    .planned-estimate-note { margin:10px 0 0; color:#8190a0; font-size:10px; line-height:1.5; }
    .section-heading { display:flex; align-items:center; justify-content:space-between; gap:15px; margin-bottom:12px; }
    .section-heading h2 { margin:0; font-size:22px; }
    .section-heading button { border:0; color:#0879df; background:none; font:inherit; font-size:13px; font-weight:700; cursor:pointer; }
    .filter-panel { display:none; margin-bottom:13px; }
    .filter-panel.is-open { display:block; }
    .filter-panel select { min-height:40px; padding:0 12px; border:1px solid #dfe7ee; border-radius:9px; background:white; color:#526579; font:inherit; font-size:13px; }
    .expense-list { display:grid; gap:5px; margin-bottom:15px; }
    .expense-row { display:grid; grid-template-columns:50px minmax(0,1fr) 140px; align-items:center; gap:13px; min-height:74px; padding:8px 10px; border-radius:13px; }
    .expense-row:hover { background:#fff; }
    .expense-row[hidden] { display:none; }
    .expense-icon { display:grid; width:42px; height:42px; place-items:center; border-radius:12px; color:#0879df; background:#e8f3ff; font-size:18px; }
    .expense-name { margin-bottom:5px; font-size:14px; font-weight:700; }
    .expense-meta { color:#8190a0; font-size:11px; }
    .expense-amount { justify-self:end; font-size:13px; font-weight:700; }
    .empty-expenses { padding:25px; border:1px dashed #d6e1ea; border-radius:13px; color:#718096; background:white; text-align:center; font-size:13px; }
    .split-card { display:flex; align-items:center; gap:13px; margin:17px 0 18px; padding:16px; border:1px solid #d6eee4; border-radius:13px; color:#147454; background:#e8f7f0; }
    .split-icon { font-size:20px; }
    .split-card strong { display:block; margin-bottom:4px; font-size:14px; }
    .split-card span { color:#408c72; font-size:12px; }
    .add-expense-button { display:flex; width:100%; min-height:53px; align-items:center; justify-content:center; gap:9px; border:0; border-radius:11px; color:white; background:#0879df; font:inherit; font-size:14px; font-weight:700; cursor:pointer; }
    .add-expense-button:hover { background:#0565bd; }
    .add-expense-form { display:none; margin-top:14px; padding:22px; border:1px solid #e4ebf1; border-radius:14px; background:white; }
    .add-expense-form.is-open { display:block; }
    .add-expense-form h2 { margin:0 0 16px; font-size:20px; }
    .expense-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .expense-field label { display:block; margin-bottom:7px; font-size:12px; font-weight:700; }
    .expense-field input, .expense-field select, .expense-field textarea { width:100%; min-height:43px; padding:10px 12px; border:1px solid #dfe7ee; border-radius:9px; color:#17324d; background:white; font:inherit; font-size:13px; }
    .expense-field textarea { min-height:75px; resize:vertical; }
    .expense-field--wide { grid-column:1/-1; }
    .form-errors { margin:0 0 13px; padding:11px 15px 11px 29px; border-radius:9px; color:#9f2637; background:#fff0f1; font-size:12px; }
    .expense-form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:15px; }
    .expense-form-actions button { min-height:40px; padding:0 15px; border:0; border-radius:8px; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
    .cancel-expense { color:#61758a; background:#edf2f6; }
    .save-expense { color:white; background:#0879df; }
    .expense-toast { margin:0 0 14px; padding:11px 14px; border:1px solid #bce8d0; border-radius:9px; color:#176b46; background:#e9f8f0; font-size:12px; }
    @media(max-width:900px) {
        .budget-page { padding:0 1px; }
        .budget-header { margin-bottom:13px; }
        .budget-title { gap:8px; }
        .budget-back { font-size:21px; }
        .budget-title h1 { font-size:16px; }
        .budget-title p { margin-top:2px; font-size:8px; }
        .filter-toggle { width:34px; height:34px; font-size:16px; }
        .budget-overview { margin-bottom:13px; padding:15px; border-radius:12px; }
        .overview-label { margin-bottom:7px; font-size:9px; }
        .total-line { gap:7px; margin-bottom:10px; }
        .total-line strong { font-size:26px; }
        .total-line span { font-size:8px; }
        .budget-track { height:5px; }
        .budget-remaining { margin-top:7px; font-size:8px; }
        .category-totals { grid-template-columns:repeat(3,minmax(0,1fr)); gap:7px; margin-bottom:17px; }
        .category-total { min-height:58px; padding:8px; border-radius:9px; }
        .category-icon { margin-bottom:4px; font-size:14px; }
        .category-label { margin-bottom:3px; font-size:7px; }
        .category-total strong { font-size:9px; }
        .planned-estimates { margin-bottom:16px; padding:11px; border-radius:11px; }
        .planned-estimates-header { gap:8px; margin-bottom:9px; }
        .planned-estimates-header h2 { font-size:12px; }
        .planned-estimates-header p { font-size:8px; }
        .planned-total { font-size:12px; }
        .planned-total small { font-size:7px; }
        .planned-forecast { gap:7px; margin-bottom:8px; padding:8px; font-size:8px; }
        .planned-activity-filter { min-height:30px; margin-bottom:7px; font-size:8px; }
        .planned-activity-list { gap:4px; }
        .planned-activity-row { gap:7px; padding:8px; border-radius:8px; }
        .planned-activity-row strong { margin-bottom:3px; font-size:8px; }
        .planned-activity-meta { font-size:7px; }
        .planned-activity-cost { font-size:8px; }
        .planned-activity-empty { padding:9px; font-size:8px; }
        .planned-estimate-note { font-size:7px; }
        .section-heading { margin-bottom:8px; }
        .section-heading h2 { font-size:14px; }
        .section-heading button { font-size:9px; }
        .filter-panel { margin-bottom:8px; }
        .filter-panel select { min-height:31px; font-size:9px; }
        .expense-list { gap:2px; margin-bottom:9px; }
        .expense-row { grid-template-columns:31px minmax(0,1fr) 65px; gap:7px; min-height:45px; padding:4px 3px; border-radius:9px; }
        .expense-icon { width:27px; height:27px; border-radius:8px; font-size:12px; }
        .expense-name { margin-bottom:3px; font-size:9px; }
        .expense-meta { font-size:7px; }
        .expense-amount { font-size:8px; }
        .empty-expenses { padding:16px; font-size:9px; }
        .split-card { gap:7px; margin:10px 0; padding:10px; border-radius:9px; }
        .split-icon { font-size:15px; }
        .split-card strong { margin-bottom:3px; font-size:9px; }
        .split-card span { font-size:7px; }
        .add-expense-button { min-height:36px; border-radius:8px; font-size:9px; }
        .add-expense-form { margin-top:9px; padding:12px; border-radius:10px; }
        .add-expense-form h2 { margin-bottom:10px; font-size:14px; }
        .expense-form-grid { gap:9px; }
        .expense-field label { margin-bottom:5px; font-size:8px; }
        .expense-field input, .expense-field select, .expense-field textarea { min-height:34px; padding:7px 8px; border-radius:7px; font-size:9px; }
        .expense-field textarea { min-height:54px; }
        .form-errors, .expense-toast { padding:8px; font-size:9px; }
        .expense-form-actions { gap:7px; margin-top:10px; }
        .expense-form-actions button { min-height:32px; padding:0 10px; font-size:9px; }
    }
</style>
@endpush

@section('content')
<section class="budget-page">
    <header class="budget-header">
        <div class="budget-title"><a class="budget-back" href="{{ route('trips.show', $trip) }}" aria-label="Back to itinerary">Back</a><div><h1>Budget &amp; expenses</h1><p>{{ $trip->name }} &middot; Group budget</p></div></div>
        <button class="filter-toggle" id="filter-toggle" type="button" aria-label="Filter expenses">Filter</button>
    </header>

    @if (session('expense_status'))<p class="expense-toast" role="status">{{ session('expense_status') }}</p>@endif
    @if ($errors->any())
        <ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    <section class="budget-overview" aria-label="Budget summary">
        <p class="overview-label">Actual total spent &middot; PHP</p>
        <div class="total-line"><strong>PHP {{ number_format($totalSpent) }}</strong><span>of PHP {{ number_format($trip->group_budget) }}</span></div>
        <div class="budget-track"><div class="budget-progress" style="width:{{ $percentUsed }}%"></div></div>
        <div class="budget-remaining"><strong>PHP {{ number_format($amountLeft) }} left</strong><span>{{ $percentUsed }}% of budget used</span></div>
    </section>

    <section class="planned-estimates" aria-label="Estimated cost for selected activities">
        <div class="planned-estimates-header">
            <div><h2>Planned activity estimates</h2><p>Based on the activities you selected</p></div>
            <div class="planned-total">PHP {{ number_format($estimatedGroupMin) }}–{{ number_format($estimatedGroupMax) }}<small>Group estimate · {{ $trip->travelers }} travelers</small></div>
        </div>
        <p class="planned-estimate-note" style="margin-top:0;margin-bottom:12px">Per person: PHP {{ number_format($estimatedPerPersonMin) }}–{{ number_format($estimatedPerPersonMax) }}. Estimated costs are separate from actual expenses recorded below.</p>
        <div class="planned-forecast"><span>Actual spent + planned estimates: <strong>PHP {{ number_format($forecastTotalMin) }}–{{ number_format($forecastTotalMax) }}</strong></span><span>Budget left after estimate: <strong>PHP {{ number_format($forecastBudgetLeft) }}</strong></span></div>
        @if ($plannedActivities->isNotEmpty())
            <label for="planned-activity-filter" class="sr-only">Filter planned activities by type</label>
            <select id="planned-activity-filter" class="planned-activity-filter">
                <option value="all">All activity types</option>
                @foreach ($plannedActivities->pluck('type')->unique()->sort()->values() as $activityType)
                    <option value="{{ Str::slug($activityType) }}">{{ $activityType }}</option>
                @endforeach
            </select>
            <div class="planned-activity-list" id="planned-activity-list">
                @foreach ($plannedActivities as $plannedActivity)
                    <article class="planned-activity-row" data-activity-type="{{ Str::slug($plannedActivity['type']) }}">
                        <div><strong>{{ $plannedActivity['activity'] }}</strong><span class="planned-activity-meta">{{ $plannedActivity['place'] }} · {{ \Carbon\Carbon::parse($plannedActivity['date'])->format('d M Y') }} · {{ $plannedActivity['type'] }}</span></div>
                        <span class="planned-activity-cost">PHP {{ number_format($plannedActivity['estimate_min']) }}–{{ number_format($plannedActivity['estimate_max']) }} / person</span>
                    </article>
                @endforeach
            </div>
            <p class="planned-activity-empty" id="planned-activity-empty" hidden>No planned activities match this filter.</p>
        @else
            <p class="planned-activity-empty">Wala pay napiling activity. Balik sa itinerary ug pilia ang activities sa matag place aron makita ang estimated cost.</p>
        @endif
    </section>

    <div class="category-totals">
        @foreach (['stay' => ['Stay', 'S'], 'activities' => ['Activities', 'A'], 'food' => ['Food', 'F']] as $category => [$label, $icon])
            <div class="category-total"><span class="category-icon" aria-hidden="true">{{ $icon }}</span><span class="category-label">{{ $label }}</span><strong>PHP {{ number_format($categoryTotals[$category]) }}</strong></div>
        @endforeach
    </div>

    <div class="section-heading"><h2>Recent expenses</h2><button type="button" id="see-all-expenses">See all</button></div>
    <div class="filter-panel" id="filter-panel">
        <select id="category-filter" aria-label="Filter by expense category">
            <option value="all">All categories</option>
            @foreach ($categories as $category => $label)<option value="{{ $category }}">{{ $label }}</option>@endforeach
        </select>
    </div>

    <div class="expense-list" id="expense-list">
        @forelse ($expenses as $expense)
            <article class="expense-row" data-category="{{ $expense->category }}">
                <span class="expense-icon" aria-hidden="true">{{ strtoupper(substr($categories[$expense->category], 0, 1)) }}</span>
                <div><div class="expense-name">{{ $expense->name }}</div><div class="expense-meta">{{ $categories[$expense->category] }} &middot; Paid by {{ $expense->user->name }} &middot; {{ $expense->expense_date->format('d M') }}</div></div>
                <span class="expense-amount">PHP {{ number_format($expense->amount) }}</span>
            </article>
        @empty
            <div class="empty-expenses">No expenses yet. Add your first trip expense to start tracking the budget.</div>
        @endforelse
    </div>

    <aside class="split-card"><span class="split-icon" aria-hidden="true">=</span><div><strong>Split equally &middot; PHP {{ number_format($perTraveler) }} per person</strong><span>{{ $trip->travelers }} travelers &middot; {{ $expenses->count() }} expenses recorded</span></div></aside>

    <button class="add-expense-button" id="add-expense-button" type="button"><span aria-hidden="true">+</span> Add expense</button>
    <form class="add-expense-form {{ $errors->any() ? 'is-open' : '' }}" id="add-expense-form" method="POST" action="{{ route('trips.expenses.store', $trip) }}">
        @csrf
        <h2>Add an expense</h2>
        <div class="expense-form-grid">
            <div class="expense-field"><label for="expense-name">Expense name</label><input id="expense-name" name="name" value="{{ old('name') }}" placeholder="Hotel reservation" required maxlength="120"></div>
            <div class="expense-field"><label for="expense-category">Category</label><select id="expense-category" name="category" required>@foreach ($categories as $category => $label)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $label }}</option>@endforeach</select></div>
            <div class="expense-field"><label for="expense-amount">Amount &middot; PHP</label><input id="expense-amount" name="amount" type="number" min="1" step="1" value="{{ old('amount') }}" placeholder="0" required></div>
            <div class="expense-field"><label for="expense-date">Date</label><input id="expense-date" name="expense_date" type="date" value="{{ old('expense_date', now()->toDateString()) }}" required></div>
            <div class="expense-field expense-field--wide"><label for="expense-notes">Note (optional)</label><textarea id="expense-notes" name="notes" maxlength="500" placeholder="Add a short note">{{ old('notes') }}</textarea></div>
        </div>
        <div class="expense-form-actions"><button class="cancel-expense" id="cancel-expense" type="button">Cancel</button><button class="save-expense" type="submit">Save expense</button></div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const addExpenseForm = document.getElementById('add-expense-form');
    const categoryFilter = document.getElementById('category-filter');
    const plannedActivityFilter = document.getElementById('planned-activity-filter');

    document.getElementById('add-expense-button').addEventListener('click', () => {
        addExpenseForm.classList.toggle('is-open');
        if (addExpenseForm.classList.contains('is-open')) {
            document.getElementById('expense-name').focus();
        }
    });

    document.getElementById('cancel-expense').addEventListener('click', () => addExpenseForm.classList.remove('is-open'));
    document.getElementById('filter-toggle').addEventListener('click', () => document.getElementById('filter-panel').classList.toggle('is-open'));

    categoryFilter.addEventListener('change', () => {
        document.querySelectorAll('.expense-row').forEach((row) => {
            row.hidden = categoryFilter.value !== 'all' && row.dataset.category !== categoryFilter.value;
        });
    });

    plannedActivityFilter?.addEventListener('change', () => {
        let visible = 0;

        document.querySelectorAll('.planned-activity-row').forEach((row) => {
            row.hidden = plannedActivityFilter.value !== 'all' && row.dataset.activityType !== plannedActivityFilter.value;
            visible += row.hidden ? 0 : 1;
        });

        document.getElementById('planned-activity-empty').hidden = visible > 0;
    });

    document.getElementById('see-all-expenses').addEventListener('click', () => {
        categoryFilter.value = 'all';
        document.querySelectorAll('.expense-row').forEach((row) => row.hidden = false);
        document.getElementById('expense-list').scrollIntoView({ behavior: 'smooth' });
    });
</script>
@endpush

