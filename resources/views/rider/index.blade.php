@extends('layouts.panel')

@section('title', 'Deliveries')
@section('heading', 'Deliveries')

@section('content')
    <div class="stats-grid">
        <div class="stat-card stat-card--accent">
            <p class="stat-card__label">Available for Pickup</p>
            <p class="stat-card__value">{{ $available->count() }}</p>
            <p class="stat-card__hint">Ready orders you can claim</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Active Deliveries</p>
            <p class="stat-card__value">{{ $active->count() }}</p>
            <p class="stat-card__hint">Currently on the road</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Completed Today</p>
            <p class="stat-card__value">{{ $completedToday }}</p>
            <p class="stat-card__hint">Delivered by you</p>
        </div>
    </div>

    <section class="menu-section">
        <div class="menu-section__head">
            <div>
                <h2 class="menu-section__title">Active Deliveries</h2>
                <p class="menu-section__desc">Orders you have picked up. Mark them delivered when complete.</p>
            </div>
        </div>

        @if ($active->isEmpty())
            <div class="empty-state">
                <p class="empty-state__title">No active deliveries</p>
                <p class="empty-state__text">Claim an order below to start a delivery.</p>
            </div>
        @else
            <div class="orders-list">
                @foreach ($active as $order)
                    <article class="order-card">
                        <div class="order-card__head">
                            <div>
                                <h3 class="order-card__number">{{ $order->order_number }}</h3>
                                <p class="order-card__date">Picked up {{ $order->delivery?->picked_up_at?->diffForHumans() }}</p>
                            </div>
                            <div class="order-card__badges">
                                <x-status-badge :status="$order->status" />
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : 'badge--unpaid' }}">{{ $order->paymentMethodLabel() }}</span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="order-card__meta">
                                <span><strong>{{ $order->user->name }}</strong></span>
                                <span>{{ $order->delivery_address }}</span>
                                <span>{{ $order->contact_phone }}</span>
                                <span>{{ $order->items->sum('quantity') }} items &middot; Collect <strong>{{ peso($order->total) }}</strong></span>
                            </div>
                            <div class="order-card__actions">
                                <form method="POST" action="{{ route('rider.orders.status', $order) }}" data-confirm="Mark this order as delivered?">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="delivered">
                                    <button class="btn btn--success btn--sm" type="submit">Mark as Delivered</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="menu-section">
        <div class="menu-section__head">
            <div>
                <h2 class="menu-section__title">Available for Pickup</h2>
                <p class="menu-section__desc">Orders that are packed and waiting for a rider.</p>
            </div>
        </div>

        @if ($available->isEmpty())
            <div class="empty-state">
                <p class="empty-state__title">Nothing to pick up</p>
                <p class="empty-state__text">No orders are ready for pickup right now.</p>
            </div>
        @else
            <div class="orders-list">
                @foreach ($available as $order)
                    <article class="order-card">
                        <div class="order-card__head">
                            <div>
                                <h3 class="order-card__number">{{ $order->order_number }}</h3>
                                <p class="order-card__date">Ready {{ $order->updated_at->diffForHumans() }}</p>
                            </div>
                            <div class="order-card__badges">
                                <x-status-badge :status="$order->status" />
                                <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : 'badge--unpaid' }}">{{ $order->paymentMethodLabel() }}</span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="order-card__meta">
                                <span><strong>{{ $order->user->name }}</strong></span>
                                <span>{{ $order->delivery_address }}</span>
                                <span>{{ $order->contact_phone }}</span>
                                <span>{{ $order->items->sum('quantity') }} items &middot; Collect <strong>{{ peso($order->total) }}</strong></span>
                            </div>
                            <div class="order-card__actions">
                                <form method="POST" action="{{ route('rider.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="out_for_delivery">
                                    <button class="btn btn--sm" type="submit">Claim &amp; Start Delivery</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
