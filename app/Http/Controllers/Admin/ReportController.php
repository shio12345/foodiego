<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'group' => ['nullable', 'in:day,week,month'],
        ]);

        $from = ! empty($validated['from'])
            ? Carbon::parse($validated['from'])->startOfDay()
            : Carbon::today()->startOfMonth();

        $to = ! empty($validated['to'])
            ? Carbon::parse($validated['to'])->endOfDay()
            : Carbon::today()->endOfDay();

        $group = $validated['group'] ?? 'day';

        $orders = Order::query()
            ->whereBetween('placed_at', [$from, $to])
            ->get();

        $totalOrders = $orders->count();
        $completedOrders = $orders->where('status', Order::STATUS_DELIVERED)->count();
        $cancelledOrders = $orders->where('status', Order::STATUS_CANCELLED)->count();
        $paidOrders = $orders->where('payment_status', Order::PAYMENT_STATUS_PAID);
        $grossSales = (float) $paidOrders->sum('total');
        $averageOrder = $paidOrders->count() > 0 ? $grossSales / $paidOrders->count() : 0;

        $statusBreakdown = $orders->groupBy('status')->map->count();

        $topItems = OrderItem::query()
            ->whereHas('order', function ($query) use ($from, $to) {
                $query->whereBetween('placed_at', [$from, $to])
                    ->where('status', Order::STATUS_DELIVERED);
            })
            ->selectRaw('name, sum(quantity) as qty, sum(line_total) as sales')
            ->groupBy('name')
            ->orderByDesc('qty')
            ->limit(8)
            ->get();

        $periodKey = match ($group) {
            'week' => fn (Order $order) => $order->placed_at->copy()->startOfWeek()->format('Y-m-d'),
            'month' => fn (Order $order) => $order->placed_at->format('Y-m'),
            default => fn (Order $order) => $order->placed_at->format('Y-m-d'),
        };

        $grouped = $orders
            ->groupBy($periodKey)
            ->map(function ($groupOrders, $key) {
                return (object) [
                    'period' => $key,
                    'orders' => $groupOrders->count(),
                    'sales' => (float) $groupOrders
                        ->where('payment_status', Order::PAYMENT_STATUS_PAID)
                        ->sum('total'),
                ];
            })
            ->sortKeys()
            ->values();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'group' => $group,
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,
            'paidOrders' => $paidOrders->count(),
            'grossSales' => $grossSales,
            'averageOrder' => $averageOrder,
            'statusBreakdown' => $statusBreakdown,
            'topItems' => $topItems,
            'grouped' => $grouped,
            'statusLabels' => Order::STATUS_LABELS,
        ]);
    }
}
