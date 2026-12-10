@extends('layouts.auth')
@section('title', 'Choose a new password')
@section('content')
<h1>Choose a new password</h1>
<p class="subtitle">Create a strong password for your TripPlan account.</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="email">Email address</label>
    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required readonly>
    @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
    <label for="password">New password</label>
    <div class="password-input-wrap"><input id="password" type="password" name="password" autocomplete="new-password" minlength="12" maxlength="128" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>
    <p class="demo-note">At least 12 characters, with uppercase and lowercase letters, a number, and a symbol.</p>
    @error('password')<p class="field-error" role="alert">{{ $message }}</p>@enderror
    <label for="password_confirmation">Confirm new password</label>
    <div class="password-input-wrap"><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="128" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>
    <button class="primary-button" type="submit">Save new password</button>
</form>
<p class="auth-link"><a href="{{ route('password.request') }}">Request another code</a></p>
@endsection
