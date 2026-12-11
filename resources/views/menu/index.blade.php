@extends('layouts.site')

@section('title', 'FoodieGo — Order great food online')

@section('content')
    <section class="hero">
        <div class="hero__content">
            <p class="hero__eyebrow">Now delivering in your area</p>
            <h1 class="hero__title">Craving something good? We've got you covered.</h1>
            <p class="hero__text">Browse freshly prepared Filipino favorites, comfort food, and sweet treats. Order online and pay with cash on delivery or GCash.</p>

            <form class="search-form" method="GET" action="{{ route('home') }}">
                <div class="search-field">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                    </svg>
                    <input class="search-input" type="text" name="q" value="{{ $search }}" placeholder="Search dishes, e.g. carbonara">
                </div>
                @if ($categoryId)
                    <input type="hidden" name="category" value="{{ $categoryId }}">
                @endif
                @if ($sort !== 'name')
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif
                <button class="search-button" type="submit">Search</button>
            </form>

            <div class="category-chips">
                <a class="chip {{ ! $categoryId ? 'chip--active' : '' }}" href="{{ route('home', array_filter(['q' => $search, 'sort' => $sort !== 'name' ? $sort : null])) }}">All</a>
                @foreach ($allCategories as $category)
                    <a class="chip {{ (string) $categoryId === (string) $category->id ? 'chip--active' : '' }}"
                       href="{{ route('home', array_filter(['category' => $category->id, 'q' => $search, 'sort' => $sort !== 'name' ? $sort : null])) }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="menu-toolbar">
        <p class="results-note">
            @if ($search !== '')
                Showing results for <strong>"{{ $search }}"</strong>
            @else
                Browse the full menu
            @endif
        </p>

        <form class="sort-form" method="GET" action="{{ route('home') }}">
            @if ($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif
            @if ($categoryId)
                <input type="hidden" name="category" value="{{ $categoryId }}">
            @endif
            <label class="visually-hidden" for="sort">Sort menu</label>
            <select class="form-select" id="sort" name="sort">
                <option value="name" @selected($sort === 'name')>Name (A-Z)</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
            </select>
            <button class="btn btn--secondary btn--sm" type="submit">Sort</button>
        </form>
    </div>

    @if ($isBrowsing && $bestSellers->isNotEmpty())
        <section class="menu-section">
            <div class="menu-section__head">
                <div>
                    <h2 class="menu-section__title">Best Sellers</h2>
                    <p class="menu-section__desc">The dishes our customers keep coming back for.</p>
                </div>
            </div>
            <div class="featured-strip">
                @foreach ($bestSellers as $item)
                    <x-menu-card :item="$item" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($isBrowsing && $featured->isNotEmpty())
        <section class="menu-section">
            <div class="menu-section__head">
                <div>
                    <h2 class="menu-section__title">New on the Menu</h2>
                    <p class="menu-section__desc">Fresh additions from our kitchen.</p>
                </div>
            </div>
            <div class="featured-strip">
                @foreach ($featured as $item)
                    <x-menu-card :item="$item" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($categories->every(fn ($category) => $category->menuItems->isEmpty()))
        <div class="empty-state mt-lg">
            <p class="empty-state__title">No dishes found</p>
            <p class="empty-state__text">Try a different search term or category.</p>
            <a class="btn" href="{{ route('home') }}">Clear filters</a>
        </div>
    @else
        @foreach ($categories as $category)
            @if ($category->menuItems->isNotEmpty())
                <section class="menu-section">
                    <div class="menu-section__head">
                        <div>
                            <h2 class="menu-section__title">{{ $category->name }}</h2>
                            @if ($category->description)
                                <p class="menu-section__desc">{{ $category->description }}</p>
                            @endif
                        </div>
                        <span class="menu-section__count">{{ $category->menuItems->count() }} {{ \Illuminate\Support\Str::plural('item', $category->menuItems->count()) }}</span>
                    </div>

                    <div class="menu-grid">
                        @foreach ($category->menuItems as $item)
                            <x-menu-card :item="$item" />
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    @endif

    <section class="promo-banner">
        <div>
            <h2 class="promo-banner__title">Pay your way</h2>
            <p class="promo-banner__text">Choose Cash on Delivery or pay ahead with GCash. GCash payments are verified by our team before your order is dispatched.</p>
        </div>
        <a class="btn" href="{{ route('register') }}">Create an account</a>
    </section>
@endsection
