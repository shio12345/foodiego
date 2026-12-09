<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Move an order to a new status and keep payments, deliveries and history in sync.
     */
    public function transition(Order $order, string $status, User $by, ?string $note = null, ?User $rider = null): void
    {
        DB::transaction(function () use ($order, $status, $by, $note, $rider) {
            $order->update(['status' => $status]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $status,
                'changed_by' => $by->id,
                'note' => $note,
            ]);

            if ($status === Order::STATUS_READY) {
                Delivery::firstOrCreate(['order_id' => $order->id]);
            }

            if ($status === Order::STATUS_OUT_FOR_DELIVERY) {
                $delivery = Delivery::firstOrCreate(['order_id' => $order->id]);
                $delivery->update([
                    'rider_id' => $rider?->id ?? $delivery->rider_id ?? $by->id,
                    'assigned_at' => $delivery->assigned_at ?? now(),
                    'picked_up_at' => now(),
                ]);
            }

            if ($status === Order::STATUS_DELIVERED) {
                $delivery = Delivery::firstOrCreate(['order_id' => $order->id]);
                $delivery->update([
                    'rider_id' => $delivery->rider_id ?? $rider?->id ?? $by->id,
                    'delivered_at' => now(),
                ]);

                $order->update(['payment_status' => 'paid']);
                $order->payments()
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'reference' => 'COD-'.$order->order_number,
                    ]);
            }
        });
    }
}
