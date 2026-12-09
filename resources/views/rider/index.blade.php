@extends('layouts.panel')

@section('title', 'Deliveries')
@section('heading', 'Deliveries')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Available for Pickup</p>
            <p class="mt-1 text-3xl font-extrabold text-purple-600">{{ $available->count() }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Active Deliveries</p>
            <p class="mt-1 text-3xl font-extrabold text-indigo-600">{{ $active->count() }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Completed Today</p>
            <p class="mt-1 text-3xl font-extrabold text-green-600">{{ $completedToday }}</p>
        </div>
    </div>

    <section class="mt-8">
        <h2 class="text-lg font-bold text-gray-900">Active Deliveries</h2>
        @if ($active->isEmpty())
            <p class="mt-3 rounded-2xl border border-dashed border-gray-300 bg-white p-6 text-sm text-gray-500">You have no active deliveries. Claim an order below to start.</p>
        @else
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($active as $order)
                    <div class="rounded-2xl border border-indigo-100 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2 border-b border-gray-100 p-4">
                            <div>
                                <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">Picked up {{ $order->delivery?->picked_up_at?->diffForHumans() }}</p>
                            </div>
                            <x-status-badge :status="$order->status" />
                        </div>
                        <div class="space-y-2 p-4 text-sm">
                            <p class="font-semibold text-gray-800">{{ $order->user->name }}</p>
                            <p class="text-gray-600">{{ $order->delivery_address }}</p>
                            <p class="text-gray-600">{{ $order->contact_phone }}</p>
                            <p class="text-xs text-gray-400">{{ $order->items->sum('quantity') }} items &middot; Collect {{ peso($order->total) }}</p>
                        </div>
                        <div class="border-t border-gray-100 p-4">
                            <form method="POST" action="{{ route('rider.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="delivered">
                                <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Mark as Delivered</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-8">
        <h2 class="text-lg font-bold text-gray-900">Available for Pickup</h2>
        @if ($available->isEmpty())
            <p class="mt-3 rounded-2xl border border-dashed border-gray-300 bg-white p-6 text-sm text-gray-500">No orders are ready for pickup right now.</p>
        @else
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($available as $order)
                    <div class="flex flex-col rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2 border-b border-gray-100 p-4">
                            <div>
                                <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">Ready {{ $order->updated_at->diffForHumans() }}</p>
                            </div>
                            <x-status-badge :status="$order->status" />
                        </div>
                        <div class="flex-1 space-y-2 p-4 text-sm">
                            <p class="text-gray-600">{{ $order->delivery_address }}</p>
                            <p class="text-gray-600">{{ $order->contact_phone }}</p>
                            <p class="text-xs text-gray-400">{{ $order->items->sum('quantity') }} items &middot; Collect {{ peso($order->total) }}</p>
                        </div>
                        <div class="border-t border-gray-100 p-4">
                            <form method="POST" action="{{ route('rider.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="out_for_delivery">
                                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Claim &amp; Start Delivery</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
