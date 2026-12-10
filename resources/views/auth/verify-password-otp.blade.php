@extends('layouts.auth')
@section('title', 'Verify reset code')
@section('content')
<h1>Enter your code</h1>
<p class="subtitle">Enter the six-digit code sent to <strong>{{ $email }}</strong>. It expires in 10 minutes.</p>
<form method="POST" action="{{ route('password.otp.verify') }}">
    @csrf
    <label for="code">6-digit code</label>
    <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" placeholder="000000" required autofocus>
    @error('code')<p class="field-error" role="alert">{{ $message }}</p>@enderror
    <button class="primary-button" type="submit">Verify code</button>
</form>
<p class="auth-link"><a href="{{ route('password.request') }}">Request a new code</a></p>
@endsection
