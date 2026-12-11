<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Move an order to a new status and keep payments, deliveries and history in sync.
     */
    public function transition(Order $order, string $status, User $by, ?string $note = null, ?User $rider = null): void
    {
        if (! $order->canTransitionTo($status)) {
            throw new DomainException('That status change is not allowed for this order.');
        }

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
                $assignedRider = $rider ?? ($by->isRider() ? $by : null);

                if (! $assignedRider) {
                    throw new DomainException('Assign an active rider before dispatching this order.');
                }

                $delivery = Delivery::firstOrCreate(['order_id' => $order->id]);
                $delivery->update([
                    'rider_id' => $delivery->rider_id ?? $assignedRider->id,
                    'assigned_at' => $delivery->assigned_at ?? now(),
                    'picked_up_at' => now(),
                ]);
            }

            if ($status === Order::STATUS_DELIVERED) {
                $delivery = Delivery::firstOrCreate(['order_id' => $order->id]);
                $delivery->update([
                    'rider_id' => $delivery->rider_id ?? $rider?->id,
                    'delivered_at' => now(),
                ]);

                if ($order->payment_method === Order::PAYMENT_COD) {
                    $order->update(['payment_status' => Order::PAYMENT_STATUS_PAID]);
                    $order->payments()
                        ->where('status', Payment::STATUS_PENDING)
                        ->update([
                            'status' => Payment::STATUS_PAID,
                            'paid_at' => now(),
                            'reference' => 'COD-'.$order->order_number,
                        ]);
                }
            }

            if ($status === Order::STATUS_CANCELLED) {
                $order->payments()
                    ->where('status', Payment::STATUS_PENDING)
                    ->update(['status' => Payment::STATUS_CANCELLED]);

                if ($order->payment_status !== Order::PAYMENT_STATUS_PAID) {
                    $order->update(['payment_status' => Order::PAYMENT_STATUS_CANCELLED]);
                }
            }
        });
    }
}
