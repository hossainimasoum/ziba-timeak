@props(['status'])

@php
    $styles = match ($status) {
        'approved', 'confirmed', 'completed', 'resolved', 'active', 'converted' => 'border-transparent',
        'pending', 'pending_deposit', 'open', 'waiting' => 'v-surface v-muted v-border-strong',
        'awaiting_confirmation', 'investigating', 'offered' => 'v-pill-soft v-border-strong',
        'rejected', 'deposit_rejected', 'cancelled', 'dismissed', 'suspended', 'expired' => 'v-surface-band v-subtle v-border',
        default => 'v-surface-band v-text-secondary v-border',
    };
    $inlineStyle = match (true) {
        in_array($status, ['approved', 'confirmed', 'completed', 'resolved', 'active', 'converted'], true) => 'background: rgba(134, 201, 168, 0.16); color: var(--v-ok);',
        in_array($status, ['offered'], true) => 'background: rgba(205, 176, 137, 0.22); color: var(--acc);',
        in_array($status, ['deposit_rejected', 'rejected'], true) => 'background: rgba(232, 131, 127, 0.16); color: var(--bad);',
        default => '',
    };
@endphp

<span style="{{ $inlineStyle }}" {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-3 py-0.5 text-[11px] font-semibold tracking-wide {$styles}"]) }}>
    {{ __('app.statuses.' . $status) }}
</span>
