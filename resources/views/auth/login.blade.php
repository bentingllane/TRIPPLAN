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
        <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
        <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>

        <label style="display:flex;align-items:center;gap:8px;font-weight:400">
            <input type="checkbox" name="remember" value="1" style="width:auto"> Remember me
        </label>

        <button class="primary-button" type="submit">Log in</button>
    </form>

    <a class="secondary-button" href="{{ route('auth.google.redirect') }}"><strong aria-hidden="true">G</strong> Continue with Google</a>

    <p class="auth-link">New to TripPlan? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
