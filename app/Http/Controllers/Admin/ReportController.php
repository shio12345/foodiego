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
        $from = $request->filled('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : Carbon::today()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->query('to'))->endOfDay()
            : Carbon::today()->endOfDay();

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $base = Order::whereBetween('placed_at', [$from, $to]);

        $totalOrders = (clone $base)->count();
        $completedOrders = (clone $base)->where('status', Order::STATUS_DELIVERED)->count();
        $grossSales = (float) (clone $base)->where('payment_status', 'paid')->sum('total');
        $averageOrder = $completedOrders > 0 ? $grossSales / $completedOrders : 0;

        $statusBreakdown = (clone $base)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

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

        $daily = (clone $base)
            ->selectRaw('DATE(placed_at) as day, count(*) as orders, sum(total) as sales')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'grossSales' => $grossSales,
            'averageOrder' => $averageOrder,
            'statusBreakdown' => $statusBreakdown,
            'topItems' => $topItems,
            'daily' => $daily,
            'statusLabels' => Order::STATUS_LABELS,
        ]);
    }
}
