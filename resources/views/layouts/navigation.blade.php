<nav class="border-b border-gray-100 bg-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-sm font-black text-white">FG</span>
                <span class="text-xl font-extrabold text-gray-900">Foodie<span class="text-purple-600">Go</span></span>
            </a>

            <div class="hidden items-center gap-5 sm:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-purple-600">Storefront</a>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-purple-600">Dashboard</a>
            </div>
        </div>

        <details class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-600">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
            </summary>
            <div class="absolute right-0 z-50 mt-2 w-56 rounded-xl border border-gray-100 bg-white p-1.5 shadow-lg">
                <div class="px-3 py-2">
                    <p class="truncate text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
                </div>
                <div class="my-1 border-t border-gray-100"></div>
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Log out</button>
                </form>
            </div>
        </details>
    </div>
</nav>
