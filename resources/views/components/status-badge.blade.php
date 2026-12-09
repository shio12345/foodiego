@props(['status'])

@php
    $label = \App\Models\Order::STATUS_LABELS[$status] ?? ucfirst(str_replace('_', ' ', $status));
    $color = \App\Models\Order::STATUS_COLORS[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {$color}"]) }}>
    {{ $label }}
</span>
