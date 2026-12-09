@php($category = $category ?? null)

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-gray-700">Category name</label>
        <input id="name" type="text" name="name" required maxlength="100"
               value="{{ old('name', $category->name ?? '') }}"
               class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="sort_order" class="block text-sm font-semibold text-gray-700">Sort order</label>
            <input id="sort_order" type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div class="flex items-end">
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $category->is_active ?? true))
                       class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                Active (visible to customers)
            </label>
        </div>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Save Category</button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
</div>
