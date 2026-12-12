@props(['order'])

@php
    $history = $order->statusHistory->sortBy('created_at')->values();
@endphp

<div class="order-timeline">
    @forelse ($history as $step)
        <div class="timeline-step {{ $loop->last ? 'is-current' : 'is-done' }}">
            <span class="timeline-dot">{{ $loop->iteration }}</span>
            <div class="timeline-body">
                <p class="timeline-title">{{ $step->statusLabel() }}</p>
                <p class="timeline-meta">{{ $step->created_at?->format('M j, Y g:i A') }}</p>
                @if ($step->note)
                    <p class="timeline-note">{{ $step->note }}</p>
                @endif
                @if ($step->changedBy)
                    <p class="timeline-meta">by {{ $step->changedBy->name }}</p>
                @endif
            </div>
        </div>
    @empty
        <p class="meta">No tracking updates yet.</p>
    @endforelse
</div>
