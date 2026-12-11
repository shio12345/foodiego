@extends('layouts.site')

@section('title', 'Checkout · FoodieGo')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Checkout</h1>
            <p class="page-subtitle">Confirm your delivery details and place your order.</p>
        </div>
        <a class="btn btn--secondary btn--sm" href="{{ $isBuyNow ? route('home') : route('cart.index') }}">
            &larr; {{ $isBuyNow ? 'Continue shopping' : 'Back to cart' }}
        </a>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div class="checkout-layout">
            <div class="checkout-main">
                <section class="checkout-block">
                    <h2 class="checkout-block__title">Delivery Details</h2>
                    <div class="checkout-block__body">
                        <div class="form-group">
                            <label class="form-label" for="delivery_address">Delivery address</label>
                            <textarea class="form-textarea" id="delivery_address" name="delivery_address" rows="3" required placeholder="House number, street, barangay, city">{{ old('delivery_address', $user->address) }}</textarea>
                            @error('delivery_address')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="contact_phone">Contact number</label>
                                <input class="form-input" id="contact_phone" type="text" name="contact_phone" required value="{{ old('contact_phone', $user->phone) }}" placeholder="09XX XXX XXXX">
                                @error('contact_phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Customer</label>
                                <div class="checkout-customer">{{ $user->name }} &middot; {{ $user->email }}</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="notes">Order notes <span>(optional)</span></label>
                            <textarea class="form-textarea" id="notes" name="notes" rows="2" maxlength="500" placeholder="Landmarks, gate code, or special requests">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="checkout-block">
                    <h2 class="checkout-block__title">Payment Method</h2>
                    <div class="checkout-block__body">
                        <div class="payment-options">
                            <label class="payment-option {{ old('payment_method', 'cod') === 'cod' ? 'is-selected' : '' }}">
                                <input type="radio" name="payment_method" value="cod" data-payment-option @checked(old('payment_method', 'cod') === 'cod')>
                                <span>
                                    <span class="payment-option__title">Cash on Delivery</span>
                                    <span class="payment-option__text">Pay the rider in cash when your order arrives.</span>
                                </span>
                            </label>

                            <label class="payment-option {{ old('payment_method') === 'gcash' ? 'is-selected' : '' }}">
                                <input type="radio" name="payment_method" value="gcash" data-payment-option @checked(old('payment_method') === 'gcash')>
                                <span>
                                    <span class="payment-option__title">GCash</span>
                                    <span class="payment-option__text">Send your payment ahead and record the reference number for verification.</span>
                                </span>
                            </label>
                        </div>

                        @error('payment_method')
                            <p class="form-error mt-sm">{{ $message }}</p>
                        @enderror

                        <div class="payment-details" data-payment-panel="gcash" @if (old('payment_method', 'cod') !== 'gcash') hidden @endif>
                            <p class="payment-details__title">GCash payment details</p>
                            <p class="payment-details__text">
                                Send <strong>{{ peso($total) }}</strong> to <strong>{{ config('foodiego.gcash_number') }}</strong>
                                ({{ config('foodiego.gcash_name') }}), then enter the reference number below.
                                Our team verifies GCash payments before dispatching your order.
                            </p>

                            <div class="form-group">
                                <label class="form-label" for="gcash_sender">GCash account name</label>
                                <input class="form-input" id="gcash_sender" type="text" name="gcash_sender" value="{{ old('gcash_sender') }}" maxlength="100">
                                @error('gcash_sender')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="gcash_reference">GCash reference number</label>
                                <input class="form-input" id="gcash_reference" type="text" name="gcash_reference" value="{{ old('gcash_reference') }}" maxlength="100" placeholder="e.g. 0123456789012">
                                @error('gcash_reference')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="checkout-side">
                <div class="cart-summary">
                    <h2 class="cart-summary__title">Your Order</h2>

                    <div class="order-summary-list">
                        @foreach ($items as $item)
                            <div class="order-summary-item">
                                <div>
                                    <p class="order-summary-item__name">{{ $item->menuItem->name }}</p>
                                    <p class="order-summary-item__meta">Qty {{ $item->quantity }} &times; {{ peso($item->menuItem->price) }}</p>
                                </div>
                                <span class="order-summary-item__total">{{ peso($item->menuItem->price * $item->quantity) }}</span>
                            </div>
                        @endforeach
                    </div>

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

                    <button class="btn btn--block" type="submit">Place Order</button>

                    @if ($isBuyNow)
                        <button class="btn btn--secondary btn--block mt-sm" type="submit" formaction="{{ route('checkout.add-to-cart') }}" formnovalidate>Add to Cart</button>
                        <p class="cart-summary__note">Buying now does not change the items already saved in your cart. Add to Cart if you want this dish saved for later.</p>
                    @else
                        <p class="cart-summary__note">You can cancel while the order is pending or confirmed.</p>
                    @endif
                </div>
            </aside>
        </div>
    </form>
@endsection
