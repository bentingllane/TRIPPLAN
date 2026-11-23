@extends('layouts.app')

@section('title', 'Create trip - Review')

@push('styles')
<style>
    .review-page { max-width:900px; margin:0 auto; }
    .review-top { display:flex; align-items:center; gap:16px; margin-bottom:25px; }
    .review-top a { color:#0879df; font-size:27px; text-decoration:none; }
    .review-top h1 { margin:0; font-size:28px; }
    .review-steps { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:32px; }
    .review-step { padding-bottom:10px; border-bottom:4px solid #dfe7ee; color:#8090a0; font-size:13px; }
    .review-step.active { border-color:#0879df; color:#0879df; font-weight:700; }
    .review-page h2 { margin:0 0 8px; font-size:34px; }
    .review-lead { margin:0 0 23px; color:#718096; }
    .review-card { padding:25px; border:1px solid #e7edf2; border-radius:16px; background:white; box-shadow:0 5px 18px rgba(24,52,79,.05); }
    .review-card h3 { margin:0 0 18px; font-size:20px; }
    .review-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .review-item span { display:block; margin-bottom:5px; color:#8090a0; font-size:12px; }
    .review-item strong { font-size:15px; }
    .activity-summary { display:flex; flex-wrap:wrap; gap:8px; margin-top:22px; }
    .activity-summary span { padding:9px 13px; border-radius:999px; color:#0879df; background:#e9f4ff; font-size:13px; }
    .activity-estimate-list { display:grid; gap:9px; margin-top:20px; }
    .activity-estimate { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:12px 14px; border:1px solid #e7edf2; border-radius:10px; }
    .activity-estimate span { color:#718096; font-size:12px; }
    .activity-estimate strong { color:#0879df; font-size:13px; text-align:right; }
    .activity-estimate-note { margin:10px 0 0; color:#8190a0; font-size:11px; line-height:1.5; }
    .review-actions { display:flex; justify-content:space-between; gap:14px; margin-top:22px; }
    .review-actions a, .review-actions button { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:0 22px; border:0; border-radius:10px; text-decoration:none; font:inherit; font-weight:700; cursor:pointer; }
    .review-actions a { color:#526579; background:#e8eef3; }
    .review-actions button { color:white; background:#0879df; }
    @media(max-width:900px) {
        .review-top { gap:10px; margin-bottom:18px; }
        .review-top a { font-size:21px; }
        .review-top h1 { font-size:16px; }
        .review-steps { gap:8px; margin-bottom:23px; }
        .review-step { padding-bottom:7px; font-size:9px; }
        .review-page h2 { font-size:21px; }
        .review-lead { margin-bottom:16px; font-size:11px; }
        .review-card { padding:15px; border-radius:12px; }
        .review-card h3 { margin-bottom:13px; font-size:15px; }
        .review-grid { gap:13px; }
        .review-item span { font-size:9px; }
        .review-item strong { font-size:11px; }
        .activity-summary { gap:6px; margin-top:16px; }
        .activity-summary span { padding:7px 9px; font-size:10px; }
        .activity-estimate-list { gap:6px; margin-top:13px; }
        .activity-estimate { gap:8px; padding:9px; }
        .activity-estimate span, .activity-estimate strong { font-size:9px; }
        .activity-estimate-note { font-size:8px; }
        .review-actions { margin-top:16px; }
        .review-actions a, .review-actions button { min-height:43px; padding:0 15px; border-radius:8px; font-size:11px; }
    }
</style>
@endpush

@section('content')
<section class="review-page">
    <div class="review-top"><a href="{{ route('trips.activities') }}" aria-label="Back to activities">‹</a><h1>Create your trip</h1></div>
    <div class="review-steps"><div class="review-step">1 &nbsp; Trip details</div><div class="review-step">2 &nbsp; Activities</div><div class="review-step active">3 &nbsp; Review</div></div>
    <h2>Your adventure is taking shape.</h2>
    <p class="review-lead">Take a final look at your trip details before saving.</p>

    <section class="review-card">
        <h3>{{ $trip['name'] }}</h3>
        <div class="review-grid">
            <div class="review-item"><span>Destination</span><strong>{{ $trip['destination'] }}</strong></div>
            <div class="review-item"><span>Travel dates</span><strong>{{ \Carbon\Carbon::parse($trip['start_date'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($trip['end_date'])->format('d M Y') }}</strong></div>
            <div class="review-item"><span>Travelers</span><strong>{{ $trip['travelers'] }}</strong></div>
            <div class="review-item"><span>Group budget</span><strong>₱{{ number_format((float) $trip['group_budget']) }}</strong></div>
            <div class="review-item"><span>Travel style</span><strong>{{ ucfirst($trip['travel_style']) }}</strong></div>
            @if (! empty($trip['activity_date']))
                <div class="review-item"><span>Activity day</span><strong>{{ \Carbon\Carbon::parse($trip['activity_date'])->format('l, d F') }}</strong></div>
            @endif
        </div>
        @if (! empty($trip['activities']))
            <div class="activity-summary">
                @foreach ($trip['activities'] as $activity)
                    <span>{{ $activity }}</span>
                @endforeach
            </div>
        @endif
        @if (! empty($selectedPlaceActivities))
            <div class="activity-estimate-list">
                @foreach ($selectedPlaceActivities as $selectedActivity)
                    <div class="activity-estimate"><span>{{ $selectedActivity['date'] }} · {{ $selectedActivity['place'] }}: {{ $selectedActivity['activity'] }}</span><strong>Estimate: {{ $selectedActivity['estimate'] }}</strong></div>
                @endforeach
            </div>
            <p class="activity-estimate-note">These are rough per-person estimates. Actual prices vary by provider and date; confirm before booking.</p>
        @endif
    </section>

    <div class="review-actions">
        <a href="{{ route('trips.activities') }}">Back to activities</a>
        <form method="POST" action="{{ route('trips.complete') }}">
            @csrf
            <button type="submit">Save trip &nbsp; ✓</button>
        </form>
    </div>
</section>
@endsection
