<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categoryId = $request->query('category');

        $categories = Category::query()
            ->where('is_active', true)
            ->when($categoryId, fn ($query) => $query->whereKey($categoryId))
            ->with(['menuItems' => function ($query) use ($search) {
                $query->where('is_available', true)
                    ->when($search !== '', function ($query) use ($search) {
                        $query->where(function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('name');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('menu.index', [
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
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
            ->limit(4)
            ->get();

        return view('menu.show', [
            'item' => $menuItem,
            'related' => $related,
        ]);
    }
}
