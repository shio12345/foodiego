@extends('layouts.site')

@section('title', 'Order '.$order->order_number.' · FoodieGo')

@section('content')
    <nav class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('orders.index') }}" class="hover:text-purple-600">My Orders</a>
        <span>/</span>
        <span class="text-gray-800">{{ $order->order_number }}</span>
    </nav>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold text-gray-900">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="mt-1 text-sm text-gray-500">Placed {{ $order->placed_at?->format('M j, Y g:i A') }}</p>
        </div>

        @if ($order->canBeCancelled())
            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                  onsubmit="return confirm('Cancel this order? This cannot be undone.');">
                @csrf
                <button type="submit" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Cancel order</button>
            </form>
        @endif
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="font-bold text-gray-900">Order Items</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-start justify-between gap-4 px-6 py-4">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                                <p class="text-sm text-gray-500">Qty {{ $item->quantity }} &times; {{ peso($item->unit_price) }}</p>
                                @if ($item->notes)
                                    <p class="mt-1 text-xs italic text-gray-400">{{ $item->notes }}</p>
                                @endif
                            </div>
                            <span class="font-bold text-gray-900">{{ peso($item->line_total) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="space-y-2 border-t border-gray-100 px-6 py-4 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-medium text-gray-900">{{ peso($order->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery fee</span>
                        <span class="font-medium text-gray-900">{{ peso($order->delivery_fee) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 text-base">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="font-extrabold text-purple-600">{{ peso($order->total) }}</span>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-400">Delivery</h3>
                    <p class="mt-2 text-sm font-medium text-gray-900">{{ $order->delivery_address }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $order->contact_phone }}</p>
                    @if ($order->delivery?->rider)
                        <p class="mt-3 text-sm text-gray-600">Rider: <span class="font-semibold">{{ $order->delivery->rider->name }}</span></p>
                    @endif
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-400">Payment</h3>
                    @php $payment = $order->payments->first(); @endphp
                    <p class="mt-2 text-sm font-medium text-gray-900">Cash on Delivery</p>
                    <p class="mt-1 text-sm text-gray-500">Amount: {{ peso($payment->amount ?? $order->total) }}</p>
                    <p class="mt-1 text-sm {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }}">
                        {{ $order->payment_status === 'paid' ? 'Paid' : 'To be paid on delivery' }}
                    </p>
                </div>
            </div>

            @if ($order->notes)
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-400">Order Notes</h3>
                    <p class="mt-2 text-sm text-gray-700">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-1">
            <div class="sticky top-24 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-900">Order Tracking</h2>
                <div class="mt-5">
                    <x-order-timeline :order="$order" />
                </div>
            </div>
        </div>
    </div>
@endsection
