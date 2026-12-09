@props(['item'])

<div class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('menu.show', $item) }}" class="block aspect-[4/3] overflow-hidden bg-gray-100">
        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}"
             class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-base font-semibold text-gray-900">
                <a href="{{ route('menu.show', $item) }}" class="hover:text-purple-600">{{ $item->name }}</a>
            </h3>
            <span class="whitespace-nowrap rounded-full bg-purple-50 px-2 py-0.5 text-sm font-bold text-purple-600">
                {{ peso($item->price) }}
            </span>
        </div>

        <p class="mt-1 line-clamp-2 flex-1 text-sm text-gray-500">{{ $item->description }}</p>

        <div class="mt-3 flex items-center justify-between text-xs text-gray-400">
            <span>{{ $item->prep_time }} min prep</span>
            <span>{{ $item->category->name ?? '' }}</span>
        </div>

        <div class="mt-4">
            @auth
                @if (auth()->user()->isCustomer())
                    <form action="{{ route('cart.store', $item) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit"
                                class="w-full rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-purple-700">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <a href="{{ route('menu.show', $item) }}"
                       class="block w-full rounded-lg border border-gray-200 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        View Details
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="block w-full rounded-lg bg-purple-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-purple-700">
                    Log in to order
                </a>
            @endauth
        </div>
    </div>
</div>
