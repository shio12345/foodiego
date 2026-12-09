<?php

namespace Database\Seeders;

use App\Models\Delivery;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@foodiego.test')->first();
        $rider = User::where('email', 'rider@foodiego.test')->first();
        $kitchen = User::where('email', 'kitchen@foodiego.test')->first();
        $admin = User::where('email', 'admin@foodiego.test')->first();

        if (! $customer) {
            return;
        }

        $menu = MenuItem::pluck('id', 'name');
        $fee = 49;

        $orders = [
            [
                'status' => Order::STATUS_DELIVERED,
                'payment_status' => 'paid',
                'days_ago' => 2,
                'items' => [['Chicken Adobo Rice Bowl', 2], ['Iced Lemon Tea', 2], ['Chocolate Lava Cake', 1]],
            ],
            [
                'status' => Order::STATUS_OUT_FOR_DELIVERY,
                'payment_status' => 'pending',
                'days_ago' => 0,
                'items' => [['Classic Cheeseburger', 1], ['Loaded Fries', 1], ['Softdrinks', 2]],
            ],
            [
                'status' => Order::STATUS_PREPARING,
                'payment_status' => 'pending',
                'days_ago' => 0,
                'items' => [['Creamy Carbonara', 1], ['Baked Mac & Cheese', 1], ['Iced Latte', 1]],
            ],
            [
                'status' => Order::STATUS_PENDING,
                'payment_status' => 'pending',
                'days_ago' => 0,
                'items' => [['Fried Chicken (2 pcs)', 1], ['Nachos Supreme', 1], ['Fresh Calamansi Juice', 1]],
            ],
            [
                'status' => Order::STATUS_CONFIRMED,
                'payment_status' => 'pending',
                'days_ago' => 0,
                'items' => [['Beef Tapa Silog', 1], ['Iced Latte', 1]],
            ],
            [
                'status' => Order::STATUS_READY,
                'payment_status' => 'pending',
                'days_ago' => 0,
                'items' => [['Bacon Double Burger', 1], ['Loaded Fries', 1], ['Softdrinks', 1]],
            ],
        ];

        $flow = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_READY,
            Order::STATUS_OUT_FOR_DELIVERY,
            Order::STATUS_DELIVERED,
        ];

        foreach ($orders as $index => $data) {
            $placedAt = now()->subDays($data['days_ago'])->setTime(11 + $index, 30);
            $subtotal = 0;

            $order = Order::create([
                'order_number' => 'ORD-'.$placedAt->format('Ymd').'-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'user_id' => $customer->id,
                'status' => $data['status'],
                'payment_method' => 'cod',
                'payment_status' => $data['payment_status'],
                'delivery_address' => $customer->address,
                'contact_phone' => $customer->phone,
                'notes' => $index === 0 ? 'Please ring the doorbell twice.' : null,
                'placed_at' => $placedAt,
            ]);

            foreach ($data['items'] as [$name, $quantity]) {
                $menuItem = MenuItem::find($menu[$name] ?? null);
                if (! $menuItem) {
                    continue;
                }

                $lineTotal = (float) $menuItem->price * $quantity;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'unit_price' => $menuItem->price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'total' => $subtotal + $fee,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => 'cod',
                'amount' => $subtotal + $fee,
                'status' => $data['payment_status'],
                'reference' => $data['payment_status'] === 'paid' ? 'COD-'.$order->order_number : null,
                'paid_at' => $data['payment_status'] === 'paid' ? $placedAt->copy()->addHour() : null,
            ]);

            $statusIndex = array_search($data['status'], $flow, true);
            if ($statusIndex === false) {
                $statusIndex = 0;
            }

            foreach (array_slice($flow, 0, $statusIndex + 1) as $step => $status) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $status,
                    'changed_by' => $status === Order::STATUS_PENDING ? $customer->id : ($step >= 2 ? $kitchen->id : $admin->id),
                    'note' => $step === 0 ? 'Order placed by customer.' : null,
                    'created_at' => $placedAt->copy()->addMinutes($step * 8),
                    'updated_at' => $placedAt->copy()->addMinutes($step * 8),
                ]);
            }

            if (in_array($data['status'], [Order::STATUS_READY, Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_DELIVERED], true)) {
                $isOnTheWay = in_array($data['status'], [Order::STATUS_OUT_FOR_DELIVERY, Order::STATUS_DELIVERED], true);

                Delivery::create([
                    'order_id' => $order->id,
                    'rider_id' => $isOnTheWay ? $rider?->id : null,
                    'assigned_at' => $isOnTheWay ? $placedAt->copy()->addMinutes(35) : null,
                    'picked_up_at' => $isOnTheWay ? $placedAt->copy()->addMinutes(40) : null,
                    'delivered_at' => $data['status'] === Order::STATUS_DELIVERED
                        ? $placedAt->copy()->addHour()
                        : null,
                ]);
            }
        }
    }
}
