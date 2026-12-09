@extends('layouts.panel')

@section('title', 'Reports')
@section('heading', 'Sales Reports')

@section('content')
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
        <div>
            <label for="from" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">From</label>
            <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}"
                   class="mt-1 rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div>
            <label for="to" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">To</label>
            <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}"
                   class="mt-1 rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
        </div>
        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Generate</button>
    </form>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Orders</p>
            <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $totalOrders }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Completed Orders</p>
            <p class="mt-1 text-3xl font-extrabold text-green-600">{{ $completedOrders }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Gross Sales</p>
            <p class="mt-1 text-3xl font-extrabold text-purple-600">{{ peso($grossSales) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Avg. Order Value</p>
            <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ peso($averageOrder) }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="font-bold text-gray-900">Orders by Status</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse ($statusBreakdown as $status => $total)
                    <li class="flex items-center justify-between px-6 py-3">
                        <x-status-badge :status="$status" />
                        <span class="font-bold text-gray-900">{{ $total }}</span>
                    </li>
                @empty
                    <li class="px-6 py-6 text-sm text-gray-500">No orders in this period.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-2xl bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="font-bold text-gray-900">Top Selling Items</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse ($topItems as $item)
                    <li class="flex items-center justify-between px-6 py-3 text-sm">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                            <p class="text-xs text-gray-400">{{ $item->qty }} sold</p>
                        </div>
                        <span class="font-semibold text-gray-900">{{ peso($item->sales) }}</span>
                    </li>
                @empty
                    <li class="px-6 py-6 text-sm text-gray-500">No completed orders in this period.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="font-bold text-gray-900">Daily Sales</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Orders</th>
                        <th class="px-6 py-3 text-right">Sales</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($daily as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-900">{{ \Illuminate\Support\Carbon::parse($row->day)->format('M j, Y') }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $row->orders }}</td>
                            <td class="px-6 py-3 text-right font-semibold text-gray-900">{{ peso($row->sales) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">No sales in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
