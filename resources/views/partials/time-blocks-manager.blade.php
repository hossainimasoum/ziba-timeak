@props(['timeBlocks', 'storeRoute', 'deleteRouteName'])

<div class="v-card p-6 sm:p-8 space-y-5">
    <div>
        <h3 class="text-lg font-light v-text">{{ __('app.time_blocks_title') }}</h3>
        <p class="text-xs v-muted mt-1">{{ __('app.time_blocks_hint') }}</p>
    </div>

    <form method="POST" action="{{ $storeRoute }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.block_start_label') }}</label>
            <input type="datetime-local" name="starts_at" required dir="ltr" class="w-full vand-input px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.block_end_label') }}</label>
            <input type="datetime-local" name="ends_at" required dir="ltr" class="w-full vand-input px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.block_reason_label') }}</label>
            <input type="text" name="reason" placeholder="{{ __('app.block_reason_placeholder') }}" class="w-full vand-input px-3 py-2 text-xs">
        </div>
        <button type="submit" class="v-btn-primary px-4 py-2 text-xs font-normal">
            {{ __('app.add_time_block_btn') }}
        </button>
    </form>

    @if($timeBlocks->isNotEmpty())
        <div class="space-y-2 pt-2">
            @foreach($timeBlocks as $block)
                <div class="rounded-[3px] border v-border v-surface-alt px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="font-mono v-text" dir="ltr">{{ $block->starts_at->format('Y-m-d H:i') }} → {{ $block->ends_at->format('Y-m-d H:i') }}</span>
                        @if($block->reason)
                            <span class="v-muted ms-2">({{ $block->reason }})</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route($deleteRouteName, $block) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="v-muted hover:underline">{{ __('app.delete_label') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
