@extends('layouts.site')

@section('title', 'FoodieGo — Order great food online')

@section('content')
    <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-500 px-6 py-12 text-white shadow-lg sm:px-10">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-widest text-purple-100">Now delivering in your area</p>
            <h1 class="mt-2 text-3xl font-extrabold leading-tight sm:text-4xl">Craving something good?<br>We've got you covered.</h1>
            <p class="mt-3 max-w-xl text-purple-50">Browse freshly prepared Filipino favorites, comfort food, and sweet treats. Order online and pay cash on delivery.</p>

            <form method="GET" action="{{ route('home') }}" class="mt-6 flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search dishes, e.g. carbonara"
                           class="w-full rounded-xl border-0 py-3 pl-10 pr-4 text-gray-800 shadow-sm focus:ring-2 focus:ring-white/70">
                </div>
                @if ($categoryId)
                    <input type="hidden" name="category" value="{{ $categoryId }}">
                @endif
                <button type="submit" class="rounded-xl bg-gray-900 px-6 py-3 text-sm font-semibold text-white hover:bg-gray-800">Search</button>
            </form>
        </div>
    </section>

    <div class="mt-8 flex flex-wrap items-center gap-2">
        <a href="{{ route('home', array_filter(['q' => $search])) }}"
           class="rounded-full px-4 py-2 text-sm font-semibold transition {{ ! $categoryId ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
            All
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('home', array_filter(['category' => $category->id, 'q' => $search])) }}"
               class="rounded-full px-4 py-2 text-sm font-semibold transition {{ (string) $categoryId === (string) $category->id ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($search !== '')
        <p class="mt-6 text-sm text-gray-500">Showing results for <span class="font-semibold text-gray-800">"{{ $search }}"</span></p>
    @endif

    @if ($categories->every(fn ($category) => $category->menuItems->isEmpty()))
        <div class="mt-10 rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
            <p class="text-lg font-semibold text-gray-700">No dishes found</p>
            <p class="mt-1 text-sm text-gray-500">Try a different search term or category.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Clear filters</a>
        </div>
    @else
        <div class="mt-8 space-y-12">
            @foreach ($categories as $category)
                @if ($category->menuItems->isNotEmpty())
                    <section>
                        <div class="mb-4 flex items-end justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-extrabold text-gray-900">{{ $category->name }}</h2>
                                @if ($category->description)
                                    <p class="mt-0.5 text-sm text-gray-500">{{ $category->description }}</p>
                                @endif
                            </div>
                            <span class="text-sm text-gray-400">{{ $category->menuItems->count() }} items</span>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($category->menuItems as $item)
                                <x-menu-card :item="$item" />
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @endif
@endsection
