@extends('layouts.site')

@section('title', $item->name.' · FoodieGo')

@section('content')
    <nav class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-purple-600">Menu</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $item->category_id]) }}" class="hover:text-purple-600">{{ $item->category->name }}</a>
        <span>/</span>
        <span class="text-gray-800">{{ $item->name }}</span>
    </nav>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
            <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="aspect-[4/3] w-full object-cover">
        </div>

        <div class="flex flex-col">
            <span class="w-fit rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-purple-600">{{ $item->category->name }}</span>
            <h1 class="mt-3 text-3xl font-extrabold text-gray-900">{{ $item->name }}</h1>
            <p class="mt-2 text-3xl font-extrabold text-purple-600">{{ peso($item->price) }}</p>
            <p class="mt-4 text-gray-600">{{ $item->description }}</p>

            <div class="mt-5 flex flex-wrap gap-3 text-sm text-gray-500">
                <span class="rounded-lg bg-gray-100 px-3 py-1.5">Prep time: {{ $item->prep_time }} min</span>
                <span class="rounded-lg {{ $item->is_available ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }} px-3 py-1.5">
                    {{ $item->is_available ? 'Available now' : 'Currently unavailable' }}
                </span>
            </div>

            @if ($item->is_available)
                @auth
                    @if (auth()->user()->isCustomer())
                        <form method="POST" action="{{ route('cart.store', $item) }}" class="mt-8 space-y-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                            @csrf
                            <div class="flex items-center gap-4">
                                <label for="quantity" class="text-sm font-semibold text-gray-700">Quantity</label>
                                <input id="quantity" type="number" name="quantity" value="1" min="1" max="20"
                                       class="w-24 rounded-lg border-gray-300 text-center focus:border-purple-500 focus:ring-purple-500">
                            </div>
                            <div>
                                <label for="notes" class="text-sm font-semibold text-gray-700">Special instructions</label>
                                <textarea id="notes" name="notes" rows="2" maxlength="255"
                                          placeholder="e.g. less spicy, no onions"
                                          class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-purple-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-purple-700">
                                Add to Cart — {{ peso($item->price) }}
                            </button>
                        </form>
                    @else
                        <div class="mt-8 rounded-2xl border border-gray-100 bg-white p-5 text-sm text-gray-500 shadow-sm">
                            Staff accounts cannot place customer orders.
                        </div>
                    @endif
                @else
                    <div class="mt-8 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-600">Log in to add this dish to your cart and start ordering.</p>
                        <div class="mt-3 flex gap-3">
                            <a href="{{ route('login') }}" class="rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Log in</a>
                            <a href="{{ route('register') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Sign up</a>
                        </div>
                    </div>
                @endauth
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="mb-4 text-xl font-extrabold text-gray-900">You might also like</h2>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $relatedItem)
                    <x-menu-card :item="$relatedItem" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
