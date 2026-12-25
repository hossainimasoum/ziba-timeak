@extends('layouts.app')

@section('title', app()->getLocale() === 'fa' ? 'ویرایش پروفایل و محدوده آرایشگر سیار' : 'Edit Mobile Stylist Profile')

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp

<div class="wrap" style="padding-top:24px;padding-bottom:90px;max-width:860px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:18px;">
        <h1>{{ $isRtl ? 'ویرایش پروفایل و محدوده فعالیت' : 'Edit Profile & Coverage' }}</h1>
        <a href="{{ route('stylist.dashboard') }}" class="btn ghost s tap">{{ $isRtl ? 'بازگشت به پنل آرایشگر سیار' : 'Back to Stylist Panel' }}</a>
    </div>

    <div class="card pad">
        @if(! $stylist)
            <p class="mute sm" style="margin-bottom:14px">{{ __('app.create_stylist_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('stylist.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="l">{{ $isRtl ? 'نام نمایشی *' : 'Display Name *' }}</label>
                <input type="text" name="display_name" value="{{ old('display_name', $stylist?->displayName()) }}" required class="inp" placeholder="{{ $isRtl ? 'نام آرایشگر (فارسی یا انگلیسی)' : 'Stylist name (English or Persian)' }}">
            </div>
            <div>
                <label class="l">{{ __('app.specialty_label') }}</label>
                <select name="specialty" required class="inp">
                    @foreach(\App\Models\MobileStylist::SPECIALTIES as $spec)
                        <option value="{{ $spec }}" @selected(old('specialty', $stylist?->specialty ?? 'unisex') === $spec)>{{ __('app.categories.' . $spec) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="l">{{ $isRtl ? 'شهر *' : 'City *' }}</label>
                <input type="text" name="city" value="{{ old('city', $stylist?->displayCity()) }}" required class="inp" placeholder="{{ $isRtl ? 'مثلاً سمنان یا تهران' : 'e.g. Semnan or Tehran' }}">
            </div>
            <div>
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $stylist?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ $isRtl ? 'مناطق و محله‌های تحت پوشش *' : 'Coverage Areas / Neighborhoods *' }}</label>
                <input type="text" name="coverage_areas" value="{{ old('coverage_areas', $stylist?->displayCoverageAreas()) }}" required class="inp" placeholder="{{ $isRtl ? 'مناطق فعالیت خود را بنویسید...' : 'Enter neighborhoods or zones you cover...' }}">
            </div>
            <div>
                <label class="l">{{ __('app.max_radius_km') }}</label>
                <input type="number" name="max_radius_km" min="1" max="200" value="{{ old('max_radius_km', $stylist?->max_radius_km ?? 15) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.travel_fee_in_toman') }}</label>
                <input type="number" name="travel_fee" step="1" min="0" value="{{ old('travel_fee', $stylist?->travel_fee ?? 0) }}" required class="inp">
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ $isRtl ? 'توضیحات و سوابق (اختیاری)' : 'Description & Experience (Optional)' }}</label>
                <textarea name="bio" rows="2" class="inp" placeholder="{{ $isRtl ? 'توضیحات خود را به فارسی یا انگلیسی بنویسید...' : 'Short description in English or Persian...' }}">{{ old('bio', $stylist?->displayBio()) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $stylist?->deposit_card_info) }}" class="inp">
            </div>
            <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3 pt-2">
                <label class="inline-flex items-center gap-2 sm">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $stylist?->is_available ?? true))>
                    <span>{{ __('app.available_for_requests') }}</span>
                </label>
                <div class="flex items-center gap-2">
                    <a href="{{ route('stylist.dashboard') }}" class="btn ghost s">{{ $isRtl ? 'انصراف' : 'Cancel' }}</a>
                    <button type="submit" class="btn s tap">{{ __('app.save_stylist_profile') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
