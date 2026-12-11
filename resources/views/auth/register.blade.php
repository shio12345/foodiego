@extends('layouts.guest')

@section('title', 'Create an account · FoodieGo')
@section('auth_title', 'Create your account')
@section('auth_subtitle', 'Order your favorites and track every delivery.')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Full name</label>
            <input class="form-input" id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input class="form-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="phone">Mobile number</label>
            <input class="form-input" id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="09XX XXX XXXX" autocomplete="tel">
            <p class="form-hint">We use this to contact you about your delivery.</p>
            @error('phone')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input class="form-input" id="password" type="password" name="password" required autocomplete="new-password">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input class="form-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button class="btn btn--block auth-submit" type="submit">Create account</button>
    </form>

    <div class="auth-switch">
        Already registered? <a href="{{ route('login') }}">Log in</a>
    </div>
@endsection
