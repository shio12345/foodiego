@extends('layouts.guest')

@section('title', 'Verify email · FoodieGo')
@section('auth_title', 'Verify your email')
@section('auth_subtitle', 'One more step before you can start ordering.')

@section('content')
    <p class="meta">Thanks for signing up! Click the link we emailed to you to verify your address. If you did not receive it, we can send another.</p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert--success mt-md" role="status">
            <p>A new verification link has been sent to your email address.</p>
        </div>
    @endif

    <div class="auth-actions">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn--block" type="submit">Resend verification email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn--ghost btn--block" type="submit">Log out</button>
        </form>
    </div>
@endsection
