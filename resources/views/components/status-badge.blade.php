@props(['status'])

@php
    $styles = match ($status) {
        'approved', 'confirmed', 'completed', 'resolved', 'active' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'pending', 'pending_deposit', 'open' => 'bg-amber-100 text-amber-900 border-amber-200',
        'awaiting_confirmation', 'investigating' => 'bg-sky-100 text-sky-900 border-sky-200',
        'rejected', 'cancelled', 'dismissed', 'suspended' => 'bg-rose-100 text-rose-800 border-rose-200',
        default => 'bg-stone-100 text-stone-800 border-stone-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {$styles}"]) }}>
    {{ __('app.statuses.' . $status) }}
</span>
