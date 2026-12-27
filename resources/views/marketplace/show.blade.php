@extends('layouts.app')

@section('title', $provider->displayName())

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $isSalon = $providerType === 'salon';
    $categoryKey = $isSalon ? $provider->category : $provider->specialty;
    $rating = $provider->averageRating();
    $reviews = $provider->visibleReviews;
    $services = $provider->activeServices;
    $photos = $provider->photos;
    $bgImage = $photos->first()
        ? route('photos.show', $photos->first())
        : $provider->fallbackPhotoUrl();

    $isCustomer = auth()->check() && auth()->user()->role === 'customer';
    $isSignedInOtherRole = auth()->check() && ! $isCustomer;
    $pendingDepositBooking = $isCustomer ? \App\Models\Booking::pendingDepositReviewFor(auth()->user()) : null;
    $ctaLabel = $isCustomer
        ? ($isRtl ? 'رزرو' : 'Book')
        : ($isRtl ? 'ورود برای رزرو' : 'Sign in to Book');
    $bottomCtaLabel = $isCustomer
        ? __('app.book_appointment')
        : ($isRtl ? 'ورود برای رزرو نوبت' : 'Sign in to Book Appointment');

    // Prepare 7 upcoming day chips (Gregorian / English-friendly, no Persian calendar dates)
    $upcomingDays = [];
    for ($i = 0; $i < 7; $i++) {
        $d = now()->addDays($i);
        $upcomingDays[] = [
            'date' => $d->format('Y-m-d'),
            'top' => $i === 0 ? ($isRtl ? 'امروز' : 'Today') : ($i === 1 ? ($isRtl ? 'فردا' : 'Tomorrow') : $d->format('D')),
            'num' => $d->format('d'),
            'label' => $d->format('D, M d'),
        ];
    }

    $servicesPayload = $services->map(fn ($s) => [
        'id' => $s->id,
        'name' => $s->displayName(),
        'duration' => (int) $s->duration_minutes,
        'price' => (float) $s->price,
        'deposit' => (float) $s->deposit_amount,
    ])->values();
@endphp

<!-- Exact Salon / Stylist Detail Sheet Layout from index.html -->
<div class="wrap" style="padding-top:34px;padding-bottom:70px;max-width:820px;">
    <div class="card" style="overflow:hidden;border-radius:20px;">
        <!-- Top Grab Bar + Hero Cover + Close/Back Button -->
        <div class="grab" style="margin-bottom:8px"></div>
        <div class="hero-s" style="background-image:url('{{ $bgImage }}');">
            <div class="pcg" style="opacity:.45"></div>
            <a href="{{ $isSalon ? route('salons.index') : route('mobile.hub') }}" class="ib" aria-label="بستن">
                <svg class="ic" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </a>
        </div>

        <!-- Salon Info Block -->
        <div class="pad" style="padding:22px 24px 24px;">
            <div class="big" style="font-weight:300;font-size:28px">{{ $provider->displayName() }}</div>
            <div class="mute sm" style="margin-top:4px">
                <svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                {{ $provider->displayCity() }}@if($isSalon && $provider->displayAddress())، {{ $provider->displayAddress() }}@elseif(! $isSalon && $provider->displayCoverageAreas())، {{ $provider->displayCoverageAreas() }}@endif
            </div>

            <div class="meta" style="margin:10px 0">
                <x-star-rating :rating="$rating" :count="$reviews->count()" />
                <span class="tag">{{ __('app.categories.' . $categoryKey) }}</span>
            </div>

            <div class="sm mute">
                <svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                @if($isSalon)
                    {{ $provider->opening_hours }}
                @else
                    {{ __('app.travel_fee_label') }}: {{ number_format((float) $provider->travel_fee) }} {{ __('app.currency') }}
                    • {{ $provider->is_available ? __('app.available_now') : __('app.unavailable_now') }}
                @endif
            </div>

            @if($summary = $provider->displayDescription())
                <p class="mute" style="margin-top:10px">{{ $summary }}</p>
            @endif

            @if($pendingDepositBooking)
                <div class="row" style="border-color:var(--warn);margin-top:14px;flex-wrap:wrap">
                    <span class="tag warn">!</span>
                    <span class="sm grow">{{ __('app.pending_deposit_review_block', ['code' => $pendingDepositBooking->booking_code]) }}</span>
                    <a href="{{ route('customer.bookings.index') }}#booking-{{ $pendingDepositBooking->id }}" class="btn alt s tap">
                        {{ __('app.view_pending_booking_link') }}
                    </a>
                </div>
            @endif

            <!-- Exact 3-Tab Segmented Control (خدمات | گالری / اطلاعات | نظرات) -->
            <div class="seg" style="margin-top:18px">
                <button type="button" data-stab="svc" onclick="switchDetailTab('svc')" class="tap on">{{ __('app.nav_services') }}</button>
                <button type="button" data-stab="info" onclick="switchDetailTab('info')" class="tap">{{ $isRtl ? 'گالری و اطلاعات' : 'Gallery & Info' }}</button>
                <button type="button" data-stab="rev" onclick="switchDetailTab('rev')" class="tap">{{ $isRtl ? 'نظرات' : 'Reviews' }} ({{ $reviews->count() }})</button>
            </div>

            <!-- TAB 1: Services List (Exact .row cards with price + CTA button) -->
            <div id="detail-pane-svc">
                @forelse($services as $service)
                    <div class="row" style="flex-wrap:wrap">
                        <div class="grow">
                            <div class="b">{{ $service->displayName() }}</div>
                            @if($service->displayDescription())
                                <div class="mute sm" style="margin-top:2px">{{ $service->displayDescription() }}</div>
                            @endif
                            <div class="faint sm">{{ __('app.duration_mins', ['mins' => $service->duration_minutes]) }}</div>
                        </div>
                        <b>{{ number_format((float) $service->price) }} {{ __('app.currency') }}</b>
                        @if($isCustomer)
                            <button type="button" onclick="openBookingModal({{ $service->id }})" class="btn s tap">{{ $ctaLabel }}</button>
                        @elseif($isSignedInOtherRole)
                            <span class="tag" style="font-size:11px">{{ $isRtl ? 'نیازمند حساب مشتری' : 'Customer account required' }}</span>
                        @else
                            <a href="{{ route('login') }}" class="btn s tap">{{ $ctaLabel }}</a>
                        @endif
                    </div>
                @empty
                    <div class="empty">{{ __('app.no_providers_found') }}</div>
                @endforelse
            </div>

            <!-- TAB 2: Portfolio Gallery, Contact & Deposit Info -->
            <div id="detail-pane-info" class="hidden">
                <div class="row">
                    <div class="grow">
                        <div class="b">{{ __('app.phone') }}</div>
                        <div class="mute sm" dir="ltr">{{ $provider->phone }}</div>
                    </div>
                    <a href="tel:{{ $provider->phone }}" class="btn alt s tap">{{ $isRtl ? 'تماس' : 'Call' }}</a>
                </div>

                @if($provider->deposit_card_info)
                    <div class="card pad" style="margin-bottom:14px">
                        <div class="b sm" style="margin-bottom:6px">{{ __('app.deposit_instructions') }}</div>
                        <div class="mute sm" style="white-space:pre-line">{{ $provider->deposit_card_info }}</div>
                    </div>
                @endif

                @if($photos->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" style="margin-top:12px">
                        @foreach($photos as $photo)
                            <div class="card" style="overflow:hidden">
                                <img src="{{ route('photos.show', $photo) }}" alt="{{ $photo->displayCaption() }}" style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block">
                                @if($photo->displayCaption() || $photo->displayDescription())
                                    <div style="padding:8px 10px">
                                        @if($photo->displayCaption())
                                            <div class="b sm">{{ $photo->displayCaption() }}</div>
                                        @endif
                                        @if($photo->displayDescription())
                                            <div class="mute sm" style="margin-top:2px">{{ $photo->displayDescription() }}</div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @auth
                    <div class="card pad" style="margin-top:16px">
                        <div class="b sm" style="margin-bottom:8px">{{ __('app.report_provider') }}</div>
                        <form method="POST" action="{{ route('reports.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            <input type="hidden" name="reportable_type" value="{{ $providerType }}">
                            <input type="hidden" name="reportable_id" value="{{ $provider->id }}">
                            <input type="text" name="reason" required placeholder="{{ __('app.report_reason') }}" class="inp">
                            <input type="text" name="details" required placeholder="{{ __('app.report_details') }}" class="inp">
                            <div class="sm:col-span-2">
                                <button type="submit" class="btn ghost s tap">{{ __('app.submit_report') }}</button>
                            </div>
                        </form>
                    </div>
                @endauth
            </div>

            <!-- TAB 3: Reviews -->
            <div id="detail-pane-rev" class="hidden">
                <div class="card pad" style="margin-bottom:14px;border-color:rgba(205,176,137,.25)">
                    <div class="mute sm">
                        {{ $isRtl
                            ? 'ثبت نظر و امتیاز فقط برای مشتریانی امکان‌پذیر است که نوبت خود را تکمیل کرده‌اند (از بخش «نوبت‌های من»).'
                            : 'Only customers who have completed their appointment can submit a rating and review (from My Bookings).' }}
                    </div>
                </div>
                @forelse($reviews as $review)
                    <div class="row" style="align-items:flex-start">
                        <span class="av" style="background:#7a4a66">{{ mb_substr(trim($review->customer->name), 0, 1) ?: '؟' }}</span>
                        <div class="grow">
                            <div class="meta">
                                <b>{{ $review->customer->name }}</b>
                                <x-star-rating :rating="$review->rating" />
                            </div>
                            <div class="mute sm" style="margin-top:4px">{{ $review->comment ?: __('app.review_submitted_success') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="empty">{{ __('app.no_reviews_yet') }}</div>
                @endforelse
            </div>
        </div>

        <!-- Sticky Bottom CTA Bar inside Detail Sheet -->
        <div class="sfoot">
            @if($isCustomer)
                <button type="button" onclick="openBookingModal(null)" class="btn block tap">{{ $bottomCtaLabel }}</button>
            @elseif($isSignedInOtherRole)
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn ghost block tap">
                    {{ $isRtl ? 'شما با نقش ' . __('app.roles.' . auth()->user()->role) . ' وارد شده‌اید — برای رزرو با حساب مشتری وارد شوید' : 'Signed in as ' . __('app.roles.' . auth()->user()->role) . ' — Sign in as Customer to Book' }}
                </a>
            @else
                <a href="{{ route('login') }}" class="btn block tap">{{ $bottomCtaLabel }}</a>
            @endif
        </div>
    </div>
</div>

@if($isCustomer)
<!-- Exact Multi-Step Booking & Payment Gateway Modal Sheet from index.html -->
<div id="bookingSheetWrap" class="swrap hidden">
    <div class="scrim" onclick="closeBookingModal()"></div>
    <div class="sheet tall">
        <div class="grab"></div>

        <!-- Modal Header (Back/Close + Title) -->
        <div class="shead">
            <button type="button" id="sheetBackBtn" onclick="stepBackOrClose()" class="ib tap" style="width:38px;height:38px" aria-label="Back">
                <svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <h3 id="sheetTitle">{{ __('app.book_appointment') }}</h3>
        </div>

        <!-- Progress Dots (4 Steps: Service -> Date & Time -> Summary -> Payment Gateway) -->
        <div id="sheetDots" class="dots">
            <i class="on" data-dot="1"></i>
            <i data-dot="2"></i>
            <i data-dot="3"></i>
            <i data-dot="4"></i>
        </div>

        <!-- Real Laravel Form Submitted on Step 4 (Payment Gateway Confirmation) -->
        <form id="realBookingForm" method="POST" action="{{ route('customer.bookings.store') }}" enctype="multipart/form-data" class="flex-1 flex flex-col overflow-hidden">
            @csrf
            <input type="hidden" name="provider_type" value="{{ $providerType }}">
            <input type="hidden" name="provider_id" value="{{ $provider->id }}">
            <input type="hidden" name="service_id" id="bf_service_id" value="">
            <input type="hidden" name="appointment_at" id="bf_appointment_at" value="">

            <div class="sbody" style="padding:4px 18px 18px;">
                <!-- STEP 1: کدام خدمت؟ (Choose Service) -->
                <div id="bstep-1">
                    <div class="b" style="margin-bottom:12px">{{ $isRtl ? 'کدام خدمت؟' : __('app.select_service') }}</div>
                    @foreach($services as $svc)
                        <button type="button" data-svc-btn="{{ $svc->id }}" onclick="pickService({{ $svc->id }})"
                                class="row tap" style="width:100%">
                            <div class="grow">
                                <div class="b">{{ $svc->displayName() }}</div>
                                <div class="mute sm">{{ __('app.duration_mins', ['mins' => $svc->duration_minutes]) }}</div>
                            </div>
                            <b>{{ number_format((float) $svc->price) }} {{ __('app.currency') }}</b>
                        </button>
                    @endforeach
                </div>

                <!-- STEP 2: چه روزی؟ چه ساعتی؟ (Day Chips + 3-Column Time Slots + Waitlist Box) -->
                <div id="bstep-2" class="hidden">
                    <div class="b" style="margin-bottom:8px">{{ $isRtl ? 'چه روزی؟' : __('app.pick_date_label') }}</div>
                    <div class="hs" style="margin-bottom:6px;padding-bottom:10px;">
                        @foreach($upcomingDays as $idx => $day)
                            <button type="button" data-day-btn="{{ $day['date'] }}" data-day-label="{{ $day['label'] }}"
                                    onclick="pickDay('{{ $day['date'] }}', '{{ $day['label'] }}')"
                                    class="dchip tap {{ $idx === 0 ? 'on' : '' }}">
                                {{ $day['top'] }}<b>{{ $day['num'] }}</b>
                            </button>
                        @endforeach
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin:8px 0 4px">
                        <div class="b">{{ $isRtl ? 'چه ساعتی؟' : __('app.available_slots_label') }}</div>
                        <span id="sheetQuotaBadge" class="tag hidden" style="font-size:11px"></span>
                    </div>
                    <div class="mute sm" style="margin-bottom:10px">{{ __('app.waitlist_slot_booked_hint') }}</div>
                    <div id="sheetSlotsGrid" class="slots"></div>
                    <div id="sheetSlotsEmpty" class="hidden empty" style="padding:20px 10px">{{ __('app.no_slots_available') }}</div>

                    @if(! $isSalon)
                        <label class="l">{{ __('app.your_address_mobile') }}</label>
                        <textarea name="customer_address" id="bf_address" required class="inp" placeholder="{{ $isRtl ? 'آدرس کامل محل برای اعزام آرایشگر سیار' : 'Full home visit address...' }}"></textarea>
                    @endif

                    <label class="l">{{ __('app.notes_optional') }}</label>
                    <input type="text" name="customer_notes" id="bf_notes" class="inp" placeholder="{{ $isRtl ? 'توضیح اختیاری برای آرایشگر...' : 'Optional notes...' }}">

                    <!-- Real Waitlist Join Callout (Activates when clicking a booked/full slot) -->
                    <div id="waitlistBox" class="card pad center hidden" style="margin-top:16px;border-color:var(--acc)">
                        <div class="sm b" id="waitlistBoxTitle" style="color:var(--acc);margin-bottom:6px"></div>
                        <div class="mute sm" style="margin-bottom:10px">
                            {{ $isRtl ? 'اگر این نوبت لغو شود، بلافاصله از طریق ایمیل و اعلان به نفر اول لیست انتظار پیشنهاد می‌شود.' : 'If this slot is cancelled, the first person in the waitlist is emailed and notified immediately.' }}
                        </div>
                        <button type="button" onclick="submitRealWaitlist()" id="waitlistJoinBtn" class="btn alt s tap">
                            {{ $isRtl ? 'عضویت در لیست انتظار این ساعت' : 'Join Waitlist for This Slot' }}
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Booking Summary & Policy (Matches Screenshot 5) -->
                <div id="bstep-3" class="hidden">
                    <div class="card pad">
                        <div class="b">{{ $provider->displayName() }}</div>
                        <div class="hr"></div>
                        <div class="kv"><span class="mute">{{ __('app.service_label') }}</span><b id="sum_service">—</b></div>
                        <div class="kv"><span class="mute">{{ __('app.when_label') }}</span><b id="sum_when" dir="ltr">—</b></div>
                        @if(! $isSalon && (float) $provider->travel_fee > 0)
                            <div class="kv"><span class="mute">{{ __('app.travel_fee_label') }}</span><b>{{ number_format((float) $provider->travel_fee) }} {{ __('app.currency') }}</b></div>
                        @endif
                        <div class="hr"></div>
                        <div class="kv"><span class="mute">{{ __('app.price_label') }}</span><b id="sum_price">—</b></div>
                        <div class="kv"><span class="mute">{{ $isRtl ? 'بیعانه‌ی امروز' : __('app.deposit_label') }}</span><b id="sum_deposit" style="color:var(--acc)">—</b></div>
                        <div class="kv"><span class="mute">{{ $isRtl ? 'باقی‌مانده در آرایشگاه' : 'Remaining at Salon' }}</span><b id="sum_remain">—</b></div>
                    </div>
                    <div class="mute sm" style="padding:16px 6px">
                        <svg class="ic" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>
                        {{ $isRtl ? 'تا ۲ ساعت قبل از نوبت می‌توانی لغو کنی و بیعانه به کیف پولت برمی‌گردد. اگر آرایشگاه لغو کند، بیعانه کامل برمی‌گردد.' : 'Cancel up to 2 hours before your visit for a full deposit refund.' }}
                    </div>
                </div>

                <!-- STEP 4: Payment Gateway Sandbox Redirect -->
                <div id="bstep-4" class="hidden">
                    <input type="hidden" name="payment_method" value="sandbox">
                    <div class="cardm">
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <div class="sm" style="opacity:.8">{{ $isRtl ? 'مبلغ بیعانه (درگاه آنلاین سندباکس)' : 'Advance Payment (Online Sandbox)' }}</div>
                            <span class="tag" style="border-color:var(--acc);color:var(--acc);font-weight:700">SANDBOX</span>
                        </div>
                        <div class="big" id="pay_amount" style="font-size:30px;font-weight:300;margin-top:6px">—</div>
                        <div class="sm" id="pay_title" style="opacity:.8;margin-top:6px">—</div>
                    </div>
                </div>
            </div>

            <!-- Sticky Modal Footer Actions -->
            <div class="sfoot">
                <button type="button" id="sheetCancelBtn" onclick="closeBookingModal()" class="btn ghost tap hidden">{{ $isRtl ? 'انصراف' : 'Cancel' }}</button>
                <button type="button" id="sheetNextBtn" onclick="nextBookingStep()" class="btn tap" disabled>{{ $isRtl ? 'ادامه' : 'Continue' }}</button>
                <button type="submit" id="sheetSubmitBtn" class="btn tap hidden" style="flex:2">{{ $isRtl ? 'ورود به درگاه پرداخت (سندباکس)' : 'Proceed to Payment Sandbox' }}</button>
            </div>
        </form>

        <!-- Hidden real Waitlist submission form (Task 8) -->
        <form id="realWaitlistForm" method="POST" action="{{ route('customer.waitlist.store') }}" class="hidden">
            @csrf
            <input type="hidden" name="provider_type" value="{{ $providerType }}">
            <input type="hidden" name="provider_id" value="{{ $provider->id }}">
            <input type="hidden" name="service_id" id="wl_service_id" value="">
            <input type="hidden" name="appointment_at" id="wl_appointment_at" value="">
            <input type="hidden" name="customer_address" id="wl_address" value="">
            <input type="hidden" name="customer_notes" id="wl_notes" value="">
        </form>
    </div>
</div>
@endif

<script>
function switchDetailTab(tab) {
    ['svc', 'info', 'rev'].forEach(function (k) {
        var pane = document.getElementById('detail-pane-' + k);
        var btn = document.querySelector('[data-stab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
}

@if($isCustomer)
(function () {
    var services = @json($servicesPayload);
    var travelFee = {{ $isSalon ? 0 : (float) $provider->travel_fee }};
    var isSalon = {{ $isSalon ? 'true' : 'false' }};
    var currency = @json(__('app.currency'));
    var providerName = @json($provider->displayName());
    var slotsEndpoint = @json(route('providers.slots', ['type' => $providerType, 'id' => $provider->id]));
    var isRtl = {{ $isRtl ? 'true' : 'false' }};

    var state = {
        step: 1,
        serviceId: null,
        date: @json($upcomingDays[0]['date']),
        dayLabel: @json($upcomingDays[0]['label']),
        time: null,
        waitlistDatetime: null,
        waitlistTime: null
    };

    function fmt(n) {
        return Number(n || 0).toLocaleString('en-US') + ' ' + currency;
    }

    function currentService() {
        return services.find(function (s) { return Number(s.id) === Number(state.serviceId); }) || null;
    }

    function renderModalStep() {
        [1, 2, 3, 4].forEach(function (n) {
            var el = document.getElementById('bstep-' + n);
            if (el) el.classList.toggle('hidden', state.step !== n);
            var dot = document.querySelector('[data-dot="' + n + '"]');
            if (dot) dot.classList.toggle('on', state.step === n);
        });

        var titleEl = document.getElementById('sheetTitle');
        var dotsEl = document.getElementById('sheetDots');
        var backBtn = document.getElementById('sheetBackBtn');
        var nextBtn = document.getElementById('sheetNextBtn');
        var cancelBtn = document.getElementById('sheetCancelBtn');
        var submitBtn = document.getElementById('sheetSubmitBtn');

        if (state.step === 4) {
            titleEl.textContent = isRtl ? 'درگاه پرداخت' : 'Payment Gateway';
            dotsEl.classList.add('hidden');
            backBtn.innerHTML = '<svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 5l7 7-7 7"/></svg>';
            nextBtn.classList.add('hidden');
            cancelBtn.classList.remove('hidden');
            submitBtn.classList.remove('hidden');
        } else {
            titleEl.textContent = isRtl ? 'رزرو نوبت' : 'Book Appointment';
            dotsEl.classList.remove('hidden');
            backBtn.innerHTML = state.step > 1
                ? '<svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 5l7 7-7 7"/></svg>'
                : '<svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6l12 12M18 6L6 18"/></svg>';
            nextBtn.classList.remove('hidden');
            cancelBtn.classList.add('hidden');
            submitBtn.classList.add('hidden');
        }

        var svc = currentService();
        if (state.step === 1) {
            nextBtn.disabled = !svc;
            nextBtn.textContent = isRtl ? 'ادامه' : 'Continue';
        } else if (state.step === 2) {
            nextBtn.disabled = !state.time;
            nextBtn.textContent = isRtl ? 'ادامه' : 'Continue';
        } else if (state.step === 3 && svc) {
            var total = svc.price + travelFee;
            var rem = Math.max(0, total - svc.deposit);
            document.getElementById('sum_service').textContent = svc.name;
            document.getElementById('sum_when').textContent = state.date + ' ' + state.time;
            document.getElementById('sum_price').textContent = fmt(total);
            document.getElementById('sum_deposit').textContent = fmt(svc.deposit);
            document.getElementById('sum_remain').textContent = fmt(rem);
            nextBtn.disabled = false;
            nextBtn.textContent = (isRtl ? 'پرداخت بیعانه ' : 'Pay Deposit ') + fmt(svc.deposit);
        } else if (state.step === 4 && svc) {
            document.getElementById('pay_amount').textContent = fmt(svc.deposit);
            document.getElementById('pay_title').textContent = (isRtl ? 'بیعانه‌ی ' : 'Deposit for ') + svc.name + '، ' + providerName;
            var refInp = document.getElementById('bf_deposit_ref');
            if (refInp && !refInp.value) {
                refInp.value = 'TRX-' + Math.floor(100000 + Math.random() * 900000);
            }
        }
    }

    async function loadSlots() {
        var grid = document.getElementById('sheetSlotsGrid');
        var emptyEl = document.getElementById('sheetSlotsEmpty');
        if (!grid) return;
        grid.innerHTML = '<div class="mute sm" style="grid-column:1/-1;text-align:center;padding:14px">' + (isRtl ? 'در حال بارگذاری...' : 'Loading slots...') + '</div>';
        emptyEl.classList.add('hidden');
        state.time = null;
        state.waitlistDatetime = null;
        state.waitlistTime = null;
        document.getElementById('bf_appointment_at').value = '';
        var wlBox = document.getElementById('waitlistBox');
        if (wlBox) wlBox.classList.add('hidden');
        renderModalStep();

        try {
            var url = slotsEndpoint + '?date=' + encodeURIComponent(state.date) + '&service_id=' + encodeURIComponent(state.serviceId || '');
            var res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            var data = await res.json();
            grid.innerHTML = '';

            var quotaBadge = document.getElementById('sheetQuotaBadge');
            if (quotaBadge) {
                if (data.remaining_today === null || typeof data.remaining_today === 'undefined') {
                    quotaBadge.classList.add('hidden');
                } else if (data.remaining_today <= 0) {
                    quotaBadge.textContent = @json(__('app.no_reservations_left_today'));
                    quotaBadge.style.borderColor = 'var(--bad)';
                    quotaBadge.style.color = 'var(--bad)';
                    quotaBadge.classList.remove('hidden');
                } else {
                    quotaBadge.textContent = (isRtl ? 'ظرفیت باقی‌مانده: ' : 'Remaining: ') + data.remaining_today;
                    quotaBadge.style.borderColor = 'var(--line2)';
                    quotaBadge.style.color = 'var(--acc)';
                    quotaBadge.classList.remove('hidden');
                }
            }

            var slots = data.slots || [];
            if (!slots.length) {
                emptyEl.textContent = data.daily_limit_message || @json(__('app.no_slots_available'));
                emptyEl.classList.remove('hidden');
                return;
            }
            slots.forEach(function (sl) {
                var btn = document.createElement('button');
                btn.type = 'button';
                if (sl.available) {
                    btn.textContent = sl.time;
                    btn.className = 'slot tap';
                    btn.addEventListener('click', function () {
                        state.time = sl.time;
                        state.waitlistDatetime = null;
                        state.waitlistTime = null;
                        document.getElementById('bf_appointment_at').value = sl.datetime;
                        grid.querySelectorAll('.slot').forEach(function (b) { b.classList.remove('on'); });
                        btn.classList.add('on');
                        if (wlBox) wlBox.classList.add('hidden');
                        renderModalStep();
                    });
                } else if (sl.booked) {
                    btn.innerHTML = '<span>' + sl.time + '</span><span style="display:block;font-size:10px;opacity:.8">' + (isRtl ? 'لیست انتظار' : 'Waitlist') + '</span>';
                    btn.className = 'slot tap';
                    btn.style.cssText = 'border-style:dashed;color:var(--mute);opacity:.88';
                    btn.addEventListener('click', function () {
                        state.time = null;
                        state.waitlistDatetime = sl.datetime;
                        state.waitlistTime = sl.time;
                        document.getElementById('bf_appointment_at').value = '';
                        grid.querySelectorAll('.slot').forEach(function (b) { b.classList.remove('on'); });
                        btn.classList.add('on');
                        if (wlBox) {
                            wlBox.classList.remove('hidden');
                            var wlTitle = document.getElementById('waitlistBoxTitle');
                            if (wlTitle) {
                                wlTitle.textContent = isRtl
                                    ? ('ساعت ' + sl.time + ' رزرو شده است — عضویت در لیست انتظار')
                                    : ('Slot ' + sl.time + ' is booked — Join Waitlist');
                            }
                        }
                        renderModalStep();
                    });
                } else {
                    btn.textContent = sl.time;
                    btn.className = 'slot full';
                }
                grid.appendChild(btn);
            });
        } catch (e) {
            emptyEl.classList.remove('hidden');
        }
    }

    window.openBookingModal = function (preselectedServiceId) {
        var wrap = document.getElementById('bookingSheetWrap');
        if (!wrap) return;
        wrap.classList.remove('hidden');
        document.body.classList.add('noscroll');
        if (preselectedServiceId) {
            window.pickService(preselectedServiceId);
            state.step = 2;
            renderModalStep();
            loadSlots();
        } else {
            state.step = 1;
            renderModalStep();
        }
    };

    window.closeBookingModal = function () {
        var wrap = document.getElementById('bookingSheetWrap');
        if (wrap) wrap.classList.add('hidden');
        document.body.classList.remove('noscroll');
    };

    window.pickService = function (id) {
        state.serviceId = id;
        document.getElementById('bf_service_id').value = id;
        document.querySelectorAll('[data-svc-btn]').forEach(function (b) {
            b.classList.toggle('sel-on', Number(b.dataset.svcBtn) === Number(id));
        });
        renderModalStep();
    };

    window.pickDay = function (dateStr, labelStr) {
        state.date = dateStr;
        state.dayLabel = labelStr;
        document.querySelectorAll('[data-day-btn]').forEach(function (b) {
            b.classList.toggle('on', b.dataset.dayBtn === dateStr);
        });
        loadSlots();
    };

    window.nextBookingStep = function () {
        if (state.step === 1 && !state.serviceId) return;
        if (state.step === 2) {
            if (!state.time) return;
            if (!isSalon) {
                var addr = document.getElementById('bf_address');
                if (addr && !addr.value.trim()) {
                    addr.focus();
                    return;
                }
            }
        }
        state.step = Math.min(4, state.step + 1);
        renderModalStep();
        if (state.step === 2) {
            loadSlots();
        }
    };

    window.stepBackOrClose = function () {
        if (state.step <= 1) {
            window.closeBookingModal();
            return;
        }
        state.step--;
        renderModalStep();
    };

    window.submitRealWaitlist = function () {
        if (!state.serviceId || !state.waitlistDatetime) return;
        if (!isSalon) {
            var addr = document.getElementById('bf_address');
            if (addr && !addr.value.trim()) {
                addr.focus();
                return;
            }
            document.getElementById('wl_address').value = addr ? addr.value.trim() : '';
        }
        var notesEl = document.getElementById('bf_notes');
        document.getElementById('wl_service_id').value = state.serviceId;
        document.getElementById('wl_appointment_at').value = state.waitlistDatetime;
        document.getElementById('wl_notes').value = notesEl ? notesEl.value.trim() : '';
        document.getElementById('realWaitlistForm').submit();
    };
})();
@endif
</script>
@endsection
