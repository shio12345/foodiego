@extends('layouts.panel')

@section('title', 'Order '.$order->order_number)
@section('heading', 'Order Details')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-2xl font-extrabold text-gray-900">{{ $order->order_number }}</h2>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="mt-1 text-sm text-gray-500">Placed {{ $order->placed_at?->format('M j, Y g:i A') }} by {{ $order->user->name }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">&larr; Back to orders</a>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-2xl bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="font-bold text-gray-900">Items</h3>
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
                    <div class="flex justify-between text-gray-600"><span>Subtotal</span><span class="font-medium text-gray-900">{{ peso($order->subtotal) }}</span></div>
                    <div class="flex justify-between text-gray-600"><span>Delivery fee</span><span class="font-medium text-gray-900">{{ peso($order->delivery_fee) }}</span></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 text-base"><span class="font-bold text-gray-900">Total</span><span class="font-extrabold text-purple-600">{{ peso($order->total) }}</span></div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-400">Customer &amp; Delivery</h3>
                    <p class="mt-2 font-semibold text-gray-900">{{ $order->user->name }}</p>
                    <p class="mt-1 text-sm text-gray-600">{{ $order->delivery_address }}</p>
                    <p class="mt-1 text-sm text-gray-600">{{ $order->contact_phone }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $order->user->email }}</p>
                    @if ($order->notes)
                        <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">Note: {{ $order->notes }}</p>
                    @endif
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-400">Payment &amp; Delivery Status</h3>
                    @php $payment = $order->payments->first(); @endphp
                    <p class="mt-2 text-sm text-gray-700">Method: <span class="font-semibold">Cash on Delivery</span></p>
                    <p class="mt-1 text-sm text-gray-700">Amount: <span class="font-semibold">{{ peso($payment->amount ?? $order->total) }}</span></p>
                    <p class="mt-1 text-sm {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }}">
                        {{ $order->payment_status === 'paid' ? 'Paid' : 'Pending payment' }}
                    </p>
                    @if ($order->delivery)
                        <div class="mt-3 border-t border-gray-100 pt-3 text-sm text-gray-600">
                            <p>Rider: <span class="font-semibold">{{ $order->delivery->rider?->name ?? 'Unassigned' }}</span></p>
                            <p>Assigned: {{ $order->delivery->assigned_at?->format('M j, g:i A') ?? '—' }}</p>
                            <p>Picked up: {{ $order->delivery->picked_up_at?->format('M j, g:i A') ?? '—' }}</p>
                            <p>Delivered: {{ $order->delivery->delivered_at?->format('M j, g:i A') ?? '—' }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <h3 class="font-bold text-gray-900">Update Status</h3>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-3 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">New status</label>
                        <select id="status" name="status" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="rider_id" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Assign rider (optional)</label>
                        <select id="rider_id" name="rider_id" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
                            <option value="">Keep current rider</option>
                            @foreach ($riders as $rider)
                                <option value="{{ $rider->id }}" @selected($order->delivery?->rider_id === $rider->id)>{{ $rider->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="note" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Note (optional)</label>
                        <input id="note" type="text" name="note" maxlength="255" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Update Order</button>
                </form>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <h3 class="font-bold text-gray-900">Assign Rider</h3>
                <form method="POST" action="{{ route('admin.orders.assign-rider', $order) }}" class="mt-3 flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="rider_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
                        <option value="">Choose rider</option>
                        @foreach ($riders as $rider)
                            <option value="{{ $rider->id }}">{{ $rider->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="whitespace-nowrap rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Assign</button>
                </form>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <h3 class="font-bold text-gray-900">Tracking History</h3>
                <div class="mt-4">
                    <x-order-timeline :order="$order" />
                </div>
            </div>
        </div>
    </div>
@endsection
