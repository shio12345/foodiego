<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $items = $this->cartItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add some dishes first.');
        }

        $subtotal = $items->sum(fn (CartItem $item) => (float) $item->menuItem->price * $item->quantity);
        $deliveryFee = (float) config('foodiego.delivery_fee');

        return view('checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $subtotal + $deliveryFee,
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $items = $this->cartItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $deliveryFee = (float) config('foodiego.delivery_fee');

        $order = DB::transaction(function () use ($items, $validated, $deliveryFee) {
            $subtotal = $items->sum(fn (CartItem $item) => (float) $item->menuItem->price * $item->quantity);

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'delivery_address' => $validated['delivery_address'],
                'contact_phone' => $validated['contact_phone'],
                'notes' => $validated['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item->menu_item_id,
                    'name' => $item->menuItem->name,
                    'unit_price' => $item->menuItem->price,
                    'quantity' => $item->quantity,
                    'line_total' => (float) $item->menuItem->price * $item->quantity,
                    'notes' => $item->notes,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => 'cod',
                'amount' => $subtotal + $deliveryFee,
                'status' => 'pending',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_PENDING,
                'changed_by' => auth()->id(),
                'note' => 'Order placed by customer.',
            ]);

            CartItem::where('user_id', auth()->id())->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed! We will prepare it shortly.');
    }

    private function cartItems()
    {
        return CartItem::query()
            ->where('user_id', auth()->id())
            ->with('menuItem.category')
            ->get();
    }
}
