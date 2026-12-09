@extends('layouts.panel')

@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Today's Orders</p>
                <span class="rounded-lg bg-purple-50 p-2 text-purple-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $todayOrders }}</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Today's Sales</p>
                <span class="rounded-lg bg-green-50 p-2 text-green-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ peso($todaySales) }}</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                <span class="rounded-lg bg-yellow-50 p-2 text-yellow-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $pendingOrders }}</p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Customers</p>
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $customers }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl bg-white p-6 shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Sales — Last 7 Days</h2>
                <span class="text-sm text-gray-400">Paid orders</span>
            </div>
            <div class="mt-6 flex h-48 items-end justify-between gap-3">
                @foreach ($salesTrend as $day)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <span class="text-xs font-semibold text-gray-500">{{ peso($day['total']) }}</span>
                        <div class="flex w-full items-end justify-center" style="height: 120px;">
                            <div class="w-full max-w-[2.5rem] rounded-t-lg bg-gradient-to-t from-violet-600 to-fuchsia-400"
                                 style="height: {{ max(4, ($day['total'] / $maxTrend) * 100) }}%"></div>
                        </div>
                        <span class="text-xs font-medium text-gray-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">Orders by Status</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($statusBreakdown as $status => $total)
                    <li class="flex items-center justify-between">
                        <x-status-badge :status="$status" />
                        <span class="text-sm font-bold text-gray-900">{{ $total }}</span>
                    </li>
                @endforeach
                @if ($statusBreakdown->isEmpty())
                    <li class="text-sm text-gray-500">No orders yet.</li>
                @endif
            </ul>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Order</th>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-gray-900 hover:text-purple-600">{{ $order->order_number }}</a>
                                    <p class="text-xs text-gray-400">{{ $order->placed_at?->format('M j, g:i A') }}</p>
                                </td>
                                <td class="px-6 py-3 text-gray-600">{{ $order->user->name }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                                <td class="px-6 py-3 text-right font-semibold text-gray-900">{{ peso($order->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">Top Selling Items</h2>
            <ul class="mt-4 space-y-4">
                @forelse ($topItems as $index => $item)
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-sm font-bold text-purple-600">{{ $index + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ $item->name }}</p>
                            <p class="text-xs text-gray-400">{{ $item->qty }} sold &middot; {{ peso($item->sales) }}</p>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-gray-500">No completed orders yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
