@extends('layouts.app')

@section('title', __('app.discipline_mobile'))

@section('content')
<!-- Mobile Stylist Hub (سیار — Real DB Mobile Stylists Only, No Sample Pouya Kazemi Card) -->
<div class="max-w-[1120px] mx-auto px-5 sm:px-8 py-10 space-y-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[36px] font-bold v-text leading-tight">
                {{ __('app.discipline_mobile') }}
            </h1>
            <p class="mt-1 text-sm v-muted">
                {{ __('app.stylist_comes_title') }}
            </p>
        </div>

        @if(config('app.demo_login_enabled') && auth()->check())
            <a href="{{ route('profile.edit') }}#role-switch-card"
               title="{{ __('app.switch_role_demo') }}"
               class="w-11 h-11 rounded-full border v-border-strong v-surface flex items-center justify-center v-text hover:border-[var(--v-acc)] transition">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 7h12l-3-3M17 17H5l3 3"/>
                </svg>
            </a>
        @endif
    </div>

    <!-- Approved Mobile Stylists Cards -->
    @if($stylists->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($stylists as $stylist)
                @php
                    $initial = mb_substr(trim($stylist->displayName()), 0, 1) ?: '؟';
                @endphp
                <div class="v-card v-card-hover p-6 flex flex-col justify-between transition">
                    <div>
                        <div class="flex items-center gap-3.5">
                            <span class="w-13 h-13 rounded-full flex items-center justify-center text-lg font-semibold shrink-0"
                                  style="width:52px;height:52px;background: #8D6347; color: #FFFDF9;">
                                {{ $initial }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-base font-bold v-text truncate">{{ $stylist->displayName() }}</h2>
                                <div class="text-xs v-muted truncate">
                                    {{ __('app.categories.' . $stylist->specialty) }}
                                </div>
                                <div class="mt-1">
                                    <x-star-rating :rating="$stylist->averageRating()" :count="$stylist->visibleReviews()->count()" />
                                </div>
                            </div>
                        </div>

                        <div class="my-4 border-t v-border"></div>

                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="v-muted">{{ __('app.travel_fee_label') }}</span>
                                <strong class="v-text font-semibold">{{ number_format((float) $stylist->travel_fee) }} {{ __('app.currency') }}</strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="v-muted">{{ __('app.city') }}</span>
                                <strong class="v-text font-semibold">{{ $stylist->displayCity() }}</strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="v-muted">{{ __('app.max_radius_km') }}</span>
                                <span class="v-text-secondary">{{ __('app.coverage_radius', ['km' => $stylist->max_radius_km]) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('stylists.show', $stylist->slug) }}"
                           class="w-full min-h-[46px] v-btn-primary text-sm inline-flex items-center justify-center">
                            {{ __('app.send_request_btn') }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="v-card p-10 text-center text-sm v-muted">
            {{ __('app.no_providers_found') }}
        </div>
    @endif

    <!-- My Mobile Requests Section (درخواست‌های من) -->
    <div class="space-y-4 pt-2">
        <h2 class="text-xl font-bold v-text">{{ __('app.my_mobile_requests_title') }}</h2>

        @auth
            @if(auth()->user()->role === 'customer')
                @forelse($myMobileRequests as $reqBooking)
                    <div class="v-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2.5">
                                <span class="font-semibold v-text text-sm">
                                    {{ $reqBooking->service?->displayName() }} • {{ $reqBooking->bookable?->displayName() }}
                                </span>
                                <x-status-badge :status="$reqBooking->status" />
                            </div>
                            <div class="text-xs v-muted">
                                <span dir="ltr">{{ $reqBooking->appointment_at->format('Y-m-d H:i') }}</span>
                                @if($reqBooking->customer_address)
                                    • {{ $reqBooking->customer_address }}
                                @endif
                            </div>
                            <div class="text-xs v-acc-text font-medium">
                                {{ number_format((float) $reqBooking->total_price) }} {{ __('app.currency') }}
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('bookings.chat.show', $reqBooking) }}" class="v-btn-primary px-4 py-2 text-xs">
                                {{ __('app.chat_call_btn') }}
                            </a>
                            <a href="{{ route('customer.bookings.index') }}" class="v-btn-outline px-4 py-2 text-xs">
                                {{ __('app.nav_my_bookings') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="v-card p-10 text-center text-sm v-muted space-y-2">
                        <svg class="mx-auto opacity-45" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/>
                        </svg>
                        <div>{{ __('app.no_mobile_requests_yet') }}</div>
                    </div>
                @endforelse
            @else
                <div class="v-card p-6 text-xs v-muted">
                    {{ __('app.only_customers_can_book') }}
                </div>
            @endif
        @else
            <div class="v-card p-8 text-center space-y-3">
                <p class="text-sm v-muted">{{ __('app.login_to_book') }}</p>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center v-btn-primary px-6 py-2.5 text-xs">
                    {{ __('app.nav_login') }}
                </a>
            </div>
        @endauth
    </div>
</div>
@endsection
