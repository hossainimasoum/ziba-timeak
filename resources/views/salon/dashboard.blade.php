@extends('layouts.app')

@section('title', __('app.salon_dashboard_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'fa'; @endphp
<div class="wrap" style="padding-top:20px;padding-bottom:90px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:16px;">
        <div>
            <h1>{{ __('app.salon_dashboard_title') }}</h1>
            @if($salon)
                <div class="meta" style="margin-top:6px">
                    <x-status-badge :status="$salon->status" />
                    @if($salon->admin_note)
                        <span class="mute sm">{{ $salon->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($salon && $salon->status === 'approved')
            <a href="{{ route('salons.show', $salon->slug) }}" class="btn ghost s">{{ __('app.view_public_listing_btn') }}</a>
        @endif
    </div>

    @if($salon && $salon->status === 'pending')
        <div class="row" style="border-color:var(--warn);margin-bottom:18px;">
            <span class="sm">⏳ {{ __('app.pending_approval_banner') }}</span>
        </div>
    @elseif($salon && $salon->status === 'approved')
        <div class="row" style="border-color:var(--ok);margin-bottom:18px;">
            <span class="grow sm">✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('salons.show', $salon->slug) }}" class="lnk">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="statg">
        <div class="card stat"><span class="mute sm">{{ __('app.total_bookings') }}</span><b>{{ $stats['total'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.pending_confirmations') }}</span><b>{{ $stats['awaiting'] }}</b></div>
        <div class="card stat"><span class="mute sm">{{ __('app.confirmed_bookings') }}</span><b>{{ $stats['confirmed'] }}</b></div>
        @php
            $remainingToday = $salon ? $salon->remainingBookingsOn(now()) : 20;
            $dailyLimit = $salon ? $salon->dailyBookingLimit() : 20;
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

    @if($salon)
        @php
            $isPro = $salon->isProActive();
            $activePlan = $salon->activeProPlanMeta();
        @endphp
        <div class="row" style="margin-bottom:18px;border-color:{{ $isPro ? 'var(--ok)' : 'var(--warn)' }};{{ $isPro ? 'background:rgba(134,201,168,.07);' : '' }}flex-wrap:wrap">
            <div class="grow">
                <div class="b sm" style="color:{{ $isPro ? 'var(--ok)' : 'var(--warn)' }}">
                    @if($isPro)
                        ✓ {{ __('app.pro_active_title', ['plan' => $activePlan ? ($isRtl ? $activePlan['name_fa'] : $activePlan['name_en']) : 'PRO']) }}
                    @else
                        {{ __('app.free_tier_title') }}
                    @endif
                </div>
                <div class="mute sm" style="margin-top:3px">
                    @if($isPro)
                        {{ __('app.pro_active_desc', ['until' => $salon->pro_expires_at->format('Y-m-d')]) }}
                    @else
                        {{ __('app.free_tier_desc') }}
                    @endif
                </div>
            </div>
            <button type="button" onclick="switchSalonTab('subscription')" class="btn s tap" style="{{ $isPro ? 'background:var(--ok);color:#0f2419;' : '' }}">
                {{ $isPro ? ($isRtl ? '★ پرو فعال (مدیریت)' : '★ Pro Active (Manage)') : ($isRtl ? 'مشاهده پلن‌های پرو و خرید' : 'View Pro Plans') }}
            </button>
        </div>
    @endif

    <!-- Horizontal Sub-Menu Tabs (Instead of Long Vertical Stack) -->
    <div class="panel-tabs" role="tablist">
        <button type="button" data-ptab="profile" onclick="switchSalonTab('profile')" class="on">{{ __('app.salon_info_tab') }}</button>
        @if($salon)
            <button type="button" data-ptab="services" onclick="switchSalonTab('services')">{{ __('app.salon_services_tab') }} ({{ $services->count() }})</button>
            <button type="button" data-ptab="gallery" onclick="switchSalonTab('gallery')">{{ __('app.portfolio_gallery_title') }} ({{ $photos->count() }})</button>
            <button type="button" data-ptab="blocks" onclick="switchSalonTab('blocks')">{{ $isRtl ? 'برنامه کاری' : 'Working Schedule' }}</button>
            <button type="button" data-ptab="appointments" onclick="switchSalonTab('appointments')">{{ __('app.salon_appointments_tab') }} ({{ $bookings->count() }})</button>
            <button type="button" data-ptab="customers" onclick="switchSalonTab('customers')">{{ __('app.salon_customers_tab') }}</button>
            <button type="button" data-ptab="subscription" onclick="switchSalonTab('subscription')" @if($salon->isProActive()) class="pro-pill" style="background:rgba(134,201,168,.18);color:var(--ok);font-weight:700" @endif>
                {{ $salon->isProActive() ? '✓ ' : '★ ' }}{{ __('app.salon_subscription_tab') }}
            </button>
        @endif
    </div>

    <!-- TAB 1: Salon Profile (Strictly Read-Only Summary -> Separate Edit Page) -->
    <div id="salon-pane-profile" class="card pad">
        <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom:12px">
            <h2 class="big">{{ __('app.salon_info_tab') }}</h2>
            <a href="{{ route('salon.profile.edit') }}" class="btn s tap">
                {{ $salon ? ($isRtl ? 'ویرایش اطلاعات سالن' : 'Edit Salon Profile') : ($isRtl ? 'تکمیل اطلاعات سالن' : 'Set Up Salon Profile') }}
            </a>
        </div>

        @if($salon)
            <div id="salonSummaryBox" class="grid grid-cols-1 sm:grid-cols-2 gap-3" style="padding:4px 0">
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'نام سالن' : 'Salon Name' }}</div>
                        <div class="b">{{ $salon->displayName() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.category_label') }}</div>
                        <div class="b">{{ __('app.categories.' . $salon->category) }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ $isRtl ? 'شهر و آدرس' : 'City & Address' }}</div>
                        <div class="b">{{ $salon->displayCity() }} — {{ $salon->displayAddress() }}</div>
                    </div>
                </div>
                <div class="row" style="margin-bottom:0">
                    <div class="grow">
                        <div class="mute sm">{{ __('app.phone') }} • {{ __('app.opening_hours') }}</div>
                        <div class="b" dir="ltr">{{ $salon->phone }} • {{ $salon->opening_hours }}</div>
                    </div>
                </div>
                @if($salon->deposit_card_info)
                    <div class="row sm:col-span-2" style="margin-bottom:0">
                        <div class="grow">
                            <div class="mute sm">{{ __('app.deposit_card_info_label') }}</div>
                            <div class="sm">{{ $salon->deposit_card_info }}</div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <p class="mute sm">{{ __('app.create_salon_prompt') }}</p>
        @endif
    </div>

    @if($salon)
        <div id="salon-pane-services" class="hidden">
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('salon.services.store'),
                'updateRouteName' => 'salon.services.update',
                'deleteRouteName' => 'salon.services.delete',
            ])
        </div>

        <div id="salon-pane-gallery" class="hidden">
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('salon.photos.store'),
                'deleteRouteName' => 'salon.photos.delete',
            ])
        </div>

        <div id="salon-pane-blocks" class="hidden">
            @include('partials.time-blocks-manager', [
                'provider' => $salon,
                'scheduleRoute' => route('salon.schedule.save'),
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('salon.time_blocks.store'),
                'deleteRouteName' => 'salon.time_blocks.delete',
            ])
        </div>

        <div id="salon-pane-appointments" class="hidden">
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'salon.bookings.status',
            ])
        </div>

        <div id="salon-pane-customers" class="hidden card pad">
            <h2 class="big" style="margin-bottom:14px">{{ __('app.salon_customers_tab') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-start">
                    <thead style="border-bottom:1px solid var(--line)" class="sm mute">
                        <tr>
                            <th class="py-3 text-start">{{ __('app.customer_name') }}</th>
                            <th class="py-3 text-start">{{ __('app.phone') }}</th>
                            <th class="py-3 text-start">{{ __('app.email') }}</th>
                            <th class="py-3 text-start">{{ __('app.bookings_history') }}</th>
                            <th class="py-3 text-start">{{ __('app.last_visit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $entry)
                            <tr style="border-bottom:1px solid var(--line)">
                                <td class="py-3 b">{{ $entry['customer']?->name }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['customer']?->phone }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['customer']?->email }}</td>
                                <td class="py-3">{{ $entry['count'] }}</td>
                                <td class="py-3 mute" dir="ltr">{{ $entry['latest_at']?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">{{ __('app.no_bookings_yet') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="salon-pane-subscription" class="hidden space-y-4">
            <div class="card pad">
                <h2 class="big" style="margin-bottom:6px">★ {{ __('app.salon_subscription_tab') }}</h2>
                <p class="mute sm">
                    {{ $isRtl
                        ? 'هر سالن پس از ثبت‌نام ۱ ماه استفاده رایگان و نامحدود دارد. پس از پایان ماه اول، پلن رایگان حداکثر ۲۰ رزرو در روز دارد؛ با خرید اشتراک پرو از درگاه شرکت نوبتینو، محدودیت روزانه برداشته شده و مزایای ویژه فعال می‌شود.'
                        : 'Every salon receives 1 month of unlimited usage upon sign-up. Afterward, free accounts allow up to 20 reservations per day. Upgrade to Pro anytime via the Nobatino Company sandbox gateway for unlimited daily reservations and premium benefits.' }}
                </p>
                @if($salon->pro_last_payment_ref)
                    <div class="row" style="margin-top:12px;margin-bottom:0;border-color:var(--ok)">
                        <span class="tag ok">✓</span>
                        <span class="sm">{{ $isRtl ? 'آخرین پرداخت موفق:' : 'Last Pro Payment:' }} <b dir="ltr">{{ $salon->pro_last_payment_ref }}</b></span>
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
                        <a href="{{ route('salon.subscription.sandbox.show', $plan['key']) }}" class="btn {{ ! empty($plan['popular']) ? '' : 'alt' }} block tap">
                            {{ __('app.subscribe_pro_btn') }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function switchSalonTab(tab) {
    ['profile', 'services', 'gallery', 'blocks', 'appointments', 'customers', 'subscription'].forEach(function (k) {
        var pane = document.getElementById('salon-pane-' + k);
        var btn = document.querySelector('[data-ptab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) {
            btn.classList.toggle('on', k === tab);
            if (btn.classList.contains('pro-pill')) {
                btn.style.background = (k === tab) ? 'var(--ok)' : 'rgba(134,201,168,.18)';
                btn.style.color = (k === tab) ? '#0f2419' : 'var(--ok)';
            }
        }
    });
    try { sessionStorage.setItem('nobatino_salon_tab', tab); } catch (e) {}
}
(function () {
    try {
        var params = new URLSearchParams(window.location.search);
        var qTab = params.get('tab');
        var saved = qTab || sessionStorage.getItem('nobatino_salon_tab');
        if (saved && document.getElementById('salon-pane-' + saved)) switchSalonTab(saved);
    } catch (e) {}
})();
</script>
@endsection
