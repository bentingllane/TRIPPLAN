@extends('layouts.app')

@section('title', 'Budget & expenses')

@push('styles')
<style>
    .budget-page { max-width:1100px; margin:0 auto; }
    .budget-header { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:22px; }
    .budget-title { display:flex; align-items:center; gap:14px; }
    .budget-back { display:inline-flex; min-height:42px; align-items:center; gap:7px; padding:0 13px; border:1px solid #dfe7ee; border-radius:10px; color:#496176; background:#fff; font-size:13px; font-weight:700; text-decoration:none; transition:background .15s ease,border-color .15s ease,color .15s ease; }
    .budget-back:hover { color:#0879df; border-color:#b9dafa; background:#f5faff; }
    .budget-back span { font-size:19px; line-height:1; }
    .budget-title h1 { margin:0; font-size:27px; }
    .budget-title p { margin:4px 0 0; color:#8190a0; font-size:13px; }
    .filter-toggle { display:inline-flex; min-height:42px; align-items:center; justify-content:center; gap:8px; padding:0 14px; border:1px solid #dfe7ee; border-radius:10px; color:#496176; background:white; font:inherit; font-size:13px; font-weight:700; cursor:pointer; transition:background .15s ease,border-color .15s ease,color .15s ease; }
    .filter-toggle:hover,.filter-toggle[aria-expanded="true"] { color:#0879df; border-color:#b9dafa; background:#f5faff; }
    .filter-toggle svg { width:17px; height:17px; }
    .budget-overview { margin-bottom:20px; padding:27px 30px; border-radius:19px; color:white; background:#0879df; box-shadow:0 9px 25px rgba(8,121,223,.18); }
    .budget-overview.is-overbudget { background:#c43c4c; box-shadow:0 9px 25px rgba(196,60,76,.2); }
    .over-budget-alert { margin:0 0 15px; padding:11px 13px; border:1px solid rgba(255,255,255,.38); border-radius:9px; color:#fff; background:rgba(115,12,27,.2); font-size:12px; font-weight:700; }
    .overview-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; }
    .overview-label { margin:0; color:rgba(255,255,255,.82); font-size:14px; }
    .edit-budget-toggle { min-height:34px; padding:0 11px; border:1px solid rgba(255,255,255,.5); border-radius:8px; color:#fff; background:rgba(255,255,255,.12); font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .edit-budget-toggle:hover { background:rgba(255,255,255,.22); }
    .budget-edit-form { display:none; grid-template-columns:minmax(0,1fr) auto; align-items:end; gap:10px; margin:0 0 14px; padding:12px; border:1px solid rgba(255,255,255,.35); border-radius:10px; background:rgba(0,61,125,.17); }
    .budget-edit-form.is-open { display:grid; }
    .budget-edit-field label { display:block; margin-bottom:5px; color:#fff; font-size:11px; font-weight:700; }
    .budget-edit-field input { width:100%; min-height:38px; padding:0 10px; border:1px solid rgba(255,255,255,.55); border-radius:8px; color:#17324d; background:#fff; font:inherit; font-size:12px; }
    .budget-edit-actions { display:flex; gap:7px; }
    .budget-edit-actions button { min-height:38px; padding:0 11px; border:0; border-radius:8px; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .budget-edit-save { color:#0879df; background:#fff; }
    .budget-edit-cancel { color:#fff; background:rgba(255,255,255,.17); }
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
    .filter-panel { display:none; align-items:center; gap:10px; margin-bottom:13px; padding:13px; border:1px solid #e3eaf0; border-radius:12px; background:#fff; }
    .filter-panel.is-open { display:flex; }
    .filter-panel label { color:#526579; font-size:12px; font-weight:700; }
    .filter-panel select { min-height:40px; padding:0 12px; border:1px solid #dfe7ee; border-radius:9px; background:white; color:#526579; font:inherit; font-size:13px; }
    .expense-list { display:grid; gap:5px; margin-bottom:15px; }
    .expense-row { display:grid; grid-template-columns:50px minmax(0,1fr) 110px; align-items:center; gap:13px; min-height:74px; padding:8px 10px; border-radius:13px; }
    .expense-row:hover { background:#fff; }
    .expense-row[hidden] { display:none; }
    .expense-icon { display:grid; width:42px; height:42px; place-items:center; border-radius:12px; color:#0879df; background:#e8f3ff; font-size:18px; }
    .expense-name { margin-bottom:5px; font-size:14px; font-weight:700; }
    .expense-meta { color:#8190a0; font-size:11px; }
    .expense-amount-wrap { display:grid; justify-items:end; gap:5px; }
    .expense-amount { font-size:13px; font-weight:700; }
    .expense-edit-toggle,.expense-edit-cancel { min-height:28px; padding:0 9px; border:1px solid #dce5ed; border-radius:7px; color:#0879df; background:#fff; font:inherit; font-size:10px; font-weight:700; cursor:pointer; }
    .expense-edit-toggle:hover,.expense-edit-cancel:hover { border-color:#b9dafa; background:#f5faff; }
    .expense-delete-button { min-height:28px; padding:0 9px; border:1px solid #f0cbd0; border-radius:7px; color:#b83242; background:#fff7f8; font:inherit; font-size:10px; font-weight:700; cursor:pointer; }
    .expense-delete-button:hover { border-color:#dc8892; background:#ffedef; }
    .expense-edit-form { display:none; grid-column:1/-1; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; padding:14px; border:1px solid #e5edf4; border-radius:11px; background:#fff; }
    .expense-edit-form.is-open { display:grid; }
    .expense-edit-form h3 { grid-column:1/-1; margin:0; font-size:14px; }
    .expense-edit-form .expense-field--wide { grid-column:1/-1; }
    .expense-edit-actions { display:flex; grid-column:1/-1; justify-content:flex-end; gap:8px; }
    .expense-edit-actions button { min-height:36px; padding:0 12px; border:0; border-radius:8px; font:inherit; font-size:11px; font-weight:700; cursor:pointer; }
    .expense-edit-save { color:#fff; background:#0879df; }
    .expense-edit-save:hover { background:#0565bd; }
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
        .budget-back { min-height:36px; gap:4px; padding:0 8px; border-radius:8px; font-size:11px; }
        .budget-back span { font-size:15px; }
        .budget-title h1 { font-size:16px; }
        .budget-title p { margin-top:2px; font-size:8px; }
        .filter-toggle { min-height:36px; gap:5px; padding:0 9px; border-radius:8px; font-size:11px; }
        .filter-toggle svg { width:14px; height:14px; }
        .budget-overview { margin-bottom:13px; padding:15px; border-radius:12px; }
        .over-budget-alert { margin-bottom:9px; padding:8px; border-radius:7px; font-size:9px; }
        .overview-heading { gap:6px; margin-bottom:7px; }
        .overview-label { font-size:9px; }
        .edit-budget-toggle { min-height:30px; padding:0 8px; border-radius:7px; font-size:9px; }
        .budget-edit-form { gap:6px; margin-bottom:9px; padding:8px; }
        .budget-edit-field label { font-size:8px; }
        .budget-edit-field input { min-height:32px; padding:0 7px; border-radius:6px; font-size:9px; }
        .budget-edit-actions { gap:5px; }
        .budget-edit-actions button { min-height:32px; padding:0 7px; border-radius:6px; font-size:8px; }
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
        .filter-panel { flex-wrap:wrap; gap:6px; margin-bottom:8px; padding:8px; }
        .filter-panel label { font-size:9px; }
        .filter-panel select { min-height:34px; font-size:9px; }
        .expense-list { gap:2px; margin-bottom:9px; }
        .expense-row { grid-template-columns:31px minmax(0,1fr) 74px; gap:7px; min-height:45px; padding:4px 3px; border-radius:9px; }
        .expense-icon { width:27px; height:27px; border-radius:8px; font-size:12px; }
        .expense-name { margin-bottom:3px; font-size:9px; }
        .expense-meta { font-size:7px; }
        .expense-amount { font-size:8px; }
        .expense-amount-wrap { gap:3px; }
        .expense-edit-toggle,.expense-edit-cancel { min-height:25px; padding:0 6px; border-radius:6px; font-size:8px; }
        .expense-delete-button { min-height:25px; padding:0 6px; border-radius:6px; font-size:8px; }
        .expense-edit-form { gap:7px; padding:8px; border-radius:8px; }
        .expense-edit-form h3 { font-size:11px; }
        .expense-edit-actions { gap:6px; }
        .expense-edit-actions button { min-height:30px; padding:0 8px; border-radius:6px; font-size:9px; }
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
        <div class="budget-title"><a class="budget-back" href="{{ $budgetBackUrl }}" aria-label="Back to itinerary"><span aria-hidden="true">&lsaquo;</span> Back</a><div><h1>Budget &amp; expenses</h1><p>{{ $trip->name }} &middot; Group budget</p></div></div>
        <button class="filter-toggle" id="filter-toggle" type="button" aria-label="Filter expenses" aria-expanded="false" aria-controls="filter-panel"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M7 12h10m-7 6h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Filter</button>
    </header>

    @if (session('expense_status'))<p class="expense-toast" role="status">{{ session('expense_status') }}</p>@endif
    @if ($errors->any())
        <ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    @php($isOverBudget = $totalSpent > $trip->group_budget)
    @php($isForecastOverBudget = $forecastTotalMax > $trip->group_budget)
    <section class="budget-overview {{ $isOverBudget || $isForecastOverBudget ? 'is-overbudget' : '' }}" aria-label="Budget summary">
        <div class="overview-heading"><p class="overview-label">Actual total spent &middot; PHP</p>@if ($canEditBudget)<button class="edit-budget-toggle" id="edit-budget-toggle" type="button" aria-expanded="{{ $errors->any() && old('budget_form') ? 'true' : 'false' }}" aria-controls="budget-edit-form">Edit budget</button>@endif</div>
        <div class="total-line"><strong>PHP {{ number_format($totalSpent) }}</strong><span>of PHP {{ number_format($trip->group_budget) }}</span></div>
        @if ($isOverBudget)
            <p class="over-budget-alert" role="alert">Over budget by PHP {{ number_format($totalSpent - $trip->group_budget) }}. Review your expenses or update the group budget.</p>
        @elseif ($isForecastOverBudget)
            <p class="over-budget-alert" role="status">Your selected activities could exceed the budget by up to PHP {{ number_format($forecastTotalMax - $trip->group_budget) }} based on current estimates.</p>
        @endif
        @if ($canEditBudget)<form class="budget-edit-form {{ $errors->any() && old('budget_form') ? 'is-open' : '' }}" id="budget-edit-form" method="POST" action="{{ route('trips.budget.update', $trip) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="budget_form" value="1">
            <div class="budget-edit-field"><label for="group-budget">Group budget &middot; PHP</label><input id="group-budget" name="group_budget" type="number" min="0" max="100000000" step="1" value="{{ old('budget_form') ? old('group_budget', $trip->group_budget) : $trip->group_budget }}" required></div>
            <div class="budget-edit-actions"><button class="budget-edit-cancel" id="cancel-budget-edit" type="button">Cancel</button><button class="budget-edit-save" type="submit">Save budget</button></div>
        </form>@endif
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
        <label for="category-filter">Show expenses:</label>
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
                <div class="expense-amount-wrap"><span class="expense-amount">PHP {{ number_format($expense->amount) }}</span>@if ($canEditBudget)<button class="expense-edit-toggle" type="button" data-expense-edit-toggle="{{ $expense->id }}" aria-expanded="{{ $errors->any() && (string) old('expense_id') === (string) $expense->id ? 'true' : 'false' }}" aria-controls="expense-edit-{{ $expense->id }}">Edit</button><form method="POST" action="{{ route('trips.expenses.destroy', [$trip, $expense]) }}" onsubmit="return confirm('Delete this expense? This cannot be undone.')">@csrf @method('DELETE')<button class="expense-delete-button" type="submit">Delete</button></form>@endif</div>
                @if ($canEditBudget)
                <form class="expense-edit-form {{ $errors->any() && (string) old('expense_id') === (string) $expense->id ? 'is-open' : '' }}" id="expense-edit-{{ $expense->id }}" method="POST" action="{{ route('trips.expenses.update', [$trip, $expense]) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="expense_id" value="{{ $expense->id }}">
                    <h3>Edit expense</h3>
                    <div class="expense-field"><label for="expense-name-{{ $expense->id }}">Expense name</label><input id="expense-name-{{ $expense->id }}" name="name" value="{{ old('expense_id') == $expense->id ? old('name', $expense->name) : $expense->name }}" required maxlength="120"></div>
                    <div class="expense-field"><label for="expense-category-{{ $expense->id }}">Category</label><select id="expense-category-{{ $expense->id }}" name="category" required>@foreach ($categories as $category => $label)<option value="{{ $category }}" @selected((old('expense_id') == $expense->id ? old('category', $expense->category) : $expense->category) === $category)>{{ $label }}</option>@endforeach</select></div>
                    <div class="expense-field"><label for="expense-amount-{{ $expense->id }}">Amount &middot; PHP</label><input id="expense-amount-{{ $expense->id }}" name="amount" type="number" min="1" step="1" value="{{ old('expense_id') == $expense->id ? old('amount', $expense->amount) : $expense->amount }}" required></div>
                    <div class="expense-field"><label for="expense-date-{{ $expense->id }}">Date</label><input id="expense-date-{{ $expense->id }}" name="expense_date" type="date" value="{{ old('expense_id') == $expense->id ? old('expense_date', $expense->expense_date->toDateString()) : $expense->expense_date->toDateString() }}" required></div>
                    <div class="expense-field expense-field--wide"><label for="expense-notes-{{ $expense->id }}">Note (optional)</label><textarea id="expense-notes-{{ $expense->id }}" name="notes" maxlength="500">{{ old('expense_id') == $expense->id ? old('notes', $expense->notes) : $expense->notes }}</textarea></div>
                    <div class="expense-edit-actions"><button class="expense-edit-cancel" type="button" data-expense-edit-cancel="{{ $expense->id }}">Cancel</button><button class="expense-edit-save" type="submit">Save changes</button></div>
                </form>
                @endif
            </article>
        @empty
            <div class="empty-expenses">No expenses yet. Add your first trip expense to start tracking the budget.</div>
        @endforelse
    </div>

    <aside class="split-card"><span class="split-icon" aria-hidden="true">=</span><div><strong>Split equally &middot; PHP {{ number_format($perTraveler) }} per person</strong><span>{{ $trip->travelers }} travelers &middot; {{ $expenses->count() }} expenses recorded</span></div></aside>

    @if ($canEditBudget)<button class="add-expense-button" id="add-expense-button" type="button"><span aria-hidden="true">+</span> Add expense</button>
    <form class="add-expense-form {{ $errors->any() && ! old('expense_id') && ! old('budget_form') ? 'is-open' : '' }}" id="add-expense-form" method="POST" action="{{ route('trips.expenses.store', $trip) }}">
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
    </form>@else<p class="empty-expenses">Only the trip owner and invited editors can add or change expenses.</p>@endif
</section>
@endsection

@push('scripts')
<script>
    const addExpenseForm = document.getElementById('add-expense-form');
    const categoryFilter = document.getElementById('category-filter');
    const plannedActivityFilter = document.getElementById('planned-activity-filter');
    const budgetEditForm = document.getElementById('budget-edit-form');
    const budgetEditToggle = document.getElementById('edit-budget-toggle');

    budgetEditToggle?.addEventListener('click', () => {
        const isOpen = budgetEditForm.classList.toggle('is-open');
        budgetEditToggle.setAttribute('aria-expanded', String(isOpen));
    });

    document.getElementById('cancel-budget-edit')?.addEventListener('click', () => {
        budgetEditForm.classList.remove('is-open');
        budgetEditToggle.setAttribute('aria-expanded', 'false');
    });

    document.getElementById('add-expense-button')?.addEventListener('click', () => {
        addExpenseForm.classList.toggle('is-open');
        if (addExpenseForm.classList.contains('is-open')) {
            document.getElementById('expense-name').focus();
        }
    });

    document.getElementById('cancel-expense')?.addEventListener('click', () => addExpenseForm.classList.remove('is-open'));
    document.querySelectorAll('[data-expense-edit-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const editForm = document.getElementById(`expense-edit-${button.dataset.expenseEditToggle}`);
            const isOpen = editForm.classList.toggle('is-open');
            button.setAttribute('aria-expanded', String(isOpen));
        });
    });
    document.querySelectorAll('[data-expense-edit-cancel]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById(`expense-edit-${button.dataset.expenseEditCancel}`).classList.remove('is-open');
            document.querySelector(`[data-expense-edit-toggle="${button.dataset.expenseEditCancel}"]`).setAttribute('aria-expanded', 'false');
        });
    });
    document.getElementById('filter-toggle').addEventListener('click', (event) => {
        const filterButton = event.currentTarget;
        const isOpen = document.getElementById('filter-panel').classList.toggle('is-open');
        filterButton.setAttribute('aria-expanded', String(isOpen));
    });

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

