@props(['status'])

@php
    $labels = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'preparing' => 'Preparing',
        'ready' => 'Ready for Pickup',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'paid' => 'Paid',
        'unpaid' => 'Unpaid',
    ];
    $label = $labels[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
    $class = in_array($status, ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled', 'paid'], true)
        ? 'badge badge--'.$status
        : 'badge badge--muted';
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>{{ $label }}</span>
