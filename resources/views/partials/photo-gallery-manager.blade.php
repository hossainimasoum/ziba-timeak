@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="card pad space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="big">{{ __('app.portfolio_gallery_title') }}</h3>
            <p class="mute sm" style="margin-top:2px">{{ __('app.photo_max_size_hint') }}</p>
        </div>

        <div class="flex items-center gap-2">
            @if($photos->count() > 3)
                <button type="button" id="galleryViewAllBtn" onclick="toggleGalleryAll(this)" class="btn ghost s">
                    {{ $isRtl ? 'مشاهده همه (' . $photos->count() . ')' : 'View All (' . $photos->count() . ')' }}
                </button>
            @endif
            @if($photos->count() < 6)
                <button type="button" onclick="document.getElementById('addPhotoPanel').classList.toggle('hidden')" class="btn s">
                    + {{ $isRtl ? 'افزودن عکس جدید' : 'Add Photo' }}
                </button>
            @else
                <span class="tag warn">{{ __('app.gallery_limit_reached') }}</span>
            @endif
        </div>
    </div>

    <!-- Collapsible Add Photo Panel (Opens cleanly when clicking "+ Add Photo") -->
    @if($photos->count() < 6)
        <div id="addPhotoPanel" class="{{ $photos->isEmpty() ? '' : 'hidden' }} demo" style="margin-top:4px;">
            <form method="POST" action="{{ $storeRoute }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                @csrf
                <div class="sm:col-span-2">
                    <label class="l">{{ __('app.photo_file_label') }}</label>
                    <label class="nb-upload" data-nb-upload
                           data-change-label="{{ $isRtl ? 'تغییر عکس' : 'Change Photo' }}"
                           data-ready-suffix="{{ $isRtl ? ' • آماده آپلود' : ' • Ready to upload' }}">
                        <div class="nb-upload-thumb" data-nb-thumb>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="M21 15l-5-5L5 21"/>
                            </svg>
                        </div>
                        <div class="grow" style="min-width:0">
                            <div class="b sm" data-nb-filename style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                {{ $isRtl ? 'انتخاب تصویر نمونه کار یا کشیدن و رها کردن' : 'Click or drop showcase photo here' }}
                            </div>
                            <div class="mute sm" data-nb-sub style="font-size:11.5px">
                                {{ __('app.photo_max_size_hint') }}
                            </div>
                        </div>
                        <span class="nb-upload-btn" data-nb-btn>{{ $isRtl ? 'انتخاب تصویر' : 'Choose Photo' }}</span>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,.gif" required>
                    </label>
                </div>
                <div>
                    <label class="l">{{ $isRtl ? 'عنوان *' : 'Title *' }}</label>
                    <input type="text" name="title" required placeholder="{{ $isRtl ? 'مثال: فید کلاسیک یا بالیاژ' : 'e.g. Skin Fade or Classic Trim' }}" class="inp">
                </div>
                <div>
                    <label class="l">{{ $isRtl ? 'توضیحات (اختیاری)' : 'Description (Optional)' }}</label>
                    <input type="text" name="description" placeholder="{{ $isRtl ? 'توضیح کوتاه درباره نمونه کار...' : 'Short description of the work...' }}" class="inp">
                </div>
                <div class="sm:col-span-2" style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn s tap">{{ __('app.upload_photo_btn') }}</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Recent Added Photos Grid (Shows top 3 recent by default, "View All" expands rest) -->
    @if($photos->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($photos as $idx => $photo)
                <div class="card gallery-item {{ $idx >= 3 ? 'hidden' : '' }}" style="overflow:hidden;border-radius:14px;">
                    <div style="position:relative;aspect-ratio:4/3;overflow:hidden;">
                        <img src="{{ route('photos.show', $photo) }}" alt="{{ $photo->displayCaption() ?: 'Portfolio' }}"
                             style="width:100%;height:100%;object-fit:cover;display:block;">
                        <form method="POST" action="{{ route($deleteRouteName, $photo) }}"
                              onsubmit="return confirm('{{ $isRtl ? 'این عکس حذف شود؟' : 'Delete this photo?' }}')"
                              style="position:absolute;top:10px;inset-inline-end:10px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn bad s" style="min-height:30px;padding:0 12px;font-size:11.5px;">
                                {{ __('app.delete_label') }}
                            </button>
                        </form>
                    </div>
                    <div style="padding:12px 14px;">
                        <div class="b sm">{{ $photo->displayCaption() ?: ($isRtl ? 'نمونه کار' : 'Showcase Work') }}</div>
                        @if($photo->displayDescription())
                            <div class="mute sm" style="margin-top:4px">{{ $photo->displayDescription() }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty" style="padding:26px 10px">{{ $isRtl ? 'هنوز عکسی اضافه نکرده‌اید. روی «افزودن عکس جدید» کلیک کنید.' : 'No showcase photos yet. Click "+ Add Photo" above to upload your work.' }}</div>
    @endif
</div>

<script>
function toggleGalleryAll(btn) {
    var expanded = btn.dataset.expanded === '1';
    var items = document.querySelectorAll('.gallery-item');
    items.forEach(function (el, idx) {
        el.classList.toggle('hidden', expanded ? (idx >= 3) : false);
    });
    btn.dataset.expanded = expanded ? '0' : '1';
    btn.textContent = expanded
        ? @json($isRtl ? 'مشاهده همه' : 'View All') + ' (' + items.length + ')'
        : @json($isRtl ? 'نمایش ۳ عکس اخیر' : 'Show Recent 3');
}
</script>
