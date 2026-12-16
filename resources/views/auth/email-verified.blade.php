@extends('layouts.app')

@section('title', $approved ? __('app.email_approved_page_title') : __('app.email_not_approved_page_title'))

@section('content')
<div class="max-w-lg mx-auto px-5 sm:px-8 py-16">
    <div class="v-card p-8 sm:p-10 text-center space-y-5">
        @if($approved)
            <div class="mx-auto h-14 w-14 rounded-full v-btn-primary flex items-center justify-center text-2xl font-light">
                ✓
            </div>
            <h1 class="text-2xl sm:text-[28px] font-light v-text">
                {{ __('app.email_approved_page_title') }}
            </h1>
            <p class="text-sm v-muted leading-relaxed">
                {{ __('app.email_approved_page_desc') }}
            </p>
            @if($email)
                <div class="inline-block rounded-[3px] border v-border v-surface-band px-4 py-1.5 text-xs font-mono v-text" dir="ltr">
                    {{ $email }}
                </div>
            @endif
            <div class="pt-3">
                <a href="{{ $dashboardUrl }}" class="inline-flex items-center justify-center w-full h-[45px] v-btn-primary text-sm font-normal">
                    {{ __('app.continue_to_dashboard_btn') }}
                </a>
            </div>
        @else
            <div class="mx-auto h-14 w-14 rounded-full border v-border-strong v-surface-band flex items-center justify-center text-2xl font-light v-text">
                ✕
            </div>
            <h1 class="text-2xl sm:text-[28px] font-light v-text">
                {{ __('app.email_not_approved_page_title') }}
            </h1>
            <p class="text-sm v-muted leading-relaxed">
                {{ __('app.email_not_approved_page_desc') }}
            </p>
            <div class="pt-3">
                <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}"
                   class="inline-flex items-center justify-center w-full h-[45px] v-btn-primary text-sm font-normal">
                    {{ auth()->check() ? __('app.profile_title') : __('app.nav_login') }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
