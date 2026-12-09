@props(['order'])

@php
    $history = $order->statusHistory->sortBy('created_at');
@endphp

<ol class="relative space-y-6 border-l border-gray-200 pl-6">
    @forelse ($history as $step)
        <li class="relative">
            <span class="absolute -left-[31px] flex h-4 w-4 items-center justify-center rounded-full border-2 border-white bg-purple-600 ring-2 ring-purple-100"></span>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-semibold text-gray-900">{{ $step->statusLabel() }}</p>
                <span class="text-xs text-gray-400">{{ $step->created_at->format('M j, Y g:i A') }}</span>
            </div>
            @if ($step->note)
                <p class="mt-1 text-sm text-gray-500">{{ $step->note }}</p>
            @endif
            @if ($step->changedBy)
                <p class="mt-0.5 text-xs text-gray-400">by {{ $step->changedBy->name }}</p>
            @endif
        </li>
    @empty
        <li class="text-sm text-gray-500">No tracking updates yet.</li>
    @endforelse
</ol>
