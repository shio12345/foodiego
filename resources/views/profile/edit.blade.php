@extends('layouts.site')

@section('title', 'Profile · FoodieGo')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Profile</h1>
            <p class="page-subtitle">Manage your account information and password.</p>
        </div>
        <a class="btn btn--secondary btn--sm" href="{{ route('home') }}">&larr; Back to menu</a>
    </div>

    <div class="stack">
        <div class="card form-card">
            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card form-card">
            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card form-card">
            <div class="card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
