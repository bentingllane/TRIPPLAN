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
    .guide-source { margin:17px 0 5px; color:#8190a0; font-size:11px; }
    .guide-source a { color:#0879df; text-decoration:none; }
    .guide-image-credit { margin-top:8px; color:#e8f2f7; font-size:10px; text-align:right; }
    @media(max-width:900px) { .destination-guide { padding:0 1px; } .guide-back { margin-bottom:11px; font-size:9px; } .guide-layout { display:flex; flex-direction:column; gap:12px; } .guide-image,.guide-image img,.guide-image-placeholder { min-height:0; aspect-ratio:1.7; border-radius:13px; } .guide-image img { height:100%; } .guide-image-placeholder span { width:46px; height:46px; font-size:19px; } .guide-copy { display:block; } .guide-category { margin-bottom:7px; padding:5px 8px; font-size:8px; } .guide-location { margin-bottom:4px; font-size:8px; } .guide-copy h1 { margin-bottom:7px; font-size:25px; } .guide-description { margin-bottom:11px; font-size:10px; line-height:1.55; } .guide-quick-facts { gap:6px; } .fact-card { min-height:51px; padding:8px; border-radius:9px; } .fact-card span { margin-bottom:3px; font-size:7px; } .fact-card strong { font-size:9px; } .guide-actions { gap:6px; margin-top:10px; } .guide-actions a { min-height:34px; padding:0 9px; border-radius:7px; font-size:8px; } .guide-sections { gap:8px; margin-top:12px; } .guide-section { padding:11px; border-radius:10px; } .guide-section h2 { margin-bottom:6px; font-size:11px; } .guide-section p,.guide-section li { font-size:8px; line-height:1.5; } .guide-section ul { padding-left:13px; } .guide-source { margin-top:11px; font-size:8px; } .guide-image-credit { font-size:7px; } }
</style>
@endpush

@section('content')
@php
    $locationParts = array_filter([$destination->municipality_name, $destination->province_name, $destination->region_name]);
    $fullLocation = implode(', ', $locationParts);
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($destination->name.', '.$fullLocation);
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
        <section class="guide-section"><h2>Available activities</h2>
            @if (is_array($destination->activities) && count($destination->activities))<ul>@foreach ($destination->activities as $activity)<li>{{ $activity }}</li>@endforeach</ul>@else<p>Not available</p>@endif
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
@endsection
