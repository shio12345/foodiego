@extends('layouts.panel')

@section('title', 'Payments')
@section('heading', 'Payments')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Pending COD Collections</p>
            <p class="mt-1 text-3xl font-extrabold text-amber-600">{{ peso($pendingTotal) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Paid</p>
            <p class="mt-1 text-3xl font-extrabold text-green-600">{{ peso($paidTotal) }}</p>
        </div>
    </div>

    <div class="mt-6 flex items-center gap-2">
        @foreach (['' => 'All', 'pending' => 'Pending', 'paid' => 'Paid'] as $value => $label)
            <a href="{{ route('admin.payments.index', array_filter(['status' => $value])) }}"
               class="rounded-lg px-4 py-2 text-sm font-semibold {{ (string) $status === (string) $value ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Method</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Paid at</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">
                                <a href="{{ route('admin.orders.show', $payment->order) }}" class="font-semibold text-gray-900 hover:text-purple-600">{{ $payment->order->order_number }}</a>
                                <p class="text-xs text-gray-400">{{ $payment->created_at->format('M j, Y g:i A') }}</p>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $payment->order->user->name }}</td>
                            <td class="px-6 py-3 uppercase text-gray-600">{{ $payment->method }}</td>
                            <td class="px-6 py-3 font-semibold text-gray-900">{{ peso($payment->amount) }}</td>
                            <td class="px-6 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $payment->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $payment->paid_at?->format('M j, Y g:i A') ?? '—' }}</td>
                            <td class="px-6 py-3 text-right">
                                @if ($payment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.payments.paid', $payment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">Mark Paid</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">{{ $payment->reference }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-gray-500">No payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection
