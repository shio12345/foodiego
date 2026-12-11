@extends('layouts.guest')

@section('title', 'Forgot password · FoodieGo')
@section('auth_title', 'Forgot your password?')
@section('auth_subtitle', 'Enter your email and we will send a reset link.')

@section('content')
    <p class="meta">Enter the email address you registered with. We will email you a link to choose a new password.</p>

    @if (session('status'))
        <div class="alert alert--success mt-md" role="status">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input class="form-input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn--block auth-submit" type="submit">Email password reset link</button>
    </form>

    <div class="auth-switch">
        Remembered it? <a href="{{ route('login') }}">Back to log in</a>
    </div>
@endsection
