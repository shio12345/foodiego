<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodieGo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-layout">
        <aside class="auth-hero">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__mark">FG</span>
                <span class="brand__text">Foodie<span>Go</span></span>
            </a>

            <div class="auth-hero__content">
                <p class="auth-hero__eyebrow">Filipino favorites, delivered</p>
                <h1 class="auth-hero__title">Great food,<br>delivered with a smile.</h1>
                <p class="auth-hero__text">Browse the menu, place your order, and follow it from the kitchen all the way to your door.</p>
                <ul class="auth-hero__features">
                    <li>Freshly prepared dishes every day</li>
                    <li>Live order tracking from kitchen to doorstep</li>
                    <li>Cash on Delivery or GCash payment</li>
                </ul>
            </div>

            <p class="auth-hero__foot">&copy; {{ date('Y') }} FoodieGo. All rights reserved.</p>
        </aside>

        <main class="auth-main">
            <div class="auth-card">
                <div class="auth-brand-mobile">
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand__mark">FG</span>
                        <span class="brand__text">Foodie<span>Go</span></span>
                    </a>
                </div>

                <div class="auth-card__head">
                    <h1 class="auth-title">@yield('auth_title', 'Welcome back')</h1>
                    <p class="auth-subtitle">@yield('auth_subtitle', 'Sign in to continue ordering.')</p>
                </div>

                <div class="auth-panel">
                    <x-alert />
                    @yield('content')
                </div>

                <div class="auth-switch">
                    <a href="{{ route('home') }}">&larr; Back to the menu</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
