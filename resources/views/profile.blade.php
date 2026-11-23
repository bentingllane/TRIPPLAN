@extends('layouts.app')

@section('title', 'Profile')

@push('styles')
<style>
    .profile-page { max-width:1100px; margin:0 auto; }
    .profile-heading { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
    .profile-heading h1 { margin:0; font-size:30px; }
    .edit-profile { padding:12px 18px; border:1px solid #dce5ed; border-radius:10px; color:#0879df; background:#fff; font:inherit; font-weight:700; cursor:pointer; }
    .profile-hero { display:grid; justify-items:center; margin-bottom:20px; padding:24px; border:1px solid #e7edf2; border-radius:20px; background:#fff; text-align:center; }
    .avatar { display:grid; width:88px; height:88px; place-items:center; margin-bottom:13px; border-radius:50%; color:#fff; background:#0879df; font-size:26px; font-weight:800; }
    .profile-hero h2 { margin:0 0 7px; font-size:23px; }
    .profile-hero p { margin:0 0 12px; color:#8190a0; font-size:14px; }
    .member-since { padding:6px 11px; border-radius:99px; color:#0879df; background:#e8f3ff; font-size:11px; font-weight:700; text-transform:uppercase; }
    .profile-stats { display:grid; grid-template-columns:repeat(3,1fr); margin-bottom:20px; padding:18px; border:1px solid #e7edf2; border-radius:17px; background:white; text-align:center; }
    .profile-stat strong { display:block; margin-bottom:3px; color:#0879df; font-size:26px; }
    .profile-stat span { color:#8190a0; font-size:12px; }
    .profile-options { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .option-card { padding:20px 22px; border:1px solid #e7edf2; border-radius:17px; background:#fff; }
    .option-card h2 { margin:0 0 10px; font-size:17px; }
    .profile-option { display:flex; align-items:center; justify-content:space-between; gap:14px; min-height:52px; border-top:1px solid #f0f3f6; color:#24435f; text-decoration:none; font-size:14px; }
    .profile-option:hover { color:#0879df; }
    .profile-option span:last-child { color:#8190a0; }
    .profile-form { display:none; margin:0 0 18px; padding:22px; border:1px solid #dfe8ef; border-radius:15px; background:#fff; }
    .profile-form.is-open { display:block; }
    .profile-form h2 { margin:0 0 14px; font-size:20px; }
    .profile-fields { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .profile-fields label { display:block; margin-bottom:6px; font-size:13px; font-weight:700; }
    .profile-fields input { width:100%; min-height:44px; padding:10px 12px; border:1px solid #dfe7ee; border-radius:9px; font:inherit; }
    .profile-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:15px; }
    .profile-actions button { padding:11px 16px; border:0; border-radius:9px; background:#0879df; color:white; font:inherit; font-weight:700; cursor:pointer; }
    .profile-status, .profile-errors { margin-bottom:14px; padding:12px 15px; border-radius:10px; color:#176b46; background:#e9f8f0; }
    .profile-errors { color:#9f2637; background:#fff0f1; }
    @media(max-width:900px) { .profile-page { padding:0 1px; } .profile-heading { margin-bottom:13px; } .profile-heading h1 { font-size:17px; } .edit-profile { padding:8px 11px; font-size:11px; } .profile-hero { margin-bottom:12px; padding:15px; border-radius:14px; } .avatar { width:52px; height:52px; margin-bottom:8px; font-size:17px; } .profile-hero h2 { font-size:14px; } .profile-hero p { margin-bottom:7px; font-size:9px; } .member-since { padding:4px 7px; font-size:7px; } .profile-stats { margin-bottom:12px; padding:10px; border-radius:12px; } .profile-stat strong { font-size:17px; } .profile-stat span { font-size:8px; } .profile-options { grid-template-columns:1fr; gap:9px; } .option-card { padding:13px 14px; border-radius:12px; } .option-card h2 { font-size:12px; } .profile-option { min-height:39px; font-size:9px; } .profile-form { padding:13px; } .profile-form h2 { font-size:14px; } .profile-fields { grid-template-columns:1fr; gap:9px; } .profile-fields label { font-size:9px; } .profile-fields input { min-height:35px; font-size:10px; } .profile-actions button { padding:8px 11px; font-size:9px; } }
</style>
@endpush

@section('content')
<section class="profile-page">
    <header class="profile-heading"><h1>Profile</h1><button class="edit-profile" id="edit-profile" type="button">Edit profile</button></header>
    @if (session('profile_status'))<p class="profile-status" role="status">{{ session('profile_status') }}</p>@endif
    @if ($errors->any())<ul class="profile-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <form class="profile-form {{ $errors->any() ? 'is-open' : '' }}" id="profile-form" method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PATCH')
        <h2>Personal information</h2>
        <div class="profile-fields">
            <div><label for="profile-name">Full name</label><input id="profile-name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"></div>
            <div><label for="profile-email">Email address</label><input id="profile-email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255"></div>
        </div>
        <div class="profile-actions"><button type="submit">Save changes</button></div>
    </form>
    <section class="profile-hero">
        <div class="avatar" aria-hidden="true">{{ collect(explode(' ', $user->name))->filter()->take(2)->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))->implode('') }}</div>
        <h2>{{ $user->name }}</h2><p>{{ $user->email }}</p>
        <span class="member-since">TripPlan member since {{ $user->created_at->format('Y') }}</span>
    </section>
    <section class="profile-stats" aria-label="Travel stats">
        <div class="profile-stat"><strong>{{ $tripCount }}</strong><span>Trips planned</span></div>
        <div class="profile-stat"><strong>{{ $destinationCount }}</strong><span>Destinations planned</span></div>
        <div class="profile-stat"><strong>0</strong><span>Saved places</span></div>
    </section>
    <div class="profile-options">
        <section class="option-card"><h2>Account</h2>
            <a class="profile-option" href="#personal-information" data-open-profile><span>Personal information</span><span>&rsaquo;</span></a>
            <a class="profile-option" href="{{ route('explore') }}"><span>Saved destinations</span><span>Explore &rsaquo;</span></a>
            <a class="profile-option" href="{{ route('trips.index') }}"><span>My trips</span><span>{{ $tripCount }} &rsaquo;</span></a>
        </section>
        <section class="option-card"><h2>Preferences</h2>
            <div class="profile-option"><span>Notifications</span><span>On</span></div>
            <div class="profile-option"><span>Currency &amp; language</span><span>PHP &middot; EN</span></div>
            <a class="profile-option" href="{{ route('trips.index') }}"><span>Privacy &amp; security</span><span>Manage trips &rsaquo;</span></a>
        </section>
        <section class="option-card"><h2>Help</h2><a class="profile-option" href="mailto:support@tripplan.local"><span>Help &amp; support</span><span>&rsaquo;</span></a></section>
        <section class="option-card"><h2>TripPlan</h2><a class="profile-option" href="{{ route('feature-preview') }}"><span>Feature preview</span><span>View &rsaquo;</span></a></section>
        <section class="option-card"><h2>Session</h2><button class="profile-option logout-trigger" type="button" data-open-logout style="width:100%;border:0;background:none;text-align:left;font:inherit;cursor:pointer"><span>Log out</span><span>&rsaquo;</span></button></section>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const profileForm = document.getElementById('profile-form');
    document.getElementById('edit-profile').addEventListener('click', () => profileForm.classList.toggle('is-open'));
    document.querySelectorAll('[data-open-profile]').forEach((link) => link.addEventListener('click', (event) => {
        event.preventDefault();
        profileForm.classList.add('is-open');
        profileForm.scrollIntoView({ behavior: 'smooth' });
    }));
</script>
@endpush
