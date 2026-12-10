@extends('layouts.auth')

@section('title', 'Log in')

@section('content')
    <h1>Welcome back</h1>
    <p class="subtitle">Log in to continue planning your next adventure.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required autofocus>

        <label for="password">Password</label>
        <div class="password-input-wrap"><input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>
        @if ((int) session('failed_login_attempts', 0) > 1)
            <p role="status" style="margin:8px 0 0;padding:10px 12px;border:1px solid #f0c5ca;border-radius:9px;color:#8b2936;background:#fff3f4;font-size:13px">Failed login attempts: {{ session('failed_login_attempts') }} of 5. {{ max(0, 5 - (int) session('failed_login_attempts')) }} attempts remaining before a one-week security lock.</p>
        @endif
        <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>

        <label style="display:flex;align-items:center;gap:8px;font-weight:400">
            <input type="checkbox" name="remember" value="1" style="width:auto"> Remember me
        </label>

        <button class="primary-button" type="submit">Log in</button>
    </form>

    <a class="secondary-button" href="{{ route('auth.google.redirect') }}"><strong aria-hidden="true">G</strong> Continue with Google</a>

    <p class="auth-link">New to TripPlan? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
