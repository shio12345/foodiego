<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · FoodieGo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 font-sans text-gray-800 antialiased">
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

    <div class="min-h-screen lg:flex">
        <aside class="hidden w-64 flex-col bg-gray-900 lg:flex">
            <div class="flex h-16 items-center gap-2 border-b border-white/10 px-5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-sm font-black text-white">FG</span>
                <div>
                    <p class="text-lg font-extrabold leading-none text-white">Foodie<span class="text-purple-400">Go</span></p>
                    <p class="text-[11px] uppercase tracking-wider text-gray-400">Management</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-3">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs($link['active']) ? 'bg-purple-600 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-3">
                <a href="{{ route('home') }}" class="mb-2 block rounded-lg px-3 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white">View Storefront</a>
                <div class="flex items-center gap-2 rounded-lg bg-white/5 px-3 py-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-600 text-sm font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="text-[11px] uppercase tracking-wide text-gray-400">{{ $user->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Log out" class="rounded p-1 text-gray-400 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-violet-600 to-fuchsia-500 text-xs font-black text-white">FG</span>
                    <span class="text-lg font-extrabold text-gray-900">Foodie<span class="text-purple-600">Go</span></span>
                </div>
                <div class="hidden lg:block">
                    <h1 class="text-lg font-bold text-gray-900">@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="hidden rounded-lg border border-gray-200 px-3 py-1.5 text-sm font-medium text-gray-600 hover:bg-gray-50 sm:block">Storefront</a>
                    <details class="relative lg:hidden">
                        <summary class="cursor-pointer list-none rounded-lg border border-gray-200 px-3 py-1.5 text-sm font-semibold text-gray-700">Menu</summary>
                        <div class="absolute right-0 z-50 mt-2 w-56 rounded-xl border border-gray-100 bg-white p-1.5 shadow-lg">
                            @foreach ($links as $link)
                                <a href="{{ route($link['route']) }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ $link['label'] }}</a>
                            @endforeach
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Log out</button>
                            </form>
                        </div>
                    </details>
                    <span class="hidden text-sm text-gray-500 sm:block">{{ $user->name }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
