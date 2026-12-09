@php($menuItem = $menuItem ?? null)

<div class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="category_id" class="block text-sm font-semibold text-gray-700">Category</label>
            <select id="category_id" name="category_id" required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $menuItem->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700">Item name</label>
            <input id="name" type="text" name="name" required maxlength="150"
                   value="{{ old('name', $menuItem->name ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="1000"
                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">{{ old('description', $menuItem->description ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="price" class="block text-sm font-semibold text-gray-700">Price (₱)</label>
            <input id="price" type="number" name="price" step="0.01" min="0" required
                   value="{{ old('price', $menuItem->price ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div>
            <label for="prep_time" class="block text-sm font-semibold text-gray-700">Prep time (minutes)</label>
            <input id="prep_time" type="number" name="prep_time" min="1" max="180" required
                   value="{{ old('prep_time', $menuItem->prep_time ?? 15) }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-gray-700">Image</label>
        @if (! empty($menuItem?->image_path))
            <img src="{{ $menuItem->imageUrl() }}" alt="{{ $menuItem->name }}" class="mt-2 h-24 w-32 rounded-lg object-cover">
        @endif
        <input id="image" type="file" name="image" accept="image/*"
               class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-purple-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-purple-600 hover:file:bg-purple-100">
        <p class="mt-1 text-xs text-gray-400">JPG, PNG, or WebP up to 4MB. Leave blank to keep the current image.</p>
    </div>

    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
        <input type="checkbox" name="is_available" value="1"
               @checked(old('is_available', $menuItem->is_available ?? true))
               class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
        Available for ordering
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Save Item</button>
    <a href="{{ route('admin.menu-items.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
</div>
