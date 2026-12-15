@props(['photos', 'storeRoute', 'deleteRouteName'])

<div class="v-card p-6 sm:p-8 space-y-6">
    <div>
        <h3 class="text-lg font-light v-text">{{ __('app.portfolio_gallery_title') }}</h3>
        <p class="text-xs v-muted mt-1">{{ __('app.portfolio_gallery_hint') }}</p>
    </div>

    <form method="POST" action="{{ $storeRoute }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.photo_file_label') }}</label>
            <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required class="w-full text-xs v-muted">
        </div>
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.caption_en_label') }}</label>
            <input type="text" name="caption_en" class="w-full vand-input px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] v-muted mb-1">{{ __('app.caption_fa_label') }}</label>
            <input type="text" name="caption_fa" dir="rtl" class="w-full vand-input px-3 py-2 text-xs">
        </div>
        <button type="submit" class="v-btn-primary px-4 py-2 text-xs font-normal">
            {{ __('app.upload_photo_btn') }}
        </button>
    </form>

    @if($photos->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2">
            @foreach($photos as $photo)
                <div class="rounded-[3px] border v-border v-surface-alt p-2 space-y-2">
                    <div class="aspect-[4/3] overflow-hidden rounded-[2px]">
                        <img src="{{ route('photos.show', $photo) }}" alt="{{ $photo->displayCaption() }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex items-center justify-between gap-2 px-1 text-[11px]">
                        <span class="v-muted truncate">{{ $photo->displayCaption() ?: '—' }}</span>
                        <form method="POST" action="{{ route($deleteRouteName, $photo) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="v-muted hover:underline">{{ __('app.delete_label') }}</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
