<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const BUY_NOW_SESSION_KEY = 'buy_now';

    private const BUY_NOW_TTL_MINUTES = 30;

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->boolean('from_cart')) {
            $request->session()->forget(self::BUY_NOW_SESSION_KEY);
        }

        $buyNow = $this->buyNowLine();

        $items = $buyNow ? collect([$buyNow]) : $this->cartItems();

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
            'isBuyNow' => $buyNow !== null,
        ]);
    }

    public function buyNow(Request $request, MenuItem $menuItem): RedirectResponse
    {
        abort_unless($menuItem->is_available, 404, 'This item is currently unavailable.');

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $request->session()->put(self::BUY_NOW_SESSION_KEY, [
            'menu_item_id' => $menuItem->id,
            'quantity' => (int) ($validated['quantity'] ?? 1),
            'notes' => $validated['notes'] ?? null,
            'expires_at' => now()->addMinutes(self::BUY_NOW_TTL_MINUTES)->getTimestamp(),
        ]);

        return redirect()->route('checkout.create');
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $line = $this->buyNowLine();

        if (! $line) {
            return redirect()->route('cart.index')->with('error', 'This direct checkout has expired. Please choose a dish again.');
        }

        $cartItem = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'menu_item_id' => $line->menu_item_id,
        ]);

        $cartItem->quantity = min(20, (int) ($cartItem->quantity ?? 0) + $line->quantity);

        if ($line->notes) {
            $cartItem->notes = $line->notes;
        }

        $cartItem->save();

        $request->session()->forget(self::BUY_NOW_SESSION_KEY);

        return redirect()->route('cart.index')->with('success', "{$line->menuItem->name} added to your cart.");
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(Order::PAYMENT_METHODS)],
            'gcash_reference' => ['nullable', 'required_if:payment_method,gcash', 'string', 'max:100'],
            'gcash_sender' => ['nullable', 'required_if:payment_method,gcash', 'string', 'max:100'],
        ]);

        $buyNow = $this->buyNowLine();

        if (! $buyNow && $this->cartItems()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $deliveryFee = (float) config('foodiego.delivery_fee');
        $paymentMethod = $validated['payment_method'];

        $order = DB::transaction(function () use ($validated, $deliveryFee, $paymentMethod, $buyNow) {
            if ($buyNow) {
                $lines = collect([$buyNow]);
            } else {
                $lines = CartItem::query()
                    ->where('user_id', auth()->id())
                    ->with('menuItem.category')
                    ->lockForUpdate()
                    ->get();

                if ($lines->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Your cart is empty. Please add dishes before checking out.',
                    ]);
                }

                $unavailable = $lines->contains(fn (CartItem $item) => ! $item->menuItem || ! $item->menuItem->is_available);

                if ($unavailable) {
                    throw ValidationException::withMessages([
                        'cart' => 'Some items in your cart are no longer available. Please review your cart.',
                    ]);
                }
            }

            $subtotal = $lines->sum(fn (CartItem $item) => (float) $item->menuItem->price * $item->quantity);

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'payment_method' => $paymentMethod,
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
                'delivery_address' => $validated['delivery_address'],
                'contact_phone' => $validated['contact_phone'],
                'notes' => $validated['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($lines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $line->menu_item_id,
                    'name' => $line->menuItem->name,
                    'unit_price' => $line->menuItem->price,
                    'quantity' => $line->quantity,
                    'line_total' => (float) $line->menuItem->price * $line->quantity,
                    'notes' => $line->notes,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'amount' => $subtotal + $deliveryFee,
                'status' => Payment::STATUS_PENDING,
                'reference' => $paymentMethod === Order::PAYMENT_GCASH
                    ? $validated['gcash_reference']
                    : null,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_PENDING,
                'changed_by' => auth()->id(),
                'note' => $paymentMethod === Order::PAYMENT_GCASH
                    ? 'Order placed by customer (GCash reference: '.$validated['gcash_reference'].').'
                    : 'Order placed by customer (Cash on Delivery).',
            ]);

            if (! $buyNow) {
                CartItem::where('user_id', auth()->id())->delete();
            }

            return $order;
        });

        if ($buyNow) {
            $request->session()->forget(self::BUY_NOW_SESSION_KEY);
        }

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

    private function buyNowLine(): ?CartItem
    {
        $data = session(self::BUY_NOW_SESSION_KEY);

        if (! is_array($data) || empty($data['menu_item_id'])) {
            return null;
        }

        if ((int) ($data['expires_at'] ?? 0) < now()->getTimestamp()) {
            session()->forget(self::BUY_NOW_SESSION_KEY);

            return null;
        }

        $menuItem = MenuItem::with('category')->find($data['menu_item_id']);

        if (! $menuItem || ! $menuItem->is_available) {
            session()->forget(self::BUY_NOW_SESSION_KEY);

            return null;
        }

        $line = new CartItem;
        $line->menu_item_id = $menuItem->id;
        $line->quantity = max(1, min(20, (int) ($data['quantity'] ?? 1)));
        $line->notes = $data['notes'] ?? null;
        $line->setRelation('menuItem', $menuItem);

        return $line;
    }
}
