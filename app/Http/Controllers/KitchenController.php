<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING, Order::STATUS_READY])
            ->with(['items', 'user'])
            ->orderBy('placed_at')
            ->get();

        $counts = Order::query()
            ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING, Order::STATUS_READY])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $deliveredToday = Order::where('status', Order::STATUS_DELIVERED)
            ->whereDate('updated_at', today())
            ->count();

        return view('kitchen.index', compact('orders', 'counts', 'deliveredToday'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:preparing,ready'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $target = $validated['status'];

        $allowed = ($target === Order::STATUS_PREPARING && $order->status === Order::STATUS_CONFIRMED)
            || ($target === Order::STATUS_READY && $order->status === Order::STATUS_PREPARING);

        if (! $allowed) {
            return back()->with('error', 'That status change is not allowed for this order.');
        }

        $orderService->transition($order, $target, $request->user(), $validated['note'] ?? null);

        return back()->with('success', "Order {$order->order_number} is now {$order->fresh()->statusLabel()}.");
    }
}
