@extends('layouts.app')

@section('title', __('app.stylist_dashboard_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="wrap" style="padding-top:20px;padding-bottom:90px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:16px;">
        <div>
            <h1>{{ __('app.stylist_dashboard_title') }}</h1>
            @if($stylist)
                <div class="meta" style="margin-top:6px">
                    <x-status-badge :status="$stylist->status" />
                    @if($stylist->admin_note)
                        <span class="mute sm">{{ $stylist->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($stylist && $stylist->status === 'approved')
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="btn ghost s">{{ __('app.view_public_listing_btn') }}</a>
        @endif
    </div>

    @if($stylist && $stylist->status === 'pending')
        <div class="row" style="border-color:var(--warn);margin-bottom:18px;">
            <span class="sm">⏳ {{ __('app.pending_approval_banner') }}</span>
        </div>
    @elseif($stylist && $stylist->status === 'approved')
        <div class="row" style="border-color:var(--ok);margin-bottom:18px;">
            <span class="grow sm">✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('stylists.show', $stylist->slug) }}" class="lnk">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="statg">
        <div class="card stat"><span class="mute sm">{{ __('app.total_bookings') }}</span><b>{{ $stats['total'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.pending_confirmations') }}</span><b>{{ $stats['awaiting'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.confirmed_bookings') }}</span><b>{{ $stats['confirmed'] }}</b></div>
        @php
            $remainingToday = $stylist ? $stylist->remainingBookingsOn(now()) : 5;
            $dailyLimit = $stylist ? $stylist->dailyBookingLimit() : 5;
        @endphp
        <div class="card stat">
            <span class="mute sm">{{ __('app.remaining_today_label') }}</span>
            @if($remainingToday === null)
                <b style="color:var(--ok)">∞ {{ __('app.unlimited_label') }}</b>
            @elseif($remainingToday === 0)
                <b style="color:var(--bad);font-size:15px">{{ __('app.no_reservations_left_today') }}</b>
            @else
                <b>{{ $remainingToday }} / {{ $dailyLimit }}</b>
            @endif
        </div>
    </div>

    @if($stylist)
        @php
            $isPro = $stylist->isProActive();
            $activePlan = $stylist->activeProPlanMeta();
        @endphp
        <div class="row" style="margin-bottom:18px;border-color:{{ $isPro ? 'var(--ok)' : 'var(--warn)' }};{{ $isPro ? 'background:rgba(134,201,168,.07);' : '' }}flex-wrap:wrap">
            <div class="grow">
                <div class="b sm" style="color:{{ $isPro ? 'var(--ok)' : 'var(--warn)' }}">
                    @if($isPro)
                        ✓ {{ __('app.pro_active_title', ['plan' => $activePlan ? ($isRtl ? $activePlan['name_fa'] : $activePlan['name_en']) : 'PRO']) }}
                    @else
                        {{ __('app.stylist_free_tier_title') }}
                    @endif
                </div>
                <div class="mute sm" style="margin-top:3px">
                    @if($isPro)
                        {{ __('app.pro_active_desc', ['until' => $stylist->pro_expires_at->format('Y-m-d')]) }}
                    @else
                        {{ __('app.stylist_free_tier_desc') }}
                    @endif
                </div>
            </div>
            <button type="button" onclick="switchStylistTab('subscription')" class="btn s tap" style="{{ $isPro ? 'background:var(--ok);color:#0f2419;' : '' }}">
                {{ $isPro ? ($isRtl ? '★ پرو فعال (مدیریت)' : '★ Pro Active (Manage)') : ($isRtl ? 'مشاهده پلن‌های پرو و خرید' : 'View Pro Plans') }}
            </button>
        </div>
    @endif

    <!-- Horizontal Sub-Menu Tabs -->
    <div class="panel-tabs" role="tablist">
        <button type="button" data-stab="profile" onclick="switchStylistTab('profile')" class="on">{{ __('app.stylist_profile_tab') }}</button>
        @if($stylist)
            <button type="button" data-stab="services" onclick="switchStylistTab('services')">{{ __('app.stylist_services_tab') }} ({{ $services->count() }})</button>
            <button type="button" data-stab="gallery" onclick="switchStylistTab('gallery')">{{ __('app.portfolio_gallery_title') }} ({{ $photos->count() }})</button>
            <button type="button" data-stab="blocks" onclick="switchStylistTab('blocks')">{{ $isRtl ? 'برنامه کاری' : 'Working Schedule' }}</button>
            <button type="button" data-stab="requests" onclick="switchStylistTab('requests')">{{ __('app.stylist_requests_tab') }} ({{ $bookings->count() }})</button>
            <button type="button" data-stab="subscription" onclick="switchStylistTab('subscription')" @if($stylist->isProActive()) class="pro-pill" style="background:rgba(134,201,168,.18);color:var(--ok);font-weight:700" @endif>
                {{ $stylist->isProActive() ? '✓ ' : '★ ' }}{{ __('app.salon_subscription_tab') }}
            </button>
        @endif
    </div>

    <!-- TAB 1: Service Area & Profile (Strictly Read-Only Summary -> Separate Edit Page) -->
    <div id="stylist-pane-profile" class="card pad">
        <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom:12px">
            <h2 class="big">{{ __('app.stylist_profile_tab') }}</h2>
            <a href="{{ route('stylist.profile.edit') }}" class="btn s tap">
                {{ $stylist ? ($isRtl ? 'ویرایش پروفایل و محدوده' : 'Edit Profile & Coverage') : ($isRtl ? 'تکمیل پروفایل' : 'Set Up Profile') }}
            </a>
        </div>

        @if($stylist)
            <div id="stylistSummaryBox" class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="padding:4px 0">
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'نام نمایشی' : 'Display Name' }}</div>
                        <div class="b">{{ $stylist->displayName() }}</div>
                    </div>
                    <span class="tag {{ $stylist->is_available ? 'ok' : 'warn' }}">
                        {{ $stylist->is_available ? ($isRtl ? 'آماده پذیرش' : 'Available') : ($isRtl ? 'غیرفعال موقت' : 'Paused') }}
                    </span>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.specialty_label') }} • {{ __('app.phone') }}</div>
                        <div class="b">{{ __('app.categories.' . $stylist->specialty) }} • <span dir="ltr">{{ $stylist->phone }}</span></div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'شهر و مناطق تحت پوشش' : 'City & Coverage Areas' }}</div>
                        <div class="b">{{ $stylist->displayCity() }} — {{ $stylist->displayCoverageAreas() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.max_radius_km') }} • {{ __('app.travel_fee') }}</div>
                        <div class="b">{{ $stylist->max_radius_km }} km • {{ number_format((float) $stylist->travel_fee) }} {{ __('app.currency') }}</div>
                    </div>
                </div>
            </div>
        @else
            <p class="mute sm">{{ __('app.create_stylist_prompt') }}</p>
        @endif
    </div>

    @if($stylist)
        <div id="stylist-pane-services" class="hidden">
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('stylist.services.store'),
                'updateRouteName' => 'stylist.services.update',
                'deleteRouteName' => 'stylist.services.delete',
            ])
        </div>

        <div id="stylist-pane-gallery" class="hidden">
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('stylist.photos.store'),
                'deleteRouteName' => 'stylist.photos.delete',
            ])
        </div>

        <div id="stylist-pane-blocks" class="hidden">
            @include('partials.time-blocks-manager', [
                'provider' => $stylist,
                'scheduleRoute' => route('stylist.schedule.save'),
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('stylist.time_blocks.store'),
                'deleteRouteName' => 'stylist.time_blocks.delete',
            ])
        </div>

        <div id="stylist-pane-requests" class="hidden">
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'stylist.bookings.status',
            ])
        </div>

        <div id="stylist-pane-subscription" class="hidden space-y-4">
            <div class="card pad">
                <h2 class="big" style="margin-bottom:6px">★ {{ __('app.salon_subscription_tab') }}</h2>
                <p class="mute sm">
                    {{ $isRtl
                        ? 'آرایشگران سیار در پلن رایگان حداکثر ۵ رزرو در روز دارند. با ارتقا به اشتراک پرو، محدودیت روزانه برداشته شده و در رتبه‌های بالاتر نمایش داده می‌شوید.'
                        : 'Free mobile stylists can accept up to 5 reservations per day. Upgrade to Stylist Pro anytime via the Nobatino Company sandbox gateway for unlimited daily bookings and priority ranking.' }}
                </p>
                @if($stylist->pro_last_payment_ref)
                    <div class="row" style="margin-top:12px;margin-bottom:0;border-color:var(--ok)">
                        <span class="tag ok">✓</span>
                        <span class="sm">{{ $isRtl ? 'آخرین پرداخت موفق:' : 'Last Pro Payment:' }} <b dir="ltr">{{ $stylist->pro_last_payment_ref }}</b></span>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach(($subscriptionPlans ?? []) as $plan)
                    <div class="card pad flex flex-col" style="border-color:{{ ! empty($plan['popular']) ? 'var(--acc)' : 'var(--line)' }}">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px">
                            <span class="b" style="font-size:17px">{{ $isRtl ? $plan['name_fa'] : $plan['name_en'] }}</span>
                            <span class="tag" style="{{ ! empty($plan['popular']) ? 'border-color:var(--acc);color:var(--acc)' : '' }}">{{ $isRtl ? $plan['badge_fa'] : $plan['badge_en'] }}</span>
                        </div>
                        <div class="big" style="color:var(--acc);font-size:24px;margin-bottom:4px">
                            {{ number_format((float) $plan['price']) }} {{ __('app.currency') }}
                        </div>
                        <div class="mute sm" style="margin-bottom:14px">
                            {{ $plan['duration_days'] }} {{ $isRtl ? 'روز • رزرو روزانه نامحدود' : 'days • Unlimited daily reservations' }}
                        </div>
                        <div class="hr" style="margin:0 0 12px"></div>
                        <ul class="space-y-2 sm mute grow" style="margin-bottom:18px;list-style:none;padding:0">
                            @foreach(($isRtl ? $plan['benefits_fa'] : $plan['benefits_en']) as $benefit)
                                <li><span style="color:var(--ok);margin-inline-end:6px">✓</span>{{ $benefit }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('stylist.subscription.sandbox.show', $plan['key']) }}" class="btn {{ ! empty($plan['popular']) ? '' : 'alt' }} block tap">
                            {{ __('app.subscribe_pro_btn') }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function switchStylistTab(tab) {
    ['profile', 'services', 'gallery', 'blocks', 'requests', 'subscription'].forEach(function (k) {
        var pane = document.getElementById('stylist-pane-' + k);
        var btn = document.querySelector('[data-stab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) {
            btn.classList.toggle('on', k === tab);
            if (btn.classList.contains('pro-pill')) {
                btn.style.background = (k === tab) ? 'var(--ok)' : 'rgba(134,201,168,.18)';
                btn.style.color = (k === tab) ? '#0f2419' : 'var(--ok)';
            }
        }
    });
    try { sessionStorage.setItem('nobatino_stylist_tab', tab); } catch (e) {}
}
(function () {
    try {
        var params = new URLSearchParams(window.location.search);
        var qTab = params.get('tab');
        var saved = qTab || sessionStorage.getItem('nobatino_stylist_tab');
        if (saved && document.getElementById('stylist-pane-' + saved)) switchStylistTab(saved);
    } catch (e) {}
})();
</script>
@endsection
