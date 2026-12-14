@props(['rating' => 0, 'count' => null])

<div class="inline-flex items-center gap-1.5 text-xs">
    <span class="v-text">★</span>
    <span class="font-medium v-text">{{ number_format((float) $rating, 1) }}</span>
    @if(! is_null($count))
        <span class="v-muted">({{ __('app.reviews_count', ['count' => $count]) }})</span>
    @endif
</div>
