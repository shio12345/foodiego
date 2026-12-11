<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RiderController extends Controller
{
    public function index(Request $request): View
    {
        $rider = $request->user();

        $available = Order::query()
            ->where('status', Order::STATUS_READY)
            ->where(function ($query) use ($rider) {
                $query->whereDoesntHave('delivery')
                    ->orWhereHas('delivery', function ($query) use ($rider) {
                        $query->whereNull('rider_id')->orWhere('rider_id', $rider->id);
                    });
            })
            ->with(['items', 'user', 'delivery'])
            ->orderBy('placed_at')
            ->get();

        $active = Order::query()
            ->where('status', Order::STATUS_OUT_FOR_DELIVERY)
            ->whereHas('delivery', fn ($query) => $query->where('rider_id', $rider->id))
            ->with(['items', 'user', 'delivery'])
            ->orderBy('placed_at')
            ->get();

        $completedToday = Order::query()
            ->where('status', Order::STATUS_DELIVERED)
            ->whereHas('delivery', fn ($query) => $query->where('rider_id', $rider->id)->whereDate('delivered_at', today()))
            ->count();

        return view('rider.index', compact('available', 'active', 'completedToday'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $rider = $request->user();

        if (! $rider->isRider()) {
            return back()->with('error', 'Only riders can update delivery status.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:out_for_delivery,delivered'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $target = $validated['status'];

        try {
            return DB::transaction(function () use ($order, $target, $rider, $validated, $orderService) {
                $order = Order::query()->lockForUpdate()->findOrFail($order->id);

                if ($target === Order::STATUS_OUT_FOR_DELIVERY) {
                    if ($order->status !== Order::STATUS_READY) {
                        return back()->with('error', 'This order is not ready for pickup.');
                    }

                    $delivery = $order->delivery;

                    if ($delivery?->rider_id && $delivery->rider_id !== $rider->id) {
                        return back()->with('error', 'Another rider has already claimed this order.');
                    }

                    $orderService->transition($order, $target, $rider, $validated['note'] ?? null, $rider);

                    return back()->with('success', "Order {$order->order_number} picked up. Safe travels!");
                }

                if ($order->status !== Order::STATUS_OUT_FOR_DELIVERY) {
                    return back()->with('error', 'This order is not out for delivery.');
                }

                $delivery = $order->delivery;

                if (! $delivery || $delivery->rider_id !== $rider->id) {
                    return back()->with('error', 'You are not assigned to this delivery.');
                }

                $orderService->transition($order, $target, $rider, $validated['note'] ?? null, $rider);

                return back()->with('success', "Order {$order->order_number} marked as delivered.");
            });
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
