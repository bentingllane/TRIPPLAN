@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
<h1>Reset your password</h1>
<p class="subtitle">Enter the Gmail address for your TripPlan account. We’ll send a six-digit verification code.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <label for="email">Email address</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required autofocus>
    @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
    <button class="primary-button" type="submit">Send OTP code</button>
</form>
<p class="auth-link"><a href="{{ route('login') }}">Cancel and return to Login</a></p>
@endsection
