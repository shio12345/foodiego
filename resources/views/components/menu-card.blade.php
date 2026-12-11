@props(['item'])

<div class="menu-card">
    <a class="menu-card__media" href="{{ route('menu.show', $item) }}">
        <img class="menu-card__img" src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" loading="lazy">
    </a>

    <div class="menu-card__body">
        <div class="menu-card__top">
            <h3 class="menu-card__title">
                <a href="{{ route('menu.show', $item) }}">{{ $item->name }}</a>
            </h3>
            <span class="price-tag">{{ peso($item->price) }}</span>
        </div>

        <p class="menu-card__desc">{{ $item->description }}</p>

        <div class="menu-card__meta">
            <span>{{ $item->prep_time }} min prep</span>
            <span>{{ $item->category->name ?? '' }}</span>
        </div>

        <div class="menu-card__actions">
            @auth
                @if (auth()->user()->isCustomer())
                    <form method="POST" action="{{ route('checkout.buy-now', $item) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn--sm btn--block" type="submit">Proceed to Checkout</button>
                    </form>
                @else
                    <a class="btn btn--secondary btn--sm btn--block" href="{{ route('menu.show', $item) }}">View Details</a>
                @endif
            @else
                <a class="btn btn--sm btn--block" href="{{ route('login') }}">Log in to order</a>
            @endauth
        </div>
    </div>
</div>
