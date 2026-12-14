@props(['rating' => 0, 'count' => null])

<div class="inline-flex items-center gap-1.5 text-xs">
    <span class="text-[#0D0D0D]">★</span>
    <span class="font-medium text-[#0D0D0D]">{{ number_format((float) $rating, 1) }}</span>
    @if(! is_null($count))
        <span class="text-[#666666]">({{ __('app.reviews_count', ['count' => $count]) }})</span>
    @endif
</div>
