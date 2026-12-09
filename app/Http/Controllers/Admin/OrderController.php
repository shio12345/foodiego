<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->with('user')
            ->withCount('items')
            ->when(in_array($status, Order::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('placed_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'statuses' => Order::STATUS_LABELS,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'payments', 'statusHistory.changedBy', 'delivery.rider', 'user']);

        $riders = User::where('role', User::ROLE_RIDER)->where('is_active', true)->orderBy('name')->get();

        return view('admin.orders.show', [
            'order' => $order,
            'riders' => $riders,
            'statuses' => Order::STATUS_LABELS,
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
            'note' => ['nullable', 'string', 'max:255'],
            'rider_id' => ['nullable', 'exists:users,id'],
        ]);

        $rider = null;
        if (! empty($validated['rider_id'])) {
            $rider = User::where('role', User::ROLE_RIDER)->find($validated['rider_id']);
        }

        $orderService->transition(
            $order,
            $validated['status'],
            $request->user(),
            $validated['note'] ?? null,
            $rider
        );

        return back()->with('success', "Order {$order->order_number} updated to {$order->fresh()->statusLabel()}.");
    }

    public function assignRider(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'rider_id' => ['required', 'exists:users,id'],
        ]);

        $rider = User::where('role', User::ROLE_RIDER)->find($validated['rider_id']);

        if (! $rider) {
            return back()->with('error', 'Please choose a valid rider.');
        }

        Delivery::updateOrCreate(
            ['order_id' => $order->id],
            ['rider_id' => $rider->id, 'assigned_at' => now()]
        );

        return back()->with('success', "Order {$order->order_number} assigned to {$rider->name}.");
    }
}
