<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categoryId = $request->query('category');
        $availability = $request->query('availability');
        $sort = $request->query('sort', 'latest');

        $sorts = [
            'latest' => ['created_at', 'desc'],
            'name' => ['name', 'asc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
        ];

        if (! array_key_exists($sort, $sorts)) {
            $sort = 'latest';
        }

        [$sortColumn, $sortDirection] = $sorts[$sort];

        $items = MenuItem::query()
            ->with('category')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($availability === 'available', fn ($query) => $query->where('is_available', true))
            ->when($availability === 'unavailable', fn ($query) => $query->where('is_available', false))
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(10)
            ->withQueryString();

        return view('admin.menu-items.index', [
            'items' => $items,
            'search' => $search,
            'categoryId' => $categoryId,
            'availability' => $availability,
            'sort' => $sort,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.menu-items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateItem($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('menu', 'public');
        }

        MenuItem::create($validated);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item created.');
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $this->validateItem($request);
        $oldImage = $menuItem->image_path;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('menu', 'public');
        }

        $menuItem->update($validated);

        if (isset($validated['image_path'])) {
            $this->deleteLocalImage($oldImage);
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->deleteLocalImage($menuItem->image_path);
        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item deleted.');
    }

    private function validateItem(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'prep_time' => ['required', 'integer', 'min:1', 'max:180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($validated['image']);
        $validated['is_available'] = $request->boolean('is_available');

        return $validated;
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
