<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodieGo — Order great food online')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $user = auth()->user();
        $cartCount = $user && $user->isCustomer()
            ? (int) \App\Models\CartItem::where('user_id', $user->id)->sum('quantity')
            : 0;
        $onMenu = request()->routeIs('home', 'menu.*');
    @endphp

    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="site">
        <header class="site-header">
            <div class="site-header__inner">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand__mark">FG</span>
                    <span class="brand__text">Foodie<span>Go</span></span>
                </a>

                <nav class="site-nav" aria-label="Main navigation">
                    <a class="site-nav__link {{ $onMenu ? 'is-active' : '' }}" href="{{ route('home') }}">Menu</a>
                    @auth
                        @if ($user->isCustomer())
                            <a class="site-nav__link {{ request()->routeIs('orders.*') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">My Orders</a>
                            <a class="site-nav__link {{ request()->routeIs('cart.*', 'checkout.*') ? 'is-active' : '' }}" href="{{ route('cart.index') }}">Cart</a>
                        @else
                            <a class="site-nav__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        @endif
                    @endauth
                </nav>

                <div class="site-actions">
                    <button class="btn btn--icon nav-toggle" type="button" data-drawer-target="site-drawer" aria-label="Open navigation">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    @auth
                        @if ($user->isCustomer())
                            <a class="cart-link" href="{{ route('cart.index') }}">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 4.6A1 1 0 005.6 19H17"/>
                                </svg>
                                <span>Cart</span>
                                @if ($cartCount > 0)
                                    <span class="cart-count">{{ $cartCount }}</span>
                                @endif
                            </a>
                        @endif

                        <details class="account">
                            <summary>
                                <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                <span>{{ $user->name }}</span>
                            </summary>
                            <div class="account__menu">
                                <div class="account__meta">
                                    <p class="account__name">{{ $user->name }}</p>
                                    <p class="account__email">{{ $user->email }}</p>
                                    <span class="account__role badge badge--muted">{{ $user->role }}</span>
                                </div>
                                <div class="divider"></div>
                                <a class="account__link" href="{{ route('profile.edit') }}">Profile</a>
                                @if ($user->isCustomer())
                                    <a class="account__link" href="{{ route('orders.index') }}">My Orders</a>
                                @else
                                    <a class="account__link" href="{{ route('dashboard') }}">Staff Dashboard</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="account__button account__button--danger" type="submit">Log out</button>
                                </form>
                            </div>
                        </details>
                    @else
                        <a class="btn btn--ghost btn--sm" href="{{ route('login') }}">Log in</a>
                        <a class="btn btn--sm" href="{{ route('register') }}">Sign up</a>
                    @endauth
                </div>
            </div>
        </header>

        <div class="drawer-backdrop" data-drawer-backdrop="site-drawer" hidden></div>
        <aside class="drawer" id="site-drawer" data-drawer aria-hidden="true" aria-label="Site navigation">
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
                <span class="drawer__label">Browse</span>
                <a class="drawer__link {{ $onMenu ? 'is-active' : '' }}" href="{{ route('home') }}">Menu</a>
                @auth
                    @if ($user->isCustomer())
                        <a class="drawer__link {{ request()->routeIs('cart.*', 'checkout.*') ? 'is-active' : '' }}" href="{{ route('cart.index') }}">Cart ({{ $cartCount }})</a>
                        <a class="drawer__link {{ request()->routeIs('orders.*') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">My Orders</a>
                        <span class="drawer__label">Account</span>
                        <a class="drawer__link" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="drawer__link" type="submit">Log out</button>
                        </form>
                    @else
                        <span class="drawer__label">Staff</span>
                        <a class="drawer__link" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="drawer__link" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="drawer__link" type="submit">Log out</button>
                        </form>
                    @endif
                @else
                    <span class="drawer__label">Account</span>
                    <a class="drawer__link" href="{{ route('login') }}">Log in</a>
                    <a class="drawer__link" href="{{ route('register') }}">Create an account</a>
                @endauth
            </nav>
        </aside>

        <main class="site-main" id="main-content">
            <div class="container page">
                <x-alert />
                @yield('content')
            </div>
        </main>

        <footer class="site-footer">
            <div class="site-footer__inner">
                <div>
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand__mark">FG</span>
                        <span class="brand__text">Foodie<span>Go</span></span>
                    </a>
                    <p class="site-footer__text">Freshly prepared Filipino favorites delivered to your door. Order online and pay with cash on delivery or GCash.</p>
                </div>

                <div>
                    <p class="footer-title">Explore</p>
                    <div class="footer-list">
                        <a href="{{ route('home') }}">Menu</a>
                        @auth
                            @if ($user->isCustomer())
                                <a href="{{ route('orders.index') }}">My Orders</a>
                                <a href="{{ route('cart.index') }}">Cart</a>
                            @else
                                <a href="{{ route('dashboard') }}">Staff Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}">Log in</a>
                            <a href="{{ route('register') }}">Create an account</a>
                        @endauth
                    </div>
                </div>

                <div>
                    <p class="footer-title">Contact</p>
                    <div class="footer-list">
                        <span>{{ config('foodiego.contact_address') }}</span>
                        <span>{{ config('foodiego.contact_phone') }}</span>
                        <a href="mailto:{{ config('foodiego.support_email') }}">{{ config('foodiego.support_email') }}</a>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                &copy; {{ date('Y') }} FoodieGo. Cash on Delivery &middot; GCash &middot; {{ peso(config('foodiego.delivery_fee')) }} delivery fee
            </div>
        </footer>
    </div>
</body>
</html>
