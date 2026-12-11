<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todayOrders = Order::whereDate('placed_at', today())->count();
        $todaySales = (float) Order::whereDate('placed_at', today())->where('payment_status', Order::PAYMENT_STATUS_PAID)->sum('total');
        $pendingOrders = Order::whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])->count();
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', Order::STATUS_DELIVERED)->count();
        $totalSales = (float) Order::where('payment_status', Order::PAYMENT_STATUS_PAID)->sum('total');
        $activeItems = MenuItem::where('is_available', true)->count();
        $totalItems = MenuItem::count();
        $customers = User::where('role', User::ROLE_CUSTOMER)->count();

        $recentOrders = Order::with('user')->latest('placed_at')->limit(8)->get();

        $statusBreakdown = Order::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topItems = OrderItem::query()
            ->whereHas('order', fn ($query) => $query->where('status', Order::STATUS_DELIVERED))
            ->selectRaw('name, sum(quantity) as qty, sum(line_total) as sales')
            ->groupBy('name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        $salesTrend = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            $total = (float) Order::whereDate('placed_at', $date)->where('payment_status', Order::PAYMENT_STATUS_PAID)->sum('total');

            return [
                'label' => $date->format('D'),
                'date' => $date->format('M j'),
                'total' => $total,
            ];
        });

        $maxTrend = max($salesTrend->max('total'), 1);

        return view('admin.dashboard', compact(
            'todayOrders', 'todaySales', 'pendingOrders', 'totalOrders', 'completedOrders',
            'totalSales', 'activeItems', 'totalItems', 'customers',
            'recentOrders', 'statusBreakdown', 'topItems', 'salesTrend', 'maxTrend'
        ));
    }
}
