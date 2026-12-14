@props(['status'])

@php
    $styles = match ($status) {
        'approved', 'confirmed', 'completed', 'resolved', 'active' => 'v-btn-primary border-transparent',
        'pending', 'pending_deposit', 'open' => 'v-surface v-muted v-border-strong',
        'awaiting_confirmation', 'investigating' => 'v-pill-soft v-border-strong',
        'rejected', 'cancelled', 'dismissed', 'suspended' => 'v-surface-band v-subtle v-border line-through',
        default => 'v-surface-band v-text-secondary v-border',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-[3px] border px-2.5 py-0.5 text-[11px] font-medium tracking-wide {$styles}"]) }}>
    {{ __('app.statuses.' . $status) }}
</span>
