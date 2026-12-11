@extends('layouts.guest')

@section('title', 'Confirm password · FoodieGo')
@section('auth_title', 'Confirm your password')
@section('auth_subtitle', 'This is a secure area. Please confirm your password to continue.')

@section('content')
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input class="form-input" id="password" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn--block auth-submit" type="submit">Confirm</button>
    </form>
@endsection
