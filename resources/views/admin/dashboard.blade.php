@extends('layouts.panel')

@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">A snapshot of today's store performance.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn--secondary btn--sm" href="{{ route('admin.reports.index') }}">Sales Reports</a>
            <a class="btn btn--sm" href="{{ route('admin.orders.index') }}">Manage Orders</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-card--accent">
            <p class="stat-card__label">Today's Orders</p>
            <p class="stat-card__value">{{ $todayOrders }}</p>
            <p class="stat-card__hint">Placed since midnight</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Today's Sales</p>
            <p class="stat-card__value">{{ peso($todaySales) }}</p>
            <p class="stat-card__hint">Paid orders only</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Pending Orders</p>
            <p class="stat-card__value">{{ $pendingOrders }}</p>
            <p class="stat-card__hint">Awaiting confirmation</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Customers</p>
            <p class="stat-card__value">{{ $customers }}</p>
            <p class="stat-card__hint">Registered accounts</p>
        </div>
    </div>

    <div class="stats-grid mt-md">
        <div class="stat-card">
            <p class="stat-card__label">All Orders</p>
            <p class="stat-card__value">{{ $totalOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Completed Orders</p>
            <p class="stat-card__value">{{ $completedOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Total Sales</p>
            <p class="stat-card__value">{{ peso($totalSales) }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Menu Items</p>
            <p class="stat-card__value">{{ $activeItems }}<span class="meta"> / {{ $totalItems }} available</span></p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-stack">
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Sales &mdash; Last 7 Days</h2>
                    <span class="meta">Paid orders</span>
                </div>
                <div class="card-body">
                    <div class="recent-list">
                        @foreach ($salesTrend as $day)
                            <div class="recent-item">
                                <div>
                                    <p class="recent-item__title">{{ $day['label'] }}</p>
                                    <p class="recent-item__meta">{{ $day['date'] }}</p>
                                </div>
                                <div class="meter-row">
                                    <meter class="meter" min="0" max="{{ $maxTrend }}" value="{{ $day['total'] }}">{{ peso($day['total']) }}</meter>
                                    <span class="recent-item__amount">{{ peso($day['total']) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Recent Orders</h2>
                    <a class="section-link" href="{{ route('admin.orders.index') }}">View all</a>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th class="numeric">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a class="link-button" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                                        <p class="meta">{{ $order->placed_at?->format('M j, g:i A') }}</p>
                                    </td>
                                    <td>{{ $order->user->name }}</td>
                                    <td><x-status-badge :status="$order->status" /></td>
                                    <td class="numeric">{{ peso($order->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="meta">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="dashboard-stack">
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Orders by Status</h2>
                </div>
                <div class="card-body">
                    <div class="status-overview">
                        @forelse ($statusBreakdown as $status => $total)
                            <div class="status-overview__row">
                                <x-status-badge :status="$status" />
                                <span class="status-overview__count">{{ $total }}</span>
                            </div>
                        @empty
                            <p class="meta">No orders yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Top Selling Items</h2>
                </div>
                <div class="card-body">
                    <div class="recent-list">
                        @forelse ($topItems as $index => $item)
                            <div class="recent-item">
                                <div>
                                    <p class="recent-item__title">{{ $index + 1 }}. {{ $item->name }}</p>
                                    <p class="recent-item__meta">{{ $item->qty }} sold</p>
                                </div>
                                <span class="recent-item__amount">{{ peso($item->sales) }}</span>
                            </div>
                        @empty
                            <p class="meta">No completed orders yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
