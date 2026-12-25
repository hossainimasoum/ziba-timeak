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
                <label class="l">{{ $isRtl ? 'نام سالن *' : 'Salon Name *' }}</label>
                <input type="text" name="name" value="{{ old('name', $salon?->displayName()) }}" required class="inp" placeholder="{{ $isRtl ? 'نام سالن (فارسی یا انگلیسی)' : 'Salon name (English or Persian)' }}">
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
                <label class="l">{{ $isRtl ? 'شهر *' : 'City *' }}</label>
                <input type="text" name="city" value="{{ old('city', $salon?->displayCity()) }}" required class="inp" placeholder="{{ $isRtl ? 'مثلاً سمنان یا تهران' : 'e.g. Semnan or Tehran' }}">
            </div>
            <div>
                <label class="l">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $salon?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="inp">
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ $isRtl ? 'آدرس *' : 'Address *' }}</label>
                <input type="text" name="address" value="{{ old('address', $salon?->displayAddress()) }}" required class="inp" placeholder="{{ $isRtl ? 'آدرس کامل سالن' : 'Full salon address' }}">
            </div>
            <div>
                <label class="l">{{ __('app.opening_hours') }}</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $salon?->opening_hours ?? '09:00 - 21:00') }}" required dir="ltr" class="inp">
            </div>
            <div>
                <label class="l">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $salon?->deposit_card_info) }}" class="inp">
            </div>
            <div class="sm:col-span-2">
                <label class="l">{{ $isRtl ? 'توضیحات (اختیاری)' : 'Description (Optional)' }}</label>
                <textarea name="description" rows="2" class="inp" placeholder="{{ $isRtl ? 'توضیحات سالن به فارسی یا انگلیسی...' : 'Salon description in English or Persian...' }}">{{ old('description', $salon?->displayDescription()) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                <a href="{{ route('salon.dashboard') }}" class="btn ghost s">{{ $isRtl ? 'انصراف' : 'Cancel' }}</a>
                <button type="submit" class="btn s tap">{{ __('app.save_profile') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
