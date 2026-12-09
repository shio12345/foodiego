@extends('layouts.site')

@section('title', 'My Orders · FoodieGo')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">My Orders</h1>
            <p class="mt-1 text-sm text-gray-500">Track your orders and view your order history.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">&larr; Order again</a>
    </div>

    @if ($orders->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
            <p class="text-lg font-semibold text-gray-700">No orders yet</p>
            <p class="mt-1 text-sm text-gray-500">When you place an order, it will show up here.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Browse Menu</a>
        </div>
    @else
        <div class="mt-8 space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   class="block rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:border-purple-200 hover:shadow-md">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                                <x-status-badge :status="$order->status" />
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $order->placed_at?->format('M j, Y g:i A') }} &middot; {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-extrabold text-gray-900">{{ peso($order->total) }}</p>
                            <p class="text-xs uppercase tracking-wide text-gray-400">{{ $order->payment_status === 'paid' ? 'Paid' : 'COD pending' }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
