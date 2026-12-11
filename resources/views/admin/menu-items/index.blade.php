@extends('layouts.panel')

@section('title', 'Menu Items')
@section('heading', 'Menu Items')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Menu Items</h1>
            <p class="page-subtitle">Manage dishes, prices, and availability.</p>
        </div>
        <a class="btn" href="{{ route('admin.menu-items.create') }}">New Item</a>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.menu-items.index') }}">
        <div class="filter-field filter-field--grow">
            <label class="filter-label" for="q">Search</label>
            <input class="form-input" id="q" type="text" name="q" value="{{ $search }}" placeholder="Search items...">
        </div>
        <div class="filter-field">
            <label class="filter-label" for="category">Category</label>
            <select class="form-select" id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label class="filter-label" for="availability">Availability</label>
            <select class="form-select" id="availability" name="availability">
                <option value="">Any</option>
                <option value="available" @selected($availability === 'available')>Available</option>
                <option value="unavailable" @selected($availability === 'unavailable')>Unavailable</option>
            </select>
        </div>
        <div class="filter-field">
            <label class="filter-label" for="sort">Sort</label>
            <select class="form-select" id="sort" name="sort">
                <option value="latest" @selected($sort === 'latest')>Newest</option>
                <option value="name" @selected($sort === 'name')>Name</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn--sm" type="submit">Filter</button>
            @if ($search !== '' || $categoryId || $availability || $sort !== 'latest')
                <a class="btn btn--secondary btn--sm" href="{{ route('admin.menu-items.index') }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Prep</th>
                        <th>Availability</th>
                        <th class="numeric">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <img class="avatar" src="{{ $item->imageUrl() }}" alt="">
                                    <div>
                                        <p class="table-user__name">{{ $item->name }}</p>
                                        <p class="table-user__email">{{ $item->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ peso($item->price) }}</td>
                            <td>{{ $item->prep_time }}m</td>
                            <td>
                                <span class="badge {{ $item->is_available ? 'badge--delivered' : 'badge--cancelled' }}">
                                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.menu-items.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" data-confirm="Delete this item?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn--danger btn--sm" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="meta">No menu items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $items->links() }}
@endsection
