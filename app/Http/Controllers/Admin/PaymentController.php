<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $method = $request->query('method');
        $statuses = [
            Payment::STATUS_PENDING,
            Payment::STATUS_PAID,
            Payment::STATUS_CANCELLED,
        ];
        $methods = [Payment::METHOD_COD, Payment::METHOD_GCASH];

        $payments = Payment::query()
            ->with('order.user')
            ->when(in_array($status, $statuses, true), fn ($query) => $query->where('status', $status))
            ->when(in_array($method, $methods, true), fn ($query) => $query->where('method', $method))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingTotal = (float) Payment::where('status', Payment::STATUS_PENDING)->sum('amount');
        $paidTotal = (float) Payment::where('status', Payment::STATUS_PAID)->sum('amount');
        $cancelledTotal = (float) Payment::where('status', Payment::STATUS_CANCELLED)->sum('amount');

        return view('admin.payments.index', compact(
            'payments', 'status', 'method', 'statuses', 'methods', 'pendingTotal', 'paidTotal', 'cancelledTotal'
        ));
    }

    public function markPaid(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status === Payment::STATUS_PAID) {
            return back()->with('error', 'This payment is already marked as paid.');
        }

        if ($payment->status === Payment::STATUS_CANCELLED || $payment->order->status === Order::STATUS_CANCELLED) {
            return back()->with('error', 'Cancelled orders cannot be marked as paid.');
        }

        $validated = $request->validate([
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $reference = $payment->reference ?: ($validated['reference'] ?? null);

        if ($payment->method === Payment::METHOD_GCASH && ! $reference) {
            return back()->with('error', 'Record the GCash reference number before verifying this payment.');
        }

        if ($payment->method === Payment::METHOD_COD && ! $reference) {
            $reference = 'COD-'.$payment->order->order_number;
        }

        DB::transaction(function () use ($payment, $reference) {
            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => now(),
                'reference' => $reference,
            ]);

            $payment->order->update(['payment_status' => Order::PAYMENT_STATUS_PAID]);
        });

        return back()->with('success', "Payment for {$payment->order->order_number} verified and marked as paid.");
    }
}
