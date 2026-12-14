@props(['rating' => 0, 'count' => null])

<div class="inline-flex items-center gap-1 text-xs">
    <span class="text-amber-500 font-bold">★</span>
    <span class="font-semibold text-espresso">{{ number_format((float) $rating, 1) }}</span>
    @if(! is_null($count))
        <span class="text-stone-500">({{ __('app.reviews_count', ['count' => $count]) }})</span>
    @endif
</div>
