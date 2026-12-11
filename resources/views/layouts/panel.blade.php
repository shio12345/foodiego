<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; FoodieGo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $user = auth()->user();
        $links = [];

        if ($user->isAdmin()) {
            $links = [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Orders', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*'],
                ['label' => 'Menu Items', 'route' => 'admin.menu-items.index', 'active' => 'admin.menu-items.*'],
                ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*'],
                ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Payments', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*'],
                ['label' => 'Reports', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*'],
                ['label' => 'Kitchen View', 'route' => 'kitchen.index', 'active' => 'kitchen.*'],
                ['label' => 'Rider View', 'route' => 'rider.index', 'active' => 'rider.*'],
            ];
        } elseif ($user->isKitchen()) {
            $links = [
                ['label' => 'Kitchen Queue', 'route' => 'kitchen.index', 'active' => 'kitchen.*'],
            ];
        } elseif ($user->isRider()) {
            $links = [
                ['label' => 'Deliveries', 'route' => 'rider.index', 'active' => 'rider.*'],
            ];
        }
    @endphp

    <div class="panel">
        <div class="panel__shell">
            <aside class="panel__sidebar">
                <div class="panel__brand">
                    <span class="brand__mark">FG</span>
                    <span class="panel__brand-text">
                        <span class="panel__brand-name">Foodie<span>Go</span></span>
                        <span class="panel__brand-tag">Management</span>
                    </span>
                </div>

                <nav class="panel__nav" aria-label="Management navigation">
                    @foreach ($links as $link)
                        <a class="panel__nav-link {{ request()->routeIs($link['active']) ? 'is-active' : '' }}" href="{{ route($link['route']) }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="panel__sidebar-foot">
                    <a class="panel__store-link" href="{{ route('home') }}">View Storefront</a>
                    <div class="panel__account">
                        <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div class="panel__account-info">
                            <p class="panel__account-name">{{ $user->name }}</p>
                            <p class="panel__account-role">{{ $user->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="panel__logout" type="submit" title="Log out" aria-label="Log out">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="panel__main">
                <header class="panel__topbar">
                    <div class="panel__topbar-left">
                        <button class="btn btn--icon panel__menu-toggle" type="button" data-drawer-target="panel-drawer" aria-label="Open navigation">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="panel__mobile-brand">
                            <span class="brand__mark">FG</span>
                        </span>
                        <h1 class="panel__heading">@yield('heading', 'Dashboard')</h1>
                    </div>

                    <div class="panel__topbar-actions">
                        <a class="btn btn--secondary btn--sm" href="{{ route('home') }}">Storefront</a>
                        <span class="panel__user-name">{{ $user->name }}</span>
                    </div>
                </header>

                <main class="panel__content">
                    <x-alert />
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <div class="drawer-backdrop" data-drawer-backdrop="panel-drawer" hidden></div>
    <aside class="drawer" id="panel-drawer" data-drawer aria-hidden="true" aria-label="Management navigation">
        <div class="drawer__head">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__mark">FG</span>
                <span class="brand__text">Foodie<span>Go</span></span>
            </a>
            <button class="btn btn--icon" type="button" data-drawer-close aria-label="Close navigation">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav class="drawer__nav">
            <span class="drawer__label">{{ $user->role }}</span>
            @foreach ($links as $link)
                <a class="drawer__link {{ request()->routeIs($link['active']) ? 'is-active' : '' }}" href="{{ route($link['route']) }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <span class="drawer__label">Account</span>
            <a class="drawer__link" href="{{ route('home') }}">View Storefront</a>
            <a class="drawer__link" href="{{ route('profile.edit') }}">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="drawer__link" type="submit">Log out</button>
            </form>
        </nav>
    </aside>
</body>
</html>
