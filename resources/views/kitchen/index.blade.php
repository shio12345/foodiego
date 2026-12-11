@extends('layouts.panel')

@section('title', 'Kitchen Queue')
@section('heading', 'Kitchen Queue')

@section('content')
    <div class="stats-grid">
        <div class="stat-card stat-card--accent">
            <p class="stat-card__label">New Orders</p>
            <p class="stat-card__value">{{ $counts[\App\Models\Order::STATUS_PENDING] ?? 0 }}</p>
            <p class="stat-card__hint">Waiting for acceptance</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Confirmed</p>
            <p class="stat-card__value">{{ $counts[\App\Models\Order::STATUS_CONFIRMED] ?? 0 }}</p>
            <p class="stat-card__hint">Ready to start cooking</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Preparing</p>
            <p class="stat-card__value">{{ $counts[\App\Models\Order::STATUS_PREPARING] ?? 0 }}</p>
            <p class="stat-card__hint">In the kitchen</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Ready for Pickup</p>
            <p class="stat-card__value">{{ $counts[\App\Models\Order::STATUS_READY] ?? 0 }}</p>
            <p class="stat-card__hint">Waiting for a rider</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Delivered Today</p>
            <p class="stat-card__value">{{ $deliveredToday }}</p>
            <p class="stat-card__hint">Completed deliveries</p>
        </div>
    </div>

    @if ($pendingOrders->isNotEmpty())
        <section class="menu-section">
            <div class="menu-section__head">
                <div>
                    <h2 class="menu-section__title">New Orders</h2>
                    <p class="menu-section__desc">Accept or reject incoming orders before preparation.</p>
                </div>
                <span class="menu-section__count">{{ $pendingOrders->count() }} waiting</span>
            </div>

            <div class="menu-grid">
                @foreach ($pendingOrders as $order)
                    <article class="order-card">
                        <div class="order-card__head">
                            <div>
                                <h3 class="order-card__number">{{ $order->order_number }}</h3>
                                <p class="order-card__date">{{ $order->placed_at?->diffForHumans() }} &middot; {{ $order->user->name }}</p>
                            </div>
                            <div class="order-card__badges">
                                <x-status-badge :status="$order->status" />
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : 'badge--unpaid' }}">{{ $order->paymentMethodLabel() }}</span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="order-items">
                                @foreach ($order->items as $item)
                                    <div class="order-item">
                                        <p class="order-item__name"><strong>{{ $item->quantity }}&times;</strong> {{ $item->name }}</p>
                                    </div>
                                @endforeach
                            </div>
                            @if ($order->notes)
                                <p class="form-hint">Note: {{ $order->notes }}</p>
                            @endif
                        </div>

                        <div class="order-card__actions">
                            <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <button class="btn btn--success btn--sm" type="submit">Accept Order</button>
                            </form>

                            <form class="payment-form" method="POST" action="{{ route('kitchen.orders.status', $order) }}" data-confirm="Reject this order? The customer will be notified.">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <input class="admin-note" type="text" name="note" required maxlength="255" placeholder="Reason for rejecting">
                                <button class="btn btn--danger btn--sm" type="submit">Reject</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="menu-section">
        <div class="menu-section__head">
            <div>
                <h2 class="menu-section__title">Active Orders</h2>
                <p class="menu-section__desc">Orders currently confirmed, preparing, or ready.</p>
            </div>
            <span class="menu-section__count">{{ $orders->count() }} active</span>
        </div>

        @if ($orders->isEmpty())
            <div class="empty-state">
                <p class="empty-state__title">All caught up!</p>
                <p class="empty-state__text">There are no orders waiting in the kitchen right now.</p>
            </div>
        @else
            <div class="menu-grid">
                @foreach ($orders as $order)
                    <article class="order-card">
                        <div class="order-card__head">
                            <div>
                                <h3 class="order-card__number">{{ $order->order_number }}</h3>
                                <p class="order-card__date">{{ $order->placed_at?->diffForHumans() }} &middot; {{ $order->user->name }}</p>
                            </div>
                            <div class="order-card__badges">
                                <x-status-badge :status="$order->status" />
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : 'badge--unpaid' }}">{{ $order->paymentMethodLabel() }}</span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="order-items">
                                @foreach ($order->items as $item)
                                    <div class="order-item">
                                        <p class="order-item__name"><strong>{{ $item->quantity }}&times;</strong> {{ $item->name }}</p>
                                    </div>
                                @endforeach
                            </div>
                            @if ($order->notes)
                                <p class="form-hint">Note: {{ $order->notes }}</p>
                            @endif
                        </div>

                        <div class="order-card__actions">
                            @if ($order->status === \App\Models\Order::STATUS_CONFIRMED)
                                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="preparing">
                                    <button class="btn btn--sm" type="submit">Start Preparing</button>
                                </form>
                            @elseif ($order->status === \App\Models\Order::STATUS_PREPARING)
                                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ready">
                                    <button class="btn btn--sm" type="submit">Mark Ready for Pickup</button>
                                </form>
                            @else
                                <span class="meta">Waiting for rider pickup</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
