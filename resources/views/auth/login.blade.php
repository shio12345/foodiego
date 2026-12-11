@extends('layouts.guest')

@section('title', 'Log in · FoodieGo')
@section('auth_title', 'Welcome back')
@section('auth_subtitle', 'Sign in to place orders and track your deliveries.')

@section('content')
    @if (session('status'))
        <div class="alert alert--success" role="status">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input class="form-input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input class="form-input" id="password" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-row">
            <label class="form-check" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-muted" href="{{ route('password.request') }}">Forgot your password?</a>
            @endif
        </div>

        <button class="btn btn--block auth-submit" type="submit">Log in</button>
    </form>

    <div class="auth-switch">
        New to FoodieGo? <a href="{{ route('register') }}">Create an account</a>
    </div>
@endsection
