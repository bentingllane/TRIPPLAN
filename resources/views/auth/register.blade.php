@extends('layouts.auth')

@section('title', 'Create an account')

@section('content')
    <h1>Create your account</h1>
    <p class="subtitle">Create your account. An Admin will review it before you can log in.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required autofocus>

        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>

        <label for="password">Password</label>
        <div class="password-input-wrap"><input id="password" type="password" name="password" placeholder="12+ characters with upper, lower, number, symbol" autocomplete="new-password" @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>
        @error('password')
            <p id="password-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Confirm password</label>
        <div class="password-input-wrap"><input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter your password again" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>

        <button class="primary-button" type="submit">Create account</button>
    </form>

    <a class="secondary-button" href="{{ route('auth.google.redirect') }}"><strong aria-hidden="true">G</strong> Continue with Google</a>

    <p class="auth-link">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection
