@extends('layouts.site')

@section('title', 'Your Cart · FoodieGo')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Your Cart</h1>
            <p class="page-subtitle">Review your dishes before checking out.</p>
        </div>
        <div class="cart-head-actions">
            <a class="btn btn--secondary btn--sm" href="{{ route('home') }}">&larr; Continue shopping</a>
        </div>
    </div>

    @if ($items->isEmpty())
        <div class="empty-state">
            <p class="empty-state__title">Your cart is empty</p>
            <p class="empty-state__text">Add some delicious dishes from the menu to get started.</p>
            <a class="btn" href="{{ route('home') }}">Browse Menu</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-items">
                @foreach ($items as $item)
                    <article class="cart-item">
                        <a class="cart-item__media" href="{{ route('menu.show', $item->menuItem) }}">
                            <img class="cart-item__img" src="{{ $item->menuItem->imageUrl() }}" alt="{{ $item->menuItem->name }}">
                        </a>

                        <div class="cart-item__body">
                            <div class="cart-item__top">
                                <div>
                                    <h2 class="cart-item__name">
                                        <a href="{{ route('menu.show', $item->menuItem) }}">{{ $item->menuItem->name }}</a>
                                    </h2>
                                    <p class="cart-item__meta">{{ peso($item->menuItem->price) }} each</p>
                                    @if ($item->notes)
                                        <p class="cart-item__meta">Note: {{ $item->notes }}</p>
                                    @endif
                                </div>
                                <span class="cart-item__price">{{ peso($item->menuItem->price * $item->quantity) }}</span>
                            </div>

                            <div class="cart-item__actions">
                                <form method="POST" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="qty-control" data-qty-stepper>
                                        <button type="button" data-qty-change="-1" aria-label="Decrease quantity">&minus;</button>
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20" aria-label="Quantity for {{ $item->menuItem->name }}">
                                        <button type="button" data-qty-change="1" aria-label="Increase quantity">+</button>
                                    </div>
                                    <button class="btn btn--secondary btn--sm" type="submit">Update</button>
                                </form>

                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="link-button" type="submit">Remove</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach

                <div>
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button class="link-button" type="submit">Clear cart</button>
                    </form>
                </div>
            </div>

            <aside class="cart-summary">
                <h2 class="cart-summary__title">Order Summary</h2>
                <dl class="summary-list">
                    <div class="summary-row">
                        <dt>Subtotal</dt>
                        <dd><strong>{{ peso($subtotal) }}</strong></dd>
                    </div>
                    <div class="summary-row">
                        <dt>Delivery fee</dt>
                        <dd><strong>{{ peso($deliveryFee) }}</strong></dd>
                    </div>
                    <div class="summary-row summary-row--total">
                        <dt>Total</dt>
                        <dd><strong>{{ peso($total) }}</strong></dd>
                    </div>
                </dl>

                <a class="btn btn--block" href="{{ route('checkout.create', ['from_cart' => 1]) }}">Proceed to Checkout</a>
                <p class="cart-summary__note">Choose Cash on Delivery or GCash at checkout.</p>
            </aside>
        </div>
    @endif
@endsection
