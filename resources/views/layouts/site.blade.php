<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodieGo — Order great food online')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased"
      x-data="{ sidebarOpen: false }"
      x-bind:class="{ 'overflow-hidden': sidebarOpen }"
      @keydown.escape.window="sidebarOpen = false">
    @php
        $cartCount = auth()->check() && auth()->user()->isCustomer()
            ? (int) \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity')
            : 0;
        $user = auth()->user();
    @endphp

    <header class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-1 sm:gap-2">
                <button type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 hover:text-purple-600"
                        @click="sidebarOpen = true"
                        aria-label="Open navigation"
                        aria-controls="site-sidebar"
                        :aria-expanded="sidebarOpen.toString()">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-sm font-black text-white shadow-sm">FG</span>
                    <span class="text-xl font-extrabold tracking-tight text-gray-900">Foodie<span class="text-purple-600">Go</span></span>
                </a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if ($user->isCustomer())
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 4.6A1 1 0 005.6 19H17"/></svg>
                            <span class="hidden sm:inline">Cart</span>
                            @if ($cartCount > 0)
                                <span class="absolute -right-2 -top-2 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-purple-600 px-1 text-xs font-bold text-white">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif

                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <span class="hidden max-w-[8rem] truncate sm:inline">{{ $user->name }}</span>
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 rounded-xl border border-gray-100 bg-white p-1.5 shadow-lg">
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                                <span class="mt-1 inline-block rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-gray-600">{{ $user->role }}</span>
                            </div>
                            <div class="my-1 border-t border-gray-100"></div>
                            @unless ($user->isCustomer())
                                <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Staff Dashboard</a>
                            @endunless
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Log out</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Sign up</a>
                @endauth
            </div>
        </div>
    </header>

    <div x-show="sidebarOpen"
         x-cloak
         class="fixed inset-0 z-50 bg-gray-900/50"
         x-transition.opacity
         @click="sidebarOpen = false"
         aria-hidden="true"></div>

    <aside id="site-sidebar"
           x-show="sidebarOpen"
           x-cloak
           role="dialog"
           aria-modal="true"
           aria-label="Navigation"
           class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[80%] flex-col bg-white shadow-xl"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full">
        <div class="flex h-16 items-center justify-between border-b border-gray-100 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2" @click="sidebarOpen = false">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-sm font-black text-white shadow-sm">FG</span>
                <span class="text-xl font-extrabold tracking-tight text-gray-900">Foodie<span class="text-purple-600">Go</span></span>
            </a>
            <button type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                    @click="sidebarOpen = false"
                    aria-label="Close navigation">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            <a href="{{ route('home') }}"
               @click="sidebarOpen = false"
               class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home', 'menu.*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                Menu
            </a>
            @auth
                @if ($user->isCustomer())
                    <a href="{{ route('orders.index') }}"
                       @click="sidebarOpen = false"
                       class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                        My Orders
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       @click="sidebarOpen = false"
                       class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                        Dashboard
                    </a>
                @endif
            @endauth
        </nav>
    </aside>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-alert />
        @yield('content')
    </main>

    <footer class="mt-12 border-t border-gray-100 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-6 text-sm text-gray-500 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} FoodieGo. Fresh food, fast delivery.</p>
            <p>Cash on Delivery &middot; {{ peso(config('foodiego.delivery_fee')) }} delivery fee</p>
        </div>
    </footer>
</body>
</html>
