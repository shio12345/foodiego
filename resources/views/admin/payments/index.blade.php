@extends('layouts.panel')

@section('title', 'Payments')
@section('heading', 'Payments')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Payments</h1>
            <p class="page-subtitle">Verify GCash payments and track cash collections.</p>
        </div>
    </div>

    @php
        $methodLabels = ['cod' => 'Cash on Delivery', 'gcash' => 'GCash'];
    @endphp

    <div class="stats-grid">
        <div class="stat-card stat-card--accent">
            <p class="stat-card__label">Pending Payments</p>
            <p class="stat-card__value">{{ peso($pendingTotal) }}</p>
            <p class="stat-card__hint">Awaiting verification or collection</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Total Paid</p>
            <p class="stat-card__value">{{ peso($paidTotal) }}</p>
            <p class="stat-card__hint">Verified payments</p>
        </div>
        <div class="stat-card">
            <p class="stat-card__label">Cancelled Payments</p>
            <p class="stat-card__value">{{ peso($cancelledTotal) }}</p>
            <p class="stat-card__hint">From cancelled orders</p>
        </div>
    </div>

    <form class="filters mt-md" method="GET" action="{{ route('admin.payments.index') }}">
        <div class="filter-field">
            <label class="filter-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ ucfirst($statusOption) }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label class="filter-label" for="method">Method</label>
            <select class="form-select" id="method" name="method">
                <option value="">All methods</option>
                @foreach ($methods as $methodOption)
                    <option value="{{ $methodOption }}" @selected($method === $methodOption)>{{ $methodLabels[$methodOption] ?? ucfirst($methodOption) }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn--sm" type="submit">Filter</button>
            @if ($status || $method)
                <a class="btn btn--secondary btn--sm" href="{{ route('admin.payments.index') }}">Reset</a>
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
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid at</th>
                        <th class="numeric">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>
                                <a class="link-button" href="{{ route('admin.orders.show', $payment->order) }}">{{ $payment->order->order_number }}</a>
                                <p class="meta">{{ $payment->created_at->format('M j, Y g:i A') }}</p>
                            </td>
                            <td>{{ $payment->order->user->name }}</td>
                            <td>{{ $methodLabels[$payment->method] ?? ucfirst($payment->method) }}</td>
                            <td>{{ $payment->reference ?: '—' }}</td>
                            <td>{{ peso($payment->amount) }}</td>
                            <td>
                                <span class="badge {{ $payment->status === 'paid' ? 'badge--paid' : ($payment->status === 'cancelled' ? 'badge--cancelled' : 'badge--unpaid') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>{{ $payment->paid_at?->format('M j, Y g:i A') ?? '—' }}</td>
                            <td>
                                @if ($payment->status === 'pending')
                                    <form class="payment-form actions" method="POST" action="{{ route('admin.payments.paid', $payment) }}" data-confirm="Mark this payment as paid?">
                                        @csrf
                                        @method('PATCH')
                                        <input class="form-input" type="text" name="reference" value="{{ $payment->reference }}" maxlength="100" placeholder="Reference">
                                        <button class="btn btn--success btn--sm" type="submit">Mark Paid</button>
                                    </form>
                                @else
                                    <span class="meta">{{ $payment->reference ? 'Reference recorded' : '—' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="meta">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $payments->links() }}
@endsection
