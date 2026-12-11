@extends('layouts.panel')

@section('title', 'Order '.$order->order_number)
@section('heading', 'Order Details')

@section('content')
    @php
        $payment = $order->payments->first();
        $allowedStatuses = array_intersect_key(
            $statuses,
            array_flip(\App\Models\Order::TRANSITIONS[$order->status] ?? [])
        );
        $canAssignRider = in_array($order->status, [\App\Models\Order::STATUS_READY, \App\Models\Order::STATUS_OUT_FOR_DELIVERY], true);
    @endphp

    <div class="page-head">
        <div>
            <div class="page-head__title-row">
                <h1 class="page-title">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="page-subtitle">Placed {{ $order->placed_at?->format('M j, Y g:i A') }} by {{ $order->user->name }}</p>
        </div>
        <div class="page-actions">
            <a class="btn btn--secondary btn--sm" href="{{ route('admin.orders.index') }}">&larr; Back to orders</a>
            <a class="btn btn--sm" href="{{ route('admin.payments.index') }}">Payments</a>
        </div>
    </div>

    <div class="split">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <h2 class="card-title">Items</h2>
                    <span class="meta">{{ $order->items->sum('quantity') }} items</span>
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
                        <h2 class="card-title">Customer &amp; Delivery</h2>
                        <dl class="detail-list mt-sm">
                            <div class="detail-row">
                                <dt>Customer</dt>
                                <dd>{{ $order->user->name }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Email</dt>
                                <dd>{{ $order->user->email }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Address</dt>
                                <dd>{{ $order->delivery_address }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Contact</dt>
                                <dd>{{ $order->contact_phone }}</dd>
                            </div>
                        </dl>
                        @if ($order->notes)
                            <p class="form-hint mt-sm"><strong>Note:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                </section>

                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Payment &amp; Delivery</h2>
                        <dl class="detail-list mt-sm">
                            <div class="detail-row">
                                <dt>Method</dt>
                                <dd>{{ $order->paymentMethodLabel() }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Amount</dt>
                                <dd>{{ peso($payment->amount ?? $order->total) }}</dd>
                            </div>
                            <div class="detail-row">
                                <dt>Status</dt>
                                <dd>
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge--paid' : ($order->payment_status === 'cancelled' ? 'badge--cancelled' : 'badge--unpaid') }}">
                                        {{ $order->paymentStatusLabel() }}
                                    </span>
                                </dd>
                            </div>
                            @if ($payment?->reference)
                                <div class="detail-row">
                                    <dt>Reference</dt>
                                    <dd>{{ $payment->reference }}</dd>
                                </div>
                            @endif
                            @if ($order->delivery)
                                <div class="detail-row">
                                    <dt>Rider</dt>
                                    <dd>{{ $order->delivery->rider?->name ?? 'Unassigned' }}</dd>
                                </div>
                                <div class="detail-row">
                                    <dt>Assigned</dt>
                                    <dd>{{ $order->delivery->assigned_at?->format('M j, g:i A') ?? '—' }}</dd>
                                </div>
                                <div class="detail-row">
                                    <dt>Picked up</dt>
                                    <dd>{{ $order->delivery->picked_up_at?->format('M j, g:i A') ?? '—' }}</dd>
                                </div>
                                <div class="detail-row">
                                    <dt>Delivered</dt>
                                    <dd>{{ $order->delivery->delivered_at?->format('M j, g:i A') ?? '—' }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </section>
            </div>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Update Status</h2>
                    @if (count($allowedStatuses) > 0)
                        <form class="mt-sm" method="POST" action="{{ route('admin.orders.status', $order) }}">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label class="form-label" for="status">New status</label>
                                <select class="form-select" id="status" name="status" required>
                                    @foreach ($allowedStatuses as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="rider_id">Assign rider <span>(optional)</span></label>
                                <select class="form-select" id="rider_id" name="rider_id">
                                    <option value="">Keep current rider</option>
                                    @foreach ($riders as $rider)
                                        <option value="{{ $rider->id }}" @selected($order->delivery?->rider_id === $rider->id)>{{ $rider->name }}</option>
                                    @endforeach
                                </select>
                                <p class="form-hint">A rider is required before marking an order out for delivery.</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="note">Note <span>(required when cancelling)</span></label>
                                <input class="form-input" id="note" type="text" name="note" maxlength="255" placeholder="Reason or update for the customer">
                            </div>

                            <button class="btn btn--block" type="submit">Update Order</button>
                        </form>
                    @else
                        <p class="meta mt-sm">This order is {{ strtolower($order->statusLabel()) }} and cannot be updated further.</p>
                    @endif
                </div>
            </section>

            @if ($canAssignRider)
                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Assign Rider</h2>
                        <form class="payment-form mt-sm" method="POST" action="{{ route('admin.orders.assign-rider', $order) }}">
                            @csrf
                            @method('PATCH')
                            <select class="form-select" name="rider_id" required>
                                <option value="">Choose rider</option>
                                @foreach ($riders as $rider)
                                    <option value="{{ $rider->id }}" @selected($order->delivery?->rider_id === $rider->id)>{{ $rider->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn--secondary btn--sm" type="submit">Assign</button>
                        </form>
                    </div>
                </section>
            @endif

            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Tracking History</h2>
                    <div class="mt-md">
                        <x-order-timeline :order="$order" />
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
