@extends('layouts.auth')

@section('title', 'Google sign-in (demo)')

@section('content')
<h1>Sign in with Google</h1>
<p class="subtitle">Choose an account to continue (demo).</p>
<p class="demo-note" style="margin:0 0 14px;text-align:left">PROTOTYPE DEMO &mdash; no Google account access</p>
<div style="display:flex;align-items:center;gap:12px;padding:14px;border:1px solid #d8e2ec;border-radius:12px">
    <span style="display:grid;width:40px;height:40px;place-items:center;border-radius:50%;color:#0879df;background:#e8f3ff;font-weight:700">MC</span>
    <div><strong style="display:block;font-size:14px">Maya Chen</strong><span style="color:#718096;font-size:12px">maya.chen@email.com</span></div>
</div>
<button class="secondary-button" id="another-account" type="button">Use another account (demo)</button>
<div id="account-entry" hidden style="margin-top:12px">
    <label for="demo-email">Email address</label>
    <input id="demo-email" type="email" placeholder="you@example.com" autocomplete="email">
    <button class="primary-button" id="demo-continue" type="button">Continue (demo only)</button>
</div>
<p class="success-message" id="demo-message" role="status" hidden style="margin-top:14px">Google sign-in is a demo. Use your TripPlan email and password to log in.</p>
<a class="secondary-button" href="{{ route('login') }}">Cancel and return to Login</a>
<p class="demo-note">Google sign-in is not connected. Your Google account is not accessed.</p>
@endsection

@push('scripts')
<script>
    const accountEntry = document.getElementById('account-entry');
    const demoMessage = document.getElementById('demo-message');
    document.getElementById('another-account').addEventListener('click', () => {
        accountEntry.hidden = !accountEntry.hidden;
        if (!accountEntry.hidden) document.getElementById('demo-email').focus();
    });
    document.getElementById('demo-continue').addEventListener('click', () => { demoMessage.hidden = false; });
</script>
@endpush
