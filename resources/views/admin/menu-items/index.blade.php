@extends('layouts.panel')

@section('title', 'Menu Items')
@section('heading', 'Menu Items')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.menu-items.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search items..."
                   class="w-56 rounded-lg border-gray-300 text-sm focus:border-purple-500 focus:ring-purple-500">
            <button type="submit" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Search</button>
        </form>
        <a href="{{ route('admin.menu-items.create') }}" class="rounded-lg bg-purple-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-purple-700">New Item</a>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Item</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3">Prep</th>
                        <th class="px-6 py-3">Availability</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->imageUrl() }}" alt="" class="h-11 w-11 rounded-lg object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-900">{{ $item->name }}</p>
                                        <p class="max-w-xs truncate text-xs text-gray-400">{{ $item->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $item->category->name }}</td>
                            <td class="px-6 py-3 font-semibold text-gray-900">{{ peso($item->price) }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $item->prep_time }}m</td>
                            <td class="px-6 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.menu-items.edit', $item) }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" onsubmit="return confirm('Delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">No menu items found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $items->links() }}</div>
@endsection
