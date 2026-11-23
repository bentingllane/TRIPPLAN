@extends('layouts.app')

@section('title', 'Feature preview')

@push('styles')
<style>
    .preview-page { max-width:1050px; margin:0 auto; }
    .preview-hero { padding:38px; border-radius:20px; color:white; background:#155d84; }
    .preview-hero p { margin:0 0 8px; color:#c7e3f4; font-size:14px; }
    .preview-hero h1 { margin:0 0 10px; font-size:34px; }
    .preview-hero .lead { max-width:620px; margin:0; color:#e0eff7; font-size:15px; line-height:1.6; }
    .preview-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; margin:20px 0; }
    .preview-card { min-height:190px; padding:22px; border:1px solid #e2eaf0; border-radius:15px; background:white; }
    .preview-card span { display:inline-block; margin-bottom:14px; color:#0879df; font-size:12px; font-weight:700; text-transform:uppercase; }
    .preview-card h2 { margin:0 0 8px; font-size:18px; }
    .preview-card p { margin:0; color:#718096; font-size:13px; line-height:1.55; }
    .preview-actions { display:flex; flex-wrap:wrap; gap:10px; }
    .preview-actions a { display:inline-flex; min-height:44px; align-items:center; justify-content:center; padding:0 16px; border:1px solid #dce5ed; border-radius:9px; color:#0879df; background:white; text-decoration:none; font-size:13px; font-weight:700; }
    .preview-actions a:first-child { border-color:#0879df; color:white; background:#0879df; }
    @media(max-width:900px) { .preview-hero { padding:22px 18px; border-radius:14px; } .preview-hero p { font-size:9px; } .preview-hero h1 { font-size:20px; } .preview-hero .lead { font-size:10px; } .preview-grid { grid-template-columns:1fr; gap:9px; margin:12px 0; } .preview-card { min-height:0; padding:14px; border-radius:11px; } .preview-card span { margin-bottom:8px; font-size:8px; } .preview-card h2 { font-size:13px; } .preview-card p { font-size:9px; } .preview-actions { gap:6px; } .preview-actions a { min-height:34px; padding:0 10px; font-size:9px; } }
</style>
@endpush

@section('content')
<section class="preview-page">
    <header class="preview-hero"><p>TRIPPLAN &middot; FEATURE PREVIEW</p><h1>Plan together, travel easier.</h1><p class="lead">Explore the tools available in your TripPlan account. Your trips and expenses are saved as you use them.</p></header>
    <div class="preview-grid">
        <article class="preview-card"><span>Ready to use</span><h2>Plan an itinerary</h2><p>Build a trip, choose activities, and keep the schedule together in My Trips.</p></article>
        <article class="preview-card"><span>Ready to use</span><h2>Track your budget</h2><p>Add real expenses to a saved trip and see your remaining group budget update.</p></article>
        <article class="preview-card"><span>Available</span><h2>Google sign-in</h2><p>Use your verified Google account to create or access your TripPlan account.</p></article>
    </div>
    <nav class="preview-actions" aria-label="Explore TripPlan"><a href="{{ route('trips.index') }}">Go to My Trips</a><a href="{{ route('explore') }}">Explore destinations</a><a href="{{ route('profile') }}">Back to Profile</a></nav>
</section>
@endsection
