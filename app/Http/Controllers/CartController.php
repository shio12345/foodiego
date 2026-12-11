<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = CartItem::query()
            ->where('user_id', auth()->id())
            ->with('menuItem.category')
            ->latest()
            ->get();

        $subtotal = $items->sum(fn (CartItem $item) => (float) $item->menuItem->price * $item->quantity);
        $deliveryFee = $items->isEmpty() ? 0.0 : (float) config('foodiego.delivery_fee');

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $subtotal + $deliveryFee,
        ]);
    }

    public function store(Request $request, MenuItem $menuItem): RedirectResponse
    {
        abort_unless($menuItem->is_available, 404, 'This item is currently unavailable.');

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        $cartItem = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'menu_item_id' => $menuItem->id,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + $quantity;
        $cartItem->quantity = min($cartItem->quantity, 20);

        if (! empty($validated['notes'])) {
            $cartItem->notes = $validated['notes'];
        }

        $cartItem->save();

        return back()->with('success', "{$menuItem->name} added to your cart.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === auth()->id(), 403);

        if (! $cartItem->menuItem?->is_available) {
            return back()->with('error', 'This item is no longer available and cannot be updated.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $cartItem->update($validated);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === auth()->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Item removed from your cart.');
    }

    public function clear(): RedirectResponse
    {
        CartItem::where('user_id', auth()->id())->delete();

        return back()->with('success', 'Your cart is now empty.');
    }
}
