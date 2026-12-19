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
                <label class="l">{{ __('app.name_en') }}</label>
                <input type="text" name="display_name_en" value="{{ old('display_name_en', $stylist?->display_name_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.name_fa') }}</label>
                <input type="text" name="display_name_fa" value="{{ old('display_name_fa', $stylist?->display_name_fa) }}" required dir="rtl" data-persian-field class="inp">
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
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $stylist?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $stylist?->city_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $stylist?->city_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.coverage_areas_en') }}</label>
                <input type="text" name="coverage_areas_en" value="{{ old('coverage_areas_en', $stylist?->coverage_areas_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.coverage_areas_fa') }}</label>
                <input type="text" name="coverage_areas_fa" value="{{ old('coverage_areas_fa', $stylist?->coverage_areas_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.max_radius_km') }}</label>
                <input type="number" name="max_radius_km" min="1" max="200" value="{{ old('max_radius_km', $stylist?->max_radius_km ?? 15) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.travel_fee_in_toman') }}</label>
                <input type="number" name="travel_fee" step="1" min="0" value="{{ old('travel_fee', $stylist?->travel_fee ?? 0) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.bio_en') }}</label>
                <textarea name="bio_en" rows="2" class="inp">{{ old('bio_en', $stylist?->bio_en) }}</textarea>
            </div>
            <div>
                <label class="l">{{ __('app.bio_fa') }}</label>
                <textarea name="bio_fa" rows="2" dir="rtl" data-persian-field class="inp">{{ old('bio_fa', $stylist?->bio_fa) }}</textarea>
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
