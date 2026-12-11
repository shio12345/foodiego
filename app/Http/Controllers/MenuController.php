<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    private const SORTS = [
        'name' => ['name', 'asc'],
        'price_asc' => ['price', 'asc'],
        'price_desc' => ['price', 'desc'],
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categoryId = $request->query('category');
        $sort = $request->query('sort', 'name');

        if (! array_key_exists($sort, self::SORTS)) {
            $sort = 'name';
        }

        [$sortColumn, $sortDirection] = self::SORTS[$sort];

        $allCategories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->when($categoryId, fn ($query) => $query->whereKey($categoryId))
            ->with(['menuItems' => function ($query) use ($search, $sortColumn, $sortDirection) {
                $query->where('is_available', true)
                    ->when($search !== '', function ($query) use ($search) {
                        $query->where(function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%");
                        });
                    })
                    ->with('category')
                    ->orderBy($sortColumn, $sortDirection);
            }])
            ->orderBy('sort_order')
            ->get();

        $isBrowsing = $search === '' && ! $categoryId;
        $bestSellerIds = collect();

        if ($isBrowsing) {
            $bestSellerIds = OrderItem::query()
                ->whereHas('order', fn ($query) => $query->where('status', Order::STATUS_DELIVERED))
                ->whereNotNull('menu_item_id')
                ->selectRaw('menu_item_id, sum(quantity) as qty')
                ->groupBy('menu_item_id')
                ->orderByDesc('qty')
                ->limit(4)
                ->pluck('menu_item_id');
        }

        $bestSellers = $bestSellerIds->isEmpty()
            ? collect()
            : MenuItem::query()
                ->whereIn('id', $bestSellerIds)
                ->where('is_available', true)
                ->with('category')
                ->get()
                ->sortBy(fn (MenuItem $item) => $bestSellerIds->search($item->id))
                ->values();

        $featured = MenuItem::query()
            ->where('is_available', true)
            ->with('category')
            ->latest()
            ->limit(4)
            ->get();

        return view('menu.index', [
            'categories' => $categories,
            'allCategories' => $allCategories,
            'search' => $search,
            'categoryId' => $categoryId,
            'sort' => $sort,
            'isBrowsing' => $isBrowsing,
            'featured' => $featured,
            'bestSellers' => $bestSellers,
            'deliveryFee' => (float) config('foodiego.delivery_fee'),
        ]);
    }

    public function show(MenuItem $menuItem): View
    {
        $menuItem->load('category');

        $related = MenuItem::query()
            ->where('category_id', $menuItem->category_id)
            ->whereKeyNot($menuItem->id)
            ->where('is_available', true)
            ->with('category')
            ->limit(4)
            ->get();

        return view('menu.show', [
            'item' => $menuItem,
            'related' => $related,
        ]);
    }
}
