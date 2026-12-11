@extends('layouts.panel')

@section('title', 'Reports')
@section('heading', 'Sales Reports')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Sales Reports</h1>
            <p class="page-subtitle">Analyze orders and revenue for any period.</p>
        </div>
        <button class="btn btn--secondary btn--sm" type="button" data-print>Print Report</button>
    </div>

    <div class="print-only print-title">FoodieGo Sales Report &mdash; {{ $from->format('M j, Y') }} to {{ $to->format('M j, Y') }}</div>

    <form class="filters" method="GET" action="{{ route('admin.reports.index') }}">
        <div class="filter-field">
            <label class="filter-label" for="from">From</label>
            <input class="form-input" id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}">
        </div>
        <div class="filter-field">
            <label class="filter-label" for="to">To</label>
            <input class="form-input" id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}">
        </div>
        <div class="filter-field">
            <label class="filter-label" for="group">Group by</label>
            <select class="form-select" id="group" name="group">
                <option value="day" @selected($group === 'day')>Day</option>
                <option value="week" @selected($group === 'week')>Week</option>
                <option value="month" @selected($group === 'month')>Month</option>
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn--sm" type="submit">Generate</button>
        </div>
        <div class="report-presets">
            <a class="chip" href="{{ route('admin.reports.index', ['from' => now()->toDateString(), 'to' => now()->toDateString(), 'group' => 'day']) }}">Today</a>
            <a class="chip" href="{{ route('admin.reports.index', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString(), 'group' => 'day']) }}">Last 7 days</a>
            <a class="chip" href="{{ route('admin.reports.index', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString(), 'group' => 'day']) }}">This month</a>
        </div>
    </form>

    <div class="stats-grid">
        <div class="stat-card stat-card--accent">
            <p class="stat-card__label">Gross Sales</p>
            <p class="stat-card__value">{{ peso($grossSales) }}</p>
            <p class="stat-card__hint">From paid orders</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Total Orders</p>
            <p class="stat-card__value">{{ $totalOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Completed Orders</p>
            <p class="stat-card__value">{{ $completedOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Cancelled Orders</p>
            <p class="stat-card__value">{{ $cancelledOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Paid Orders</p>
            <p class="stat-card__value">{{ $paidOrders }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Average Order Value</p>
            <p class="stat-card__value">{{ peso($averageOrder) }}</p>
        </div>
    </div>

    <div class="report-grid">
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
                        <p class="meta">No orders in this period.</p>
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
                    @forelse ($topItems as $item)
                        <div class="recent-item">
                            <div>
                                <p class="recent-item__title">{{ $item->name }}</p>
                                <p class="recent-item__meta">{{ $item->qty }} sold</p>
                            </div>
                            <span class="recent-item__amount">{{ peso($item->sales) }}</span>
                        </div>
                    @empty
                        <p class="meta">No completed orders in this period.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    <section class="card mt-md">
        <div class="card-head">
            <h2 class="card-title">Sales by {{ ucfirst($group) }}</h2>
            <span class="meta">{{ $from->format('M j, Y') }} &ndash; {{ $to->format('M j, Y') }}</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Orders</th>
                        <th class="numeric">Sales</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grouped as $row)
                        <tr>
                            <td class="table-user__name">
                                @if ($group === 'month')
                                    {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $row->period)->format('F Y') }}
                                @elseif ($group === 'week')
                                    Week of {{ \Illuminate\Support\Carbon::parse($row->period)->format('M j, Y') }}
                                @else
                                    {{ \Illuminate\Support\Carbon::parse($row->period)->format('M j, Y') }}
                                @endif
                            </td>
                            <td>{{ $row->orders }}</td>
                            <td class="numeric">{{ peso($row->sales) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="meta">No sales in this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
