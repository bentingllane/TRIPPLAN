<div>
    <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie -->
</div>
@extends('layouts.app')

@section('title', 'Settings')

@push('styles')
<style>
    .settings-page { max-width:1040px; margin:0 auto; }
    .settings-hero { position:relative; overflow:hidden; margin-bottom:20px; padding:27px 30px; border:1px solid #d9eeea; border-radius:19px; background:linear-gradient(115deg,#e9f8f4,#f8fbff 72%); }
    .settings-hero::after { position:absolute; top:-112px; right:6%; width:250px; height:250px; border:1px solid rgba(36,157,143,.16); border-radius:50%; box-shadow:0 0 0 28px rgba(36,157,143,.045),0 0 0 56px rgba(36,157,143,.035); content:''; }
    .settings-kicker { position:relative; z-index:1; margin:0 0 5px; color:#228879; font-size:10px; font-weight:800; letter-spacing:.13em; text-transform:uppercase; }
    .settings-hero h1 { position:relative; z-index:1; margin:0 0 5px; font-size:30px; }
    .settings-hero p:last-child { position:relative; z-index:1; max-width:600px; margin:0; color:#617b83; font-size:13px; line-height:1.6; }
    .settings-status,.settings-errors { margin:0 0 15px; padding:12px 15px; border:1px solid #bce8d0; border-radius:10px; color:#176b46; background:#e9f8f0; font-size:13px; }
    .settings-errors { border-color:#f3c5cb; color:#9f2637; background:#fff0f1; }
    .settings-layout { display:grid; grid-template-columns:minmax(0,1fr) 280px; align-items:start; gap:17px; }
    .settings-card,.settings-aside-card { padding:23px; border:1px solid #e3ebe9; border-radius:16px; background:#fff; box-shadow:0 8px 22px rgba(18,58,73,.045); }
    .settings-card-heading { display:flex; align-items:flex-start; gap:12px; margin-bottom:19px; }
    .settings-card-icon { display:grid; width:39px; height:39px; flex:none; place-items:center; border-radius:12px; color:#178a7b; background:#e6f7f2; font-size:18px; }
    .settings-card-heading h2,.settings-aside-card h2 { margin:0 0 4px; color:#153b49; font-size:17px; }
    .settings-card-heading p,.settings-aside-card p { margin:0; color:#7b9096; font-size:11px; line-height:1.55; }
    .settings-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .settings-field label { display:block; margin-bottom:6px; color:#294b58; font-size:12px; font-weight:750; }
    .settings-field select { width:100%; min-height:44px; padding:0 12px; border:1px solid #dce7e5; border-radius:9px; color:#284a55; background:#fff; font:inherit; font-size:12px; }
    .settings-field input { width:100%; min-height:44px; padding:0 70px 0 12px; border:1px solid #dce7e5; border-radius:9px; color:#284a55; background:#fff; font:inherit; font-size:12px; }
    .settings-field input:focus { border-color:#4bc7af; outline:3px solid rgba(75,199,175,.16); }
    .settings-password-wrap { position:relative; }
    .settings-password-toggle { position:absolute; top:50%; right:7px; min-width:52px; min-height:32px; transform:translateY(-50%); border:0; border-radius:7px; color:#147f75; background:#eaf7f4; font:inherit; font-size:10px; font-weight:750; cursor:pointer; }
    .settings-field select:focus { border-color:#4bc7af; outline:3px solid rgba(75,199,175,.16); }
    .settings-save-row { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:21px; padding-top:17px; border-top:1px solid #edf2f1; }
    .settings-save-row small { color:#829397; font-size:10px; }
    .settings-save-button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; gap:7px; padding:0 16px; border:0; border-radius:9px; color:#fff; background:#147f75; font:inherit; font-size:12px; font-weight:750; cursor:pointer; transition:background .15s ease,transform .15s ease; }
    .settings-save-button:hover { transform:translateY(-1px); background:#106c65; }
    .settings-aside { display:grid; gap:12px; }
    .settings-aside-card { padding:18px; }
    .settings-aside-card h2 { font-size:14px; }
    .settings-aside-card a { display:inline-flex; margin-top:11px; color:#168579; font-size:11px; font-weight:750; text-decoration:none; }
    .settings-aside-card a:hover { text-decoration:underline; }
    .settings-default-badge { display:inline-flex; margin-top:12px; padding:5px 8px; border:1px solid #dcefe9; border-radius:99px; color:#258477; background:#f0faf6; font-size:9px; font-weight:800; }
    .settings-password-card { margin-top:17px; }
    .settings-danger-card { margin-top:17px; border-color:#f0d9db; }
    .settings-danger-card .settings-card-icon { color:#a33d48; background:#fff0f1; }
    .settings-danger-actions { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .settings-danger-action { padding:15px; border:1px solid #f0e1e2; border-radius:12px; }
    .settings-danger-action h3 { margin:0 0 5px; color:#733741; font-size:13px; }
    .settings-danger-action p { min-height:34px; margin:0 0 12px; color:#826f73; font-size:10px; line-height:1.55; }
    .settings-danger-action button { min-height:36px; padding:0 12px; border:1px solid #dfb4b8; border-radius:8px; color:#983c46; background:#fff5f5; font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .settings-danger-action input { width:100%; min-height:38px; margin-bottom:9px; padding:0 10px; border:1px solid #e4d5d6; border-radius:8px; color:#284a55; background:#fff; font:inherit; font-size:11px; }
    @media(max-width:900px) {
        .settings-page { padding:0 1px; }
        .settings-hero { margin-bottom:12px; padding:18px 16px; border-radius:13px; }
        .settings-hero h1 { font-size:21px; }
        .settings-hero p:last-child { font-size:10px; }
        .settings-layout { grid-template-columns:1fr; gap:9px; }
        .settings-card { padding:15px; border-radius:12px; }
        .settings-aside { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
        .settings-aside-card { padding:12px; border-radius:11px; }
        .settings-card-heading { gap:9px; margin-bottom:13px; }
        .settings-card-icon { width:32px; height:32px; border-radius:9px; font-size:15px; }
        .settings-card-heading h2 { font-size:14px; }
        .settings-card-heading p,.settings-aside-card p { font-size:9px; }
        .settings-fields { gap:10px; }
        .settings-field label { font-size:10px; }
        .settings-field select { min-height:38px; padding:0 8px; font-size:10px; }
        .settings-save-row { margin-top:14px; padding-top:12px; }
        .settings-save-row small { font-size:8px; }
        .settings-save-button { min-height:36px; padding:0 11px; font-size:10px; }
        .settings-aside-card h2 { font-size:11px; }
        .settings-aside-card a { margin-top:8px; font-size:9px; }
    }
    @media(max-width:480px) { .settings-fields { grid-template-columns:1fr; } .settings-aside { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
<section class="settings-page">
    <header class="settings-hero">
        <p class="settings-kicker">{{ auth()->user()->role === 'user' ? 'Your travel profile' : 'Account security' }}</p>
        <h1>Settings</h1>
        <p>{{ auth()->user()->role === 'user' ? 'Set up your planning defaults once. TripPlan will use them when you explore destinations and start a new trip.' : 'Update your sign-in password and manage your account details.' }}</p>
    </header>

    @if (session('settings_status'))
        <p class="settings-status" role="status">{{ session('settings_status') }}</p>
    @endif
    @if ($errors->any())
        <ul class="settings-errors" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    @if (auth()->user()->role === 'user')
    <div class="settings-layout">
        <form class="settings-card" method="POST" action="{{ route('settings.update') }}">
            @csrf
            @method('PATCH')
            <div class="settings-card-heading">
                <span class="settings-card-icon" aria-hidden="true">✦</span>
                <div><h2>Trip planning defaults</h2><p>These choices prefill Explore and your next trip form. You can still change them anytime.</p></div>
            </div>
            <div class="settings-fields">
                <div class="settings-field">
                    <label for="default-region">Preferred region</label>
                    <select id="default-region" name="default_region" required>
                        <option value="all" @selected(old('default_region', $preferences['default_region']) === 'all')>Show all regions</option>
                        @foreach ($regions as $region)
                            <option value="{{ $region }}" @selected(old('default_region', $preferences['default_region']) === $region)>{{ $region }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="settings-field">
                    <label for="default-experience">Favorite experience</label>
                    <select id="default-experience" name="default_experience" required>
                        @foreach (['all' => 'Any experience', 'food' => 'Food trip', 'adventure' => 'Adventure', 'mountain' => 'Mountains', 'sea' => 'Sea & islands', 'hotels' => 'Hotels & resorts', 'spa' => 'Spa & wellness', 'art' => 'Art', 'history' => 'History & heritage'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('default_experience', $preferences['default_experience']) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="settings-field">
                    <label for="default-trip-length">Usual trip length</label>
                    <select id="default-trip-length" name="default_trip_length" required>
                        @for ($days = 2; $days <= 14; $days++)
                            <option value="{{ $days }}" @selected((int) old('default_trip_length', $preferences['default_trip_length']) === $days)>{{ $days }} days</option>
                        @endfor
                    </select>
                </div>
                <div class="settings-field">
                    <label for="default-travelers">Usual group size</label>
                    <select id="default-travelers" name="default_travelers" required>
                        @for ($travelers = 1; $travelers <= 20; $travelers++)
                            <option value="{{ $travelers }}" @selected((int) old('default_travelers', $preferences['default_travelers']) === $travelers)>{{ $travelers }} {{ $travelers === 1 ? 'traveler' : 'travelers' }}</option>
                        @endfor
                    </select>
                </div>
                <div class="settings-field">
                    <label for="default-travel-style">Travel style</label>
                    <select id="default-travel-style" name="default_travel_style" required>
                        @foreach (['relaxed' => 'Relaxed', 'adventure' => 'Adventure', 'culture' => 'Culture'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('default_travel_style', $preferences['default_travel_style']) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="settings-save-row"><small>Your defaults apply to new plans. Saved trips stay as they are.</small><button class="settings-save-button" type="submit"><span aria-hidden="true">✓</span> Save settings</button></div>
        </form>

        <aside class="settings-aside">
            <section class="settings-aside-card"><h2>Profile & account</h2><p>Update the name and email shown on your TripPlan profile.</p><a href="{{ route('profile') }}">Open profile &rsaquo;</a></section>
            <section class="settings-aside-card"><h2>Saved trips</h2><p>Review your itineraries, budgets, and travel companions.</p><a href="{{ route('trips.index') }}">Go to My Trips &rsaquo;</a></section>
            <section class="settings-aside-card"><h2>Your defaults</h2><p>Personal preferences are saved to your account and follow you when you sign in.</p><span class="settings-default-badge">PRIVATE TO YOUR ACCOUNT</span></section>
        </aside>
    </div>
    @endif

    <form class="settings-card settings-password-card" method="POST" action="{{ route('settings.password.update') }}">
        @csrf
        @method('PATCH')
        <div class="settings-card-heading"><span class="settings-card-icon" aria-hidden="true">⌑</span><div><h2>Change password</h2><p>{{ auth()->user()->google_id ? 'Confirm your account email, then set a unique password for email sign-in.' : 'Enter your current password, then choose a new unique password for your account.' }}</p></div></div>
        <div class="settings-fields">
            @if (auth()->user()->google_id)
                <div class="settings-field"><label for="account_email">Confirm account email</label><input id="account_email" name="account_email" type="email" autocomplete="email" required></div>
            @else
                <div class="settings-field"><label for="current_password">Current password</label><div class="settings-password-wrap"><input id="current_password" name="current_password" type="password" autocomplete="current-password" required><button class="settings-password-toggle" type="button" data-password-toggle aria-label="Show current password" aria-pressed="false">Show</button></div></div>
            @endif
            <div class="settings-field"><label for="password">New password</label><div class="settings-password-wrap"><input id="password" name="password" type="password" autocomplete="new-password" required><button class="settings-password-toggle" type="button" data-password-toggle aria-label="Show new password" aria-pressed="false">Show</button></div></div>
            <div class="settings-field"><label for="password_confirmation">Confirm new password</label><div class="settings-password-wrap"><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required><button class="settings-password-toggle" type="button" data-password-toggle aria-label="Show password confirmation" aria-pressed="false">Show</button></div></div>
        </div>
        <div class="settings-save-row"><small>12+ characters with upper and lowercase, a number, and a symbol.</small><button class="settings-save-button" type="submit">Update password</button></div>
    </form>

    <section class="settings-card settings-danger-card">
        <div class="settings-card-heading"><span class="settings-card-icon" aria-hidden="true">!</span><div><h2>Account status</h2><p>You can pause or close this account. Deleted accounts can be restored by an Admin.</p></div></div>
        <div class="settings-danger-actions">
            <form class="settings-danger-action" method="POST" action="{{ route('account.deactivate') }}" onsubmit="return confirm('Deactivate your account? You will be logged out and need an Admin to reactivate it.')">
                @csrf @method('PATCH')
                <h3>Deactivate account</h3><p>Temporarily block sign-in. Your trips and account data stay saved.</p>
                @if (auth()->user()->google_id)<input type="email" name="account_email" autocomplete="email" placeholder="Confirm account email" required aria-label="Account email to deactivate account">@else<div class="settings-password-wrap"><input type="password" name="password" autocomplete="current-password" placeholder="Confirm current password" required aria-label="Current password to deactivate account"><button class="settings-password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>@endif
                <button type="submit">Deactivate my account</button>
            </form>
            <form class="settings-danger-action" method="POST" action="{{ route('account.destroy') }}" onsubmit="return confirm('Delete this account from active use? Its data will be kept so an Admin can restore it.')">
                @csrf @method('DELETE')
                <h3>Delete account</h3><p>Remove this account from active use. PostgreSQL data is retained and restorable by an Admin.</p>
                @if (auth()->user()->google_id)<input type="email" name="account_email" autocomplete="email" placeholder="Confirm account email" required aria-label="Account email to delete account">@else<div class="settings-password-wrap"><input type="password" name="password" autocomplete="current-password" placeholder="Confirm current password" required aria-label="Current password to delete account"><button class="settings-password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>@endif
                <button type="submit">Delete my account</button>
            </form>
        </div>
    </section>
</section>
@endsection
