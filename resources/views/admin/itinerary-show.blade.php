@extends('layouts.app')

@section('title', 'Itinerary details')

@section('content')
@php
    $scheduledPlaces = collect($trip->activity_schedule ?? [])->flatten()->filter()->unique()->values();
    $activities = collect($trip->activities ?? [])->filter()->values();
    $placeSchedule = collect($trip->place_activity_schedule ?? []);
@endphp
<style>
    .admin-itinerary-detail { max-width:1180px; margin:0 auto; display:grid; gap:21px; }
    .admin-detail-back { display:inline-flex; align-items:center; gap:7px; color:#176dcc; font-size:12px; font-weight:800; text-decoration:none; }
    .admin-detail-hero { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; padding:28px 30px; border-radius:20px; color:#fff; background:linear-gradient(115deg,#15548d,#1f7fc1 68%,#42b5d7); box-shadow:0 16px 34px rgba(21,91,153,.2); }
    .admin-detail-hero h1 { margin:0 0 7px; color:#fff; font-size:clamp(26px,4vw,38px); }
    .admin-detail-hero p { margin:0; color:#dff3ff; font-size:13px; }
    .admin-detail-badge { padding:8px 12px; border-radius:999px; color:#0d477d; background:#d6f1ff; font-size:11px; font-weight:850; white-space:nowrap; }
    .admin-detail-grid { display:grid; grid-template-columns:minmax(0,1.35fr) minmax(280px,.65fr); gap:17px; }
    .admin-detail-card { padding:20px; border:1px solid #d4e7f7; border-radius:16px; background:#fff; box-shadow:0 10px 28px rgba(20,86,145,.06); }
    .admin-detail-card h2 { margin:0 0 14px; color:#123d68; font-size:16px; }
    .admin-facts { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; }
    .admin-fact { padding:12px; border:1px solid #e4eef7; border-radius:11px; background:#f8fcff; }
    .admin-fact span { display:block; margin-bottom:4px; color:#7891a7; font-size:10px; }
    .admin-fact strong { color:#1e466b; font-size:13px; }
    .admin-owner { display:grid; gap:4px; padding:14px; border-radius:12px; background:#eef7ff; }
    .admin-owner strong { color:#123d68; font-size:14px; }
    .admin-owner span { color:#5d7891; font-size:11px; }
    .admin-activity-list,.admin-expense-list,.admin-invitation-list { display:grid; gap:8px; margin:0; padding:0; list-style:none; }
    .admin-activity-list li,.admin-expense-list li,.admin-invitation-list li { display:flex; justify-content:space-between; gap:15px; padding:11px 0; border-bottom:1px solid #e8f0f7; color:#4e6a82; font-size:12px; }
    .admin-activity-list li:last-child,.admin-expense-list li:last-child,.admin-invitation-list li:last-child { border-bottom:0; }
    .admin-activity-list strong,.admin-expense-list strong { color:#194b76; }
    .admin-empty-note { margin:0; color:#7891a7; font-size:12px; }
    .admin-detail-actions { display:flex; flex-wrap:wrap; gap:9px; }
    .admin-detail-actions a { display:inline-flex; min-height:38px; align-items:center; padding:0 13px; border-radius:9px; color:#176dcc; background:#eaf5ff; font-size:11px; font-weight:800; text-decoration:none; }
    .admin-detail-actions a:first-child { color:#fff; background:#176dcc; }
    html[data-theme="dark"] .admin-detail-back { color:#9bd4ff; }
    html[data-theme="dark"] .admin-detail-card { border-color:#4e7fa3; background:#205077; }
    html[data-theme="dark"] .admin-detail-card h2,html[data-theme="dark"] .admin-fact strong,html[data-theme="dark"] .admin-activity-list strong,html[data-theme="dark"] .admin-expense-list strong { color:#f0f8ff; }
    html[data-theme="dark"] .admin-fact { border-color:#4e7fa3; background:#1b4669; }
    html[data-theme="dark"] .admin-fact span,html[data-theme="dark"] .admin-empty-note { color:#b5d0e1; }
    html[data-theme="dark"] .admin-owner { background:#1a4669; }
    html[data-theme="dark"] .admin-owner strong { color:#f0f8ff; }
    html[data-theme="dark"] .admin-owner span,html[data-theme="dark"] .admin-activity-list li,html[data-theme="dark"] .admin-expense-list li,html[data-theme="dark"] .admin-invitation-list li { color:#c5ddec; border-color:#4e7fa3; }
    @media (max-width:760px) {
        .admin-detail-hero { align-items:flex-start; flex-direction:column; padding:22px; }
        .admin-detail-grid { grid-template-columns:1fr; }
        .admin-facts { gap:7px; }
        .admin-fact { padding:10px; }
    }
</style>

<section class="admin-itinerary-detail">
    <a class="admin-detail-back" href="{{ route('admin.itineraries.index') }}">&lsaquo; Back to user itineraries</a>
    <header class="admin-detail-hero">
        <div><h1>{{ $trip->name }}</h1><p>{{ $trip->destination }}</p></div>
        <span class="admin-detail-badge">{{ $trip->is_public ? 'Public itinerary' : 'Private itinerary' }}</span>
    </header>

    <div class="admin-detail-grid">
        <section class="admin-detail-card">
            <h2>Trip overview</h2>
            <div class="admin-facts">
                <div class="admin-fact"><span>Travel dates</span><strong>{{ $trip->start_date->format('M j, Y') }} – {{ $trip->end_date->format('M j, Y') }}</strong></div>
                <div class="admin-fact"><span>Travelers</span><strong>{{ $trip->travelers }}</strong></div>
                <div class="admin-fact"><span>Group budget</span><strong>PHP {{ number_format($trip->group_budget) }}</strong></div>
                <div class="admin-fact"><span>Travel style</span><strong>{{ ucfirst($trip->travel_style) }}</strong></div>
            </div>
        </section>
        <section class="admin-detail-card">
            <h2>Created by</h2>
            <div class="admin-owner"><strong>{{ $trip->user?->name ?? 'Deleted account' }}</strong><span>{{ $trip->user?->email ?? 'Owner unavailable' }}</span><span>{{ ucfirst($trip->user?->role ?? 'user') }}</span></div>
        </section>
    </div>

    <div class="admin-detail-grid">
        <section class="admin-detail-card">
            <h2>Planned activities</h2>
            @if ($activities->isNotEmpty())<ul class="admin-activity-list">@foreach ($activities as $activity)<li><strong>{{ is_array($activity) ? ($activity['name'] ?? 'Activity') : $activity }}</strong></li>@endforeach</ul>@else<p class="admin-empty-note">No activities were added to this itinerary.</p>@endif
        </section>
        <section class="admin-detail-card">
            <h2>Scheduled places</h2>
            @if ($scheduledPlaces->isNotEmpty())<ul class="admin-activity-list">@foreach ($scheduledPlaces as $place)<li><strong>{{ $place }}</strong></li>@endforeach</ul>@else<p class="admin-empty-note">No day-by-day place schedule was added.</p>@endif
        </section>
    </div>

    <div class="admin-detail-grid">
        <section class="admin-detail-card">
            <h2>Budget expenses</h2>
            @if ($trip->expenses->isNotEmpty())<ul class="admin-expense-list">@foreach ($trip->expenses as $expense)<li><span>{{ $expense->name }}<br><small>{{ $expense->category }} · {{ $expense->expense_date->format('M j, Y') }}</small></span><strong>PHP {{ number_format($expense->amount) }}</strong></li>@endforeach</ul>@else<p class="admin-empty-note">No expenses have been recorded.</p>@endif
        </section>
        <section class="admin-detail-card">
            <h2>Sharing invitations</h2>
            @if ($trip->invitations->isNotEmpty())<ul class="admin-invitation-list">@foreach ($trip->invitations as $invitation)<li><span>{{ $invitation->email }}</span><strong>{{ ucfirst($invitation->status) }}</strong></li>@endforeach</ul>@else<p class="admin-empty-note">No invitations have been sent.</p>@endif
        </section>
    </div>

    <div class="admin-detail-actions"><a href="{{ route('admin.itineraries.index') }}">All user itineraries</a>@if ($trip->is_public)<a href="{{ route('community-itineraries.show', $trip) }}">Open public view</a>@endif</div>
</section>
@endsection
