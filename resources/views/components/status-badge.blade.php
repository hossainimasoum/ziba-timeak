@props(['status'])

@php
    $styles = match ($status) {
        'approved', 'confirmed', 'completed', 'resolved', 'active' => 'bg-[#0D0D0D] text-white border-[#0D0D0D]',
        'pending', 'pending_deposit', 'open' => 'bg-white text-[#555555] border-black/30',
        'awaiting_confirmation', 'investigating' => 'bg-[#E8E8E8] text-[#0D0D0D] border-black/25',
        'rejected', 'cancelled', 'dismissed', 'suspended' => 'bg-[#F5F5F5] text-[#888888] border-black/15 line-through',
        default => 'bg-[#F5F5F5] text-[#333333] border-black/20',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-[3px] border px-2.5 py-0.5 text-[11px] font-medium tracking-wide {$styles}"]) }}>
    {{ __('app.statuses.' . $status) }}
</span>
