@extends('layouts.site')

@section('title', 'Checkout · FoodieGo')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Checkout</h1>
            <p class="mt-1 text-sm text-gray-500">Confirm your delivery details and place your order.</p>
        </div>
        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">&larr; Back to cart</a>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900">Delivery Details</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label for="delivery_address" class="block text-sm font-semibold text-gray-700">Delivery address</label>
                        <textarea id="delivery_address" name="delivery_address" rows="3" required
                                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                                  placeholder="House number, street, barangay, city">{{ old('delivery_address', $user->address) }}</textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact_phone" class="block text-sm font-semibold text-gray-700">Contact number</label>
                            <input id="contact_phone" type="text" name="contact_phone" required
                                   value="{{ old('contact_phone', $user->phone) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                                   placeholder="09XX XXX XXXX">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Customer</label>
                            <div class="mt-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-600">
                                {{ $user->name }} &middot; {{ $user->email }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700">Order notes <span class="font-normal text-gray-400">(optional)</span></label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500"
                                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                                  placeholder="Landmarks, gate code, or special requests">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900">Payment Method</h2>
                <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border-2 border-purple-500 bg-purple-50 p-4">
                    <input type="radio" name="payment_method" value="cod" checked class="mt-1 text-purple-600 focus:ring-purple-500">
                    <span>
                        <span class="block font-semibold text-gray-900">Cash on Delivery</span>
                        <span class="block text-sm text-gray-500">Pay the rider in cash when your order arrives.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="sticky top-24 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900">Your Order</h2>

                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($items as $item)
                        <li class="flex items-start justify-between gap-3 py-2.5 text-sm">
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->menuItem->name }}</p>
                                <p class="text-xs text-gray-500">Qty {{ $item->quantity }} &times; {{ peso($item->menuItem->price) }}</p>
                            </div>
                            <span class="font-semibold text-gray-900">{{ peso($item->menuItem->price * $item->quantity) }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-4 space-y-2 border-t border-gray-100 pt-4 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <dt>Subtotal</dt>
                        <dd class="font-medium text-gray-900">{{ peso($subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <dt>Delivery fee</dt>
                        <dd class="font-medium text-gray-900">{{ peso($deliveryFee) }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 text-base">
                        <dt class="font-bold text-gray-900">Total</dt>
                        <dd class="font-extrabold text-purple-600">{{ peso($total) }}</dd>
                    </div>
                </dl>

                <button type="submit" class="mt-5 w-full rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-purple-700">
                    Place Order (COD)
                </button>
                <p class="mt-3 text-center text-xs text-gray-400">You can cancel while the order is pending or confirmed.</p>
            </div>
        </div>
    </form>
@endsection
