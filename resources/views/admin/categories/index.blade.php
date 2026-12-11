@extends('layouts.panel')

@section('title', 'Categories')
@section('heading', 'Categories')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Categories</h1>
            <p class="page-subtitle">Organize your menu into categories.</p>
        </div>
        <a class="btn" href="{{ route('admin.categories.create') }}">New Category</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Items</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th class="numeric">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <p class="table-user__name">{{ $category->name }}</p>
                                <p class="table-user__email">{{ $category->description }}</p>
                            </td>
                            <td>{{ $category->menu_items_count }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'badge--delivered' : 'badge--muted' }}">
                                    {{ $category->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn--danger btn--sm" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="meta">No categories yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $categories->links() }}
@endsection
