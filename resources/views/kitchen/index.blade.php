@extends('layouts.panel')

@section('title', 'Kitchen Queue')
@section('heading', 'Kitchen Queue')

@section('content')
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">New (Confirmed)</p>
            <p class="mt-1 text-3xl font-extrabold text-blue-600">{{ $counts[\App\Models\Order::STATUS_CONFIRMED] ?? 0 }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Preparing</p>
            <p class="mt-1 text-3xl font-extrabold text-fuchsia-600">{{ $counts[\App\Models\Order::STATUS_PREPARING] ?? 0 }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Ready for Pickup</p>
            <p class="mt-1 text-3xl font-extrabold text-purple-600">{{ $counts[\App\Models\Order::STATUS_READY] ?? 0 }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Delivered Today</p>
            <p class="mt-1 text-3xl font-extrabold text-green-600">{{ $deliveredToday }}</p>
        </div>
    </div>

    <div class="mt-6">
        <h2 class="text-lg font-bold text-gray-900">Active Orders</h2>

        @if ($orders->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-lg font-semibold text-gray-700">All caught up!</p>
                <p class="mt-1 text-sm text-gray-500">There are no orders waiting in the kitchen right now.</p>
            </div>
        @else
            <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($orders as $order)
                    <div class="flex flex-col rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2 border-b border-gray-100 p-4">
                            <div>
                                <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">{{ $order->placed_at?->diffForHumans() }}</p>
                            </div>
                            <x-status-badge :status="$order->status" />
                        </div>

                        <div class="flex-1 p-4">
                            <p class="text-sm font-semibold text-gray-700">{{ $order->user->name }}</p>
                            <ul class="mt-2 space-y-1.5">
                                @foreach ($order->items as $item)
                                    <li class="flex items-start justify-between gap-2 text-sm">
                                        <span class="text-gray-700"><span class="font-bold text-purple-600">{{ $item->quantity }}&times;</span> {{ $item->name }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($order->notes)
                                <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">Note: {{ $order->notes }}</p>
                            @endif
                        </div>

                        <div class="border-t border-gray-100 p-4">
                            @if ($order->status === \App\Models\Order::STATUS_CONFIRMED)
                                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="preparing">
                                    <button type="submit" class="w-full rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Start Preparing</button>
                                </form>
                            @elseif ($order->status === \App\Models\Order::STATUS_PREPARING)
                                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ready">
                                    <button type="submit" class="w-full rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Mark Ready for Pickup</button>
                                </form>
                            @else
                                <p class="text-center text-sm font-medium text-gray-400">Waiting for rider pickup</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
