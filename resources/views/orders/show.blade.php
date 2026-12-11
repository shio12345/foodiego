@extends('layouts.site')

@section('title', 'Order '.$order->order_number.' · FoodieGo')

@section('content')
    @php
        $payment = $order->payments->first();
    @endphp

    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('orders.index') }}">My Orders</a>
        <span>/</span>
        <span>{{ $order->order_number }}</span>
    </nav>

    <div class="page-head">
        <div>
            <div class="page-head__title-row">
                <h1 class="page-title">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="page-subtitle">Placed {{ $order->placed_at?->format('M j, Y g:i A') }}</p>
        </div>

        <div class="page-head__actions btn-group">
            <button class="btn btn--secondary btn--sm" type="button" data-print>Print Receipt</button>
            @if ($order->canBeCancelled())
                <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Cancel this order? This cannot be undone.">
                    @csrf
                    <button class="btn btn--danger btn--sm" type="submit">Cancel Order</button>
                </form>
            @endif
        </div>
    </div>

    <div class="print-only print-title">FoodieGo Receipt &mdash; {{ $order->order_number }}</div>

    <div class="split">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Order Items</h2>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : ($order->payment_status === 'cancelled' ? 'badge--cancelled' : 'badge--unpaid') }}">
                        {{ $order->paymentStatusLabel() }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="order-items">
                        @foreach ($order->items as $item)
                            <div class="order-item">
                                <div>
                                    <p class="order-item__name">{{ $item->name }}</p>
                                    <p class="order-item__meta">Qty {{ $item->quantity }} &times; {{ peso($item->unit_price) }}</p>
                                    @if ($item->notes)
                                        <p class="order-item__meta">{{ $item->notes }}</p>
                                    @endif
                                </div>
                                <span class="order-item__total">{{ peso($item->line_total) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <dl class="summary-list">
                        <div class="summary-row">
                            <dt>Subtotal</dt>
                            <dd><strong>{{ peso($order->subtotal) }}</strong></dd>
                        </div>
                        <div class="summary-row">
                            <dt>Delivery fee</dt>
                            <dd><strong>{{ peso($order->delivery_fee) }}</strong></dd>
                        </div>
                    </dl>
                    <div class="order-total">
                        <span>Total</span>
                        <span>{{ peso($order->total) }}</span>
                    </div>
                </div>
            </section>

            <div class="order-detail-grid">
                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Delivery</h2>
                        <dl class="detail-list">
                            <div class="detail-row">
                                <dt>Address</dt>
                                <dd>{{ $order->delivery_address }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Contact</dt>
                                <dd>{{ $order->contact_phone }}</dd>
                            </div>
                            @if ($order->delivery?->rider)
                                <div class="detail-row">
                                    <dt>Rider</dt>
                                    <dd>{{ $order->delivery->rider->name }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </section>

                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Payment</h2>
                        <div class="payment-box">
                            <span class="payment-box__label">Method</span>
                            <span class="payment-box__value">{{ $order->paymentMethodLabel() }}</span>
                        </div>
                        <div class="payment-box">
                            <span class="payment-box__label">Amount</span>
                            <span class="payment-box__value">{{ peso($payment->amount ?? $order->total) }}</span>
                        </div>
                        @if ($payment?->reference)
                            <div class="payment-box">
                                <span class="payment-box__label">Reference</span>
                                <span class="payment-box__value">{{ $payment->reference }}</span>
                            </div>
                        @endif
                        @if ($order->payment_method === \App\Models\Order::PAYMENT_GCASH && $order->payment_status === \App\Models\Order::PAYMENT_STATUS_PENDING)
                            <p class="form-hint mt-sm">Our team is verifying your GCash payment. We will start preparing once it is confirmed.</p>
                        @elseif ($order->payment_status === \App\Models\Order::PAYMENT_STATUS_PENDING)
                            <p class="form-hint mt-sm">Please prepare {{ peso($order->total) }} for the rider.</p>
                        @endif
                    </div>
                </section>
            </div>

            @if ($order->notes)
                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Order Notes</h2>
                        <p class="meta mt-sm">{{ $order->notes }}</p>
                    </div>
                </section>
            @endif
        </div>

        <aside>
            <div class="tracking-card">
                <h2 class="card-title">Order Tracking</h2>
                <div class="mt-md">
                    <x-order-timeline :order="$order" />
                </div>
            </div>
        </aside>
    </div>
@endsection
