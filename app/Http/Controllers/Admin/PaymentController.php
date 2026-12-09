<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $payments = Payment::query()
            ->with('order.user')
            ->when(in_array($status, ['pending', 'paid'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingTotal = (float) Payment::where('status', 'pending')->sum('amount');
        $paidTotal = (float) Payment::where('status', 'paid')->sum('amount');

        return view('admin.payments.index', compact('payments', 'status', 'pendingTotal', 'paidTotal'));
    }

    public function markPaid(Payment $payment): RedirectResponse
    {
        if ($payment->status === 'paid') {
            return back()->with('error', 'This payment is already marked as paid.');
        }

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
            'reference' => $payment->reference ?: 'COD-'.$payment->order->order_number,
        ]);

        $payment->order->update(['payment_status' => 'paid']);

        return back()->with('success', "Payment for {$payment->order->order_number} marked as paid.");
    }
}
