@extends('layouts.site')

@section('title', 'My Orders · FoodieGo')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">My Orders</h1>
            <p class="page-subtitle">Track your orders and view your order history.</p>
        </div>
        <a class="btn btn--secondary btn--sm" href="{{ route('home') }}">&larr; Order again</a>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <p class="empty-state__title">No orders yet</p>
            <p class="empty-state__text">When you place an order, it will show up here.</p>
            <a class="btn" href="{{ route('home') }}">Browse Menu</a>
        </div>
    @else
        <div class="orders-list">
            @foreach ($orders as $order)
                <article class="order-card">
                    <div class="order-card__head">
                        <div>
                            <h2 class="order-card__number">
                                <a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a>
                            </h2>
                            <p class="order-card__date">
                                {{ $order->placed_at?->format('M j, Y g:i A') }} &middot;
                                {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}
                            </p>
                        </div>
                        <div class="order-card__badges">
                            <x-status-badge :status="$order->status" />
                            <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : ($order->payment_status === 'cancelled' ? 'badge--cancelled' : 'badge--unpaid') }}">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </div>
                    </div>

                    <div class="order-card__body">
                        <div class="order-card__meta">
                            <span>Payment: <strong>{{ $order->paymentMethodLabel() }}</strong></span>
                            <span>Total: <strong>{{ peso($order->total) }}</strong></span>
                        </div>
                        <div class="order-card__actions">
                            <a class="btn btn--secondary btn--sm" href="{{ route('orders.show', $order) }}">View Order</a>
                            @if ($order->canBeCancelled())
                                <a class="link-button" href="{{ route('orders.show', $order) }}">Cancel</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $orders->links() }}
    @endif
@endsection
