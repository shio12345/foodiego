@extends('layouts.site')

@section('title', 'Your Cart · FoodieGo')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Your Cart</h1>
            <p class="mt-1 text-sm text-gray-500">Review your dishes before checking out.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">&larr; Continue shopping</a>
    </div>

    @if ($items->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
            <p class="text-lg font-semibold text-gray-700">Your cart is empty</p>
            <p class="mt-1 text-sm text-gray-500">Add some delicious dishes from the menu to get started.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Browse Menu</a>
        </div>
    @else
        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                @foreach ($items as $item)
                    <div class="flex flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                        <img src="{{ $item->menuItem->imageUrl() }}" alt="{{ $item->menuItem->name }}"
                             class="h-24 w-full rounded-xl object-cover sm:w-28">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <a href="{{ route('menu.show', $item->menuItem) }}" class="font-semibold text-gray-900 hover:text-purple-600">{{ $item->menuItem->name }}</a>
                                    <p class="text-sm text-gray-500">{{ peso($item->menuItem->price) }} each</p>
                                    @if ($item->notes)
                                        <p class="mt-1 text-xs italic text-gray-400">Note: {{ $item->notes }}</p>
                                    @endif
                                </div>
                                <p class="whitespace-nowrap font-bold text-gray-900">{{ peso($item->menuItem->price * $item->quantity) }}</p>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20"
                                           class="w-16 rounded-lg border-gray-300 py-1.5 text-center text-sm focus:border-purple-500 focus:ring-purple-500">
                                    <button type="submit" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Update</button>
                                </form>

                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-gray-500 hover:text-red-600">Clear cart</button>
                </form>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900">Order Summary</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-gray-900">{{ peso($subtotal) }}</dd>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <dt>Delivery fee</dt>
                            <dd class="font-medium text-gray-900">{{ peso($deliveryFee) }}</dd>
                        </div>
                        <div class="border-t border-gray-100 pt-3">
                            <div class="flex justify-between text-base">
                                <dt class="font-bold text-gray-900">Total</dt>
                                <dd class="font-extrabold text-purple-600">{{ peso($total) }}</dd>
                            </div>
                        </div>
                    </dl>

                    <a href="{{ route('checkout.create') }}" class="mt-5 block rounded-xl bg-purple-600 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-purple-700">
                        Proceed to Checkout
                    </a>
                    <p class="mt-3 text-center text-xs text-gray-400">Payment: Cash on Delivery</p>
                </div>
            </div>
        </div>
    @endif
@endsection
