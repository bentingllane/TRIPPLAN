@extends('layouts.auth')

@section('title', 'Password recovery demo')

@section('content')
<h1>Reset your password</h1>
<p class="subtitle">Password recovery preview</p>
<form id="password-demo-form">
    <label for="reset-email">Email address</label>
    <input id="reset-email" type="email" placeholder="you@example.com" autocomplete="email" required>
    <button class="primary-button" type="submit">Continue (demo only)</button>
</form>
<p class="demo-note" id="reset-message" role="status">No password-reset email is sent by this demo.</p>
<p class="auth-link"><a href="{{ route('login') }}">Cancel and return to Login</a></p>
@endsection

@push('scripts')
<script>
    document.getElementById('password-demo-form').addEventListener('submit', (event) => {
        event.preventDefault();
        document.getElementById('reset-message').textContent = 'This is a demo screen. No password-reset email was sent.';
    });
</script>
@endpush
