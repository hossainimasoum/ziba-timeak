@props(['rating' => 0, 'count' => null])

<div class="inline-flex items-center gap-1 text-xs">
    <span class="v-acc-text">★</span>
    <span class="font-semibold v-text">{{ number_format((float) $rating, 1) }}</span>
    @if(! is_null($count))
        <span class="v-muted">({{ $count }})</span>
    @endif
</div>
