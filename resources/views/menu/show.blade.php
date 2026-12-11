@extends('layouts.site')

@section('title', $item->name.' · FoodieGo')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Menu</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $item->category_id]) }}">{{ $item->category->name }}</a>
        <span>/</span>
        <span>{{ $item->name }}</span>
    </nav>

    <div class="item-detail">
        <div class="item-detail__media">
            <img class="item-detail__img" src="{{ $item->imageUrl() }}" alt="{{ $item->name }}">
        </div>

        <div class="item-detail__info">
            <span class="badge item-detail__category">{{ $item->category->name }}</span>
            <h1 class="item-detail__title">{{ $item->name }}</h1>
            <p class="item-detail__desc">{{ $item->description }}</p>

            <div class="item-detail__meta">
                <span class="item-detail__price">{{ peso($item->price) }}</span>
                <span class="item-detail__meta-item">{{ $item->prep_time }} min prep</span>
                @if ($item->is_available)
                    <span class="badge badge--delivered">Available now</span>
                @else
                    <span class="badge badge--cancelled">Currently unavailable</span>
                @endif
            </div>

            @if ($item->is_available)
                @auth
                    @if (auth()->user()->isCustomer())
                        <form class="item-detail__form" method="POST" action="{{ route('checkout.buy-now', $item) }}">
                            @csrf
                            <div class="qty-row">
                                <div class="form-group qty-field">
                                    <label class="form-label" for="quantity">Quantity</label>
                                    <input class="form-input" id="quantity" type="number" name="quantity" value="1" min="1" max="20">
                                </div>
                                <button class="btn" type="submit">Proceed to Checkout &mdash; {{ peso($item->price) }}</button>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="notes">Special instructions <span>(optional)</span></label>
                                <textarea class="form-textarea" id="notes" name="notes" rows="2" maxlength="255" placeholder="e.g. less spicy, no onions"></textarea>
                            </div>
                        </form>
                    @else
                        <div class="item-detail__unavailable">Staff accounts cannot place customer orders.</div>
                    @endif
                @else
                    <div class="item-detail__form">
                        <p class="meta">Log in to add this dish to your cart and start ordering.</p>
                        <div class="btn-group mt-sm">
                            <a class="btn" href="{{ route('login') }}">Log in</a>
                            <a class="btn btn--secondary" href="{{ route('register') }}">Sign up</a>
                        </div>
                    </div>
                @endauth
            @else
                <div class="item-detail__unavailable">This dish is currently unavailable. Please check back later.</div>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="menu-section">
            <div class="menu-section__head">
                <h2 class="menu-section__title">You might also like</h2>
            </div>
            <div class="menu-grid">
                @foreach ($related as $relatedItem)
                    <x-menu-card :item="$relatedItem" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
