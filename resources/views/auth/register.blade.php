@extends('layouts.auth')

@section('title', 'Create an account')

@section('content')
    <h1>Create your account</h1>
    <p class="subtitle">Save your plans and get ready for your next adventure.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required autofocus>

        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required>

        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter your password again" autocomplete="new-password" required>

        <button class="primary-button" type="submit">Create account</button>
    </form>

    <a class="secondary-button" href="{{ route('auth.google.redirect') }}"><strong aria-hidden="true">G</strong> Continue with Google</a>

    <p class="auth-link">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection
