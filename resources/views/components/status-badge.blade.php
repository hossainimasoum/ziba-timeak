@props(['status'])

@php
    $styles = match ($status) {
        'approved', 'confirmed', 'completed', 'resolved', 'active' => 'border-transparent',
        'pending', 'pending_deposit', 'open' => 'v-surface v-muted v-border-strong',
        'awaiting_confirmation', 'investigating' => 'v-pill-soft v-border-strong',
        'rejected', 'cancelled', 'dismissed', 'suspended' => 'v-surface-band v-subtle v-border line-through',
        default => 'v-surface-band v-text-secondary v-border',
    };
    $inlineStyle = in_array($status, ['approved', 'confirmed', 'completed', 'resolved', 'active'], true)
        ? 'background: rgba(134, 201, 168, 0.16); color: var(--v-ok);'
        : '';
@endphp

<span style="{{ $inlineStyle }}" {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-3 py-0.5 text-[11px] font-semibold tracking-wide {$styles}"]) }}>
    {{ __('app.statuses.' . $status) }}
</span>
