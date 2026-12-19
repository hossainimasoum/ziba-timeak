@extends('layouts.app')

@section('title', app()->getLocale() === 'fa' ? 'ویرایش اطلاعات سالن' : 'Edit Salon Profile')

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp

<div class="wrap" style="padding-top:24px;padding-bottom:90px;max-width:860px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:18px;">
        <h1>{{ $isRtl ? 'ویرایش اطلاعات سالن' : 'Edit Salon Profile' }}</h1>
        <a href="{{ route('salon.dashboard') }}" class="btn ghost s tap">{{ $isRtl ? 'بازگشت به پنل سالن' : 'Back to Salon Panel' }}</a>
    </div>

    <div class="card pad">
        @if(! $salon)
            <p class="mute sm" style="margin-bottom:14px">{{ __('app.create_salon_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('salon.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="l">{{ __('app.name_en') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $salon?->name_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.name_fa') }}</label>
                <input type="text" name="name_fa" value="{{ old('name_fa', $salon?->name_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.category_label') }}</label>
                <select name="category" required class="inp">
                    @foreach(\App\Models\Salon::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $salon?->category ?? 'unisex') === $cat)>{{ __('app.categories.' . $cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $salon?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $salon?->city_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $salon?->city_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.address_en') }}</label>
                <input type="text" name="address_en" value="{{ old('address_en', $salon?->address_en) }}" required class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.address_fa') }}</label>
                <input type="text" name="address_fa" value="{{ old('address_fa', $salon?->address_fa) }}" required dir="rtl" data-persian-field class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.opening_hours') }}</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $salon?->opening_hours ?? '09:00 - 21:00') }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $salon?->deposit_card_info) }}" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.description_en') }}</label>
                <textarea name="description_en" rows="2" class="inp">{{ old('description_en', $salon?->description_en) }}</textarea>
            </div>
            <div>
                <label class="l">{{ __('app.description_fa') }}</label>
                <textarea name="description_fa" rows="2" dir="rtl" data-persian-field class="inp">{{ old('description_fa', $salon?->description_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                <a href="{{ route('salon.dashboard') }}" class="btn ghost s">{{ $isRtl ? 'انصراف' : 'Cancel' }}</a>
                <button type="submit" class="btn s tap">{{ __('app.save_profile') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
