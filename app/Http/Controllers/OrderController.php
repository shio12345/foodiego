<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = auth()->user()
            ->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'items',
            'payments',
            'statusHistory.changedBy',
            'delivery.rider',
        ]);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        $order->update(['status' => Order::STATUS_CANCELLED]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => Order::STATUS_CANCELLED,
            'changed_by' => auth()->id(),
            'note' => 'Order cancelled by customer.',
        ]);

        return back()->with('success', 'Your order has been cancelled.');
    }
}
