@extends('layouts.panel')

@section('title', 'Orders')
@section('heading', 'Orders')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Orders</h1>
            <p class="page-subtitle">Review, update, and track every order.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.orders.index') }}">
        <div class="filter-field filter-field--grow">
            <label class="filter-label" for="q">Search</label>
            <input class="form-input" id="q" type="text" name="q" value="{{ $search }}" placeholder="Order number or customer name">
        </div>
        <div class="filter-field">
            <label class="filter-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn--sm" type="submit">Filter</button>
            @if ($search !== '' || $status)
                <a class="btn btn--secondary btn--sm" href="{{ route('admin.orders.index') }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="numeric">Total</th>
                        <th class="numeric"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <p class="table-user__name">{{ $order->order_number }}</p>
                                <p class="table-user__email">{{ $order->placed_at?->format('M j, Y g:i A') }}</p>
                            </td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : ($order->payment_status === 'cancelled' ? 'badge--cancelled' : 'badge--unpaid') }}">
                                    {{ $order->paymentStatusLabel() }}
                                </span>
                                <p class="meta">{{ $order->paymentMethodLabel() }}</p>
                            </td>
                            <td class="numeric">{{ peso($order->total) }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.orders.show', $order) }}">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="meta">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
