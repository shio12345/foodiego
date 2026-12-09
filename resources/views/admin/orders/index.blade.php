@extends('layouts.panel')

@section('title', 'Orders')
@section('heading', 'Orders')

@section('content')
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col gap-2 sm:flex-row">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search order number or customer"
               class="w-full rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500 sm:w-72">
        <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
            <option value="">All statuses</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Filter</button>
        @if ($search !== '' || $status)
            <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        @endif
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Items</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Payment</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">
                                <p class="font-semibold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-400">{{ $order->placed_at?->format('M j, Y g:i A') }}</p>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $order->user->name }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $order->items_count }}</td>
                            <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                            <td class="px-6 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $order->payment_status === 'paid' ? 'Paid' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right font-semibold text-gray-900">{{ peso($order->total) }}</td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-gray-500">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
