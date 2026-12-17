@extends('layouts.app')

@section('title', __('app.nav_home'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $isFiltered = $q !== '' || $city !== '' || $category !== '' || $type !== 'all' || $minRating > 0 || $maxPrice !== null || $sort !== 'latest';
    $featuredServices = $featuredServices ?? collect();
    $featuredReviews = $featuredReviews ?? collect();
    $palettes = [
        ['#4a2c3a', '#9a6a78'],
        ['#3a3350', '#8077a8'],
        ['#2f4a44', '#78a592'],
        ['#523a2c', '#b08a68'],
        ['#2d3f52', '#7896b8'],
        ['#52303a', '#b87884'],
    ];
@endphp

<!-- 1. Hero with Moving Gradient + Corporate 3D Hair Artistry Graphic + Canvas Particles -->
<section class="hero">
    <div class="hero-3d-bg" style="background-image:url('{{ asset('images/real/hero-3d-art.jpg') }}');"></div>
    <canvas id="heroCv"></canvas>
    <div class="hgrain"></div>
    <div class="hvig"></div>
    <div class="wrap hin">
        <h1 class="ht home-hero-title">
            <span class="ln"><span style="--d:.15s">{{ __('app.hero_headline_1') }}</span></span>
            <span class="ln"><span style="--d:.32s">{{ __('app.hero_headline_2') }}</span></span>
        </h1>
        <p class="hp rvl" style="--d:.75s">{{ $isRtl ? 'قیمت خدمات را ببین، نوبت بگیر و با بیعانه‌ی کوچک قطعی کن.' : __('app.hero_subtitle') }}</p>
        <div class="hc rvl" style="--d:.95s">
            <a href="{{ route('salons.index') }}" class="btn">{{ __('app.book_appointment') }}</a>
            <a href="{{ route('mobile.hub') }}" class="btn ghost">{{ __('app.discipline_mobile') }}</a>
        </div>
    </div>
    <div class="scue"><i></i></div>
</section>

@if($isFiltered)
<!-- Filtered Results View (keeps URL search & filter queries functional) -->
<section class="sx">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>{{ __('app.directory_title') }}</h2>
                <p class="lead">{{ __('app.directory_subtitle') }}</p>
            </div>
            <a href="{{ route('home') }}" class="lnk">{{ $isRtl ? 'حذف فیلترها' : 'Reset Filters' }}</a>
        </div>

        @if($salons->isNotEmpty())
            <div class="pgrid" style="margin-bottom:40px;">
                @foreach($salons as $idx => $salon)
                    <x-provider-card :provider="$salon" type="salon" :index="$idx" :instant="true" />
                @endforeach
            </div>
        @endif

        @if($stylists->isNotEmpty())
            <div class="bgrid">
                @foreach($stylists as $idx => $stylist)
                    @php
                        $firstPhoto = $stylist->photos()->first();
                        $stylistPool = [
                            asset('images/real/stylist-1.jpg'),
                            asset('images/real/stylist-2.jpg'),
                            asset('images/real/stylist-3.jpg'),
                            asset('images/real/stylist-4.jpg'),
                        ];
                        $portraitUrl = $firstPhoto
                            ? route('photos.show', $firstPhoto)
                            : $stylistPool[((int) $stylist->id + $idx) % count($stylistPool)];
                    @endphp
                    <div>
                        <a href="{{ route('stylists.show', $stylist->slug) }}" class="bcd tap">
                            <div class="bcm" style="background-image:url('{{ $portraitUrl }}');">
                                <span class="tag">{{ __('app.nav_mobile_short') }}</span>
                            </div>
                            <div class="b">{{ $stylist->displayName() }}</div>
                            <div class="mute sm">{{ __('app.categories.' . $stylist->specialty) }}</div>
                            <div class="faint sm">{{ $stylist->displayCity() }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        @if($salons->isEmpty() && $stylists->isEmpty())
            <div class="empty">{{ __('app.no_providers_found') }}</div>
        @endif
    </div>
</section>
@else
<!-- 2. Exact Services Section (.srows) from index.html -->
<section class="sx">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>{{ __('app.nav_services') }}</h2>
                <p class="lead">{{ $isRtl ? 'از کوتاهی تا میکاپ مجلسی، با قیمت روشن قبل از رزرو.' : __('app.services_and_prices') }}</p>
            </div>
        </div>
        <div class="srows">
            @foreach($featuredServices as $svc)
                @php
                    $owner = $svc->serviceable;
                    $url = $owner instanceof \App\Models\Salon
                        ? route('salons.show', $owner->slug)
                        : ($owner instanceof \App\Models\MobileStylist ? route('stylists.show', $owner->slug) : route('salons.index'));
                @endphp
                <a href="{{ $url }}" class="srow">
                    <span class="sn">{{ $svc->displayName() }}</span>
                    <span class="sd">{{ $svc->displayDescription() ?: ($owner?->displayName() . ' • ' . __('app.duration_mins', ['mins' => $svc->duration_minutes])) }}</span>
                    <span class="sp">{{ $isRtl ? 'از ' : '' }}{{ number_format((float) $svc->price) }} {{ __('app.currency') }}</span>
                </a>
            @endforeach
        </div>
        <div class="more">
            <a href="{{ route('services.index') }}" class="lnk">{{ __('app.all_services_link') }}</a>
        </div>
    </div>
</section>

<!-- 3. Exact Top Salons Horizontal Swipe Section (.hs + .pc.pcw) from index.html -->
<section class="sx">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>{{ __('app.top_salons_title') }}</h2>
                <p class="lead">{{ __('app.top_salons_subtitle') }}</p>
            </div>
            <a href="{{ route('salons.index') }}" class="lnk">{{ __('app.all_salons_link') }}</a>
        </div>
        <div class="hs" data-keep="hsal">
            @foreach($salons as $idx => $salon)
                <x-provider-card :provider="$salon" type="salon" class="pcw" :index="$idx" />
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Exact Barbers / Mobile Stylists Horizontal Swipe Section (.hs + .bcd) from index.html -->
<section class="sx">
    <div class="wrap">
        <div class="sh">
            <div>
                <h2>{{ __('app.nav_stylists') }}</h2>
                <p class="lead">{{ $isRtl ? 'با تخصص هر آرایشگر آشنا شو و نوبتت را مستقیم بگیر.' : __('app.stylist_comes_desc') }}</p>
            </div>
            <a href="{{ route('mobile.hub') }}" class="lnk">{{ __('app.all_stylists_link') }}</a>
        </div>
        <div class="hs" data-keep="hbar">
            @foreach($stylists as $idx => $stylist)
                @php
                    $firstPhoto = $stylist->photos()->first();
                    $stylistPool = [
                        asset('images/real/stylist-1.jpg'),
                        asset('images/real/stylist-2.jpg'),
                        asset('images/real/stylist-3.jpg'),
                        asset('images/real/stylist-4.jpg'),
                    ];
                    $portraitUrl = $firstPhoto
                        ? route('photos.show', $firstPhoto)
                        : $stylistPool[((int) $stylist->id + $idx) % count($stylistPool)];
                @endphp
                <a href="{{ route('stylists.show', $stylist->slug) }}" class="bcd tap">
                    <div class="bcm" style="background-image:url('{{ $portraitUrl }}');">
                        <span class="tag">{{ __('app.nav_mobile_short') }}</span>
                    </div>
                    <div class="b">{{ $stylist->displayName() }}</div>
                    <div class="mute sm">{{ __('app.categories.' . $stylist->specialty) }}</div>
                    <div class="faint sm">{{ $stylist->displayCity() }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Mobile Stylist Split Section (.split + .mfv) — Moved up before 3-Step & Reviews -->
<section class="sx">
    <div class="wrap split">
        <div class="mfv" style="background-image:linear-gradient(to top,rgba(27,17,21,.45),rgba(27,17,21,.15)),url('{{ asset('images/real/mobile-feature.jpg') }}');background-size:cover;background-position:center;">
        </div>
        <div>
            <h2 class="h1" style="margin-bottom:14px">{{ __('app.stylist_comes_title') }}</h2>
            <p class="mute" style="max-width:42ch;margin-bottom:26px">{{ __('app.stylist_comes_desc') }}</p>
            <a href="{{ route('mobile.hub') }}" class="btn">{{ __('app.browse_mobile_stylists_btn') }}</a>
        </div>
    </div>
</section>

<!-- 6. 3-Step Reservation Guide — Placed directly before Customer Feedbacks -->
<section class="sx">
    <div class="wrap">
        <div class="sh"><h2>{{ $isRtl ? 'رزرو در سه قدم' : __('app.how_it_works_title') }}</h2></div>
        <div class="steps">
            <div class="step">
                <div class="nm">{{ $isRtl ? '۱' : '1' }}</div>
                <h3>{{ $isRtl ? 'انتخاب' : __('app.step_1_title') }}</h3>
                <p class="mute">{{ $isRtl ? 'آرایشگاه، آرایشگر و خدمت را با قیمت دقیق انتخاب کن.' : __('app.step_1_desc') }}</p>
            </div>
            <div class="step">
                <div class="nm">{{ $isRtl ? '۲' : '2' }}</div>
                <h3>{{ $isRtl ? 'رزرو' : __('app.step_2_title') }}</h3>
                <p class="mute">{{ $isRtl ? 'ساعت خالی را بردار و بیعانه‌ی کوچک را پرداخت کن تا نوبتت قطعی شود.' : __('app.step_2_desc') }}</p>
            </div>
            <div class="step">
                <div class="nm">{{ $isRtl ? '۳' : '3' }}</div>
                <h3>{{ $isRtl ? 'حضور' : __('app.step_3_title') }}</h3>
                <p class="mute">{{ $isRtl ? 'با پیامک یادآوری سر وقت برس. اگر ساعتت پر بود، در لیست انتظار می‌مانی و با لغو هر نوبت، نوبت به تو می‌رسد.' : __('app.step_3_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- 7. Customer Feedbacks / Reviews Section -->
@if($featuredReviews->isNotEmpty())
<section class="sx">
    <div class="wrap">
        <div class="sh"><h2>{{ $isRtl ? 'نظر مشتری‌ها' : __('app.client_reviews') }}</h2></div>
        <div class="hs" data-keep="hrev">
            @foreach($featuredReviews as $rev)
                <div class="quote">
                    <p>«{{ $rev->comment ?: __('app.review_submitted_success') }}»</p>
                    <div class="meta">
                        <x-star-rating :rating="$rev->rating" />
                        <span class="sm mute">{{ $rev->customer?->name }}، {{ $rev->reviewable?->displayName() }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 8. Exact Salon Owner CTA Band (.band) from index.html -->
<section class="sx">
    <div class="wrap band">
        <h2>{{ __('app.own_a_salon_title') }}</h2>
        <p>{{ __('app.own_a_salon_desc') }}</p>
        <a href="{{ route('register', ['role' => 'salon_owner']) }}" class="btn">{{ __('app.register_salon_btn') }}</a>
    </div>
</section>
@endif

<!-- Exact Hero Ambient Particle & Moving Gradient Canvas Animation -->
<script>
(function () {
    var cv = document.getElementById('heroCv');
    if (!cv || !cv.getContext) return;
    var ctx = cv.getContext('2d'), dpr = Math.min(2, window.devicePixelRatio || 1), W = 0, H = 0;
    var pts = Array.from({ length: 56 }, function () {
        return {
            x: Math.random(), y: Math.random(), r: 0.8 + Math.random() * 2.1,
            vx: (Math.random() - 0.5) * 0.00012, vy: -0.00007 - Math.random() * 0.00014,
            a: 0.22 + Math.random() * 0.6, p: Math.random() * 6
        };
    });
    function size() {
        W = cv.clientWidth; H = cv.clientHeight;
        cv.width = W * dpr; cv.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    size();
    window.addEventListener('resize', size);
    function glow(x, y, r, c) {
        var g = ctx.createRadialGradient(x, y, 0, x, y, r);
        g.addColorStop(0, c);
        g.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
    }
    function loop(ts) {
        if (!document.body.contains(cv)) return;
        ctx.clearRect(0, 0, W, H);
        var t = ts / 1000;
        glow(W * (0.55 + 0.32 * Math.sin(t * 0.65)), H * (0.35 + 0.25 * Math.cos(t * 0.55)), Math.max(W, H) * 0.58, 'rgba(205,176,137,.28)');
        glow(W * (0.40 + 0.30 * Math.cos(t * 0.58)), H * (0.62 + 0.24 * Math.sin(t * 0.62)), Math.max(W, H) * 0.56, 'rgba(176,84,126,.32)');
        glow(W * (0.50 + 0.26 * Math.sin(t * 0.48 + 1.8)), H * (0.45 + 0.22 * Math.cos(t * 0.52)), Math.max(W, H) * 0.46, 'rgba(145,108,78,.22)');
        pts.forEach(function (p) {
            p.x += p.vx * 16; p.y += p.vy * 16;
            if (p.y < -0.02) { p.y = 1.02; p.x = Math.random(); }
            if (p.x < -0.02) p.x = 1.02;
            if (p.x > 1.02) p.x = -0.02;
            var a = p.a * (0.5 + 0.5 * Math.sin(t * 1.1 + p.p));
            ctx.beginPath();
            ctx.arc(p.x * W, p.y * H, p.r, 0, 6.283);
            ctx.fillStyle = 'rgba(232,208,172,' + a + ')';
            ctx.fill();
        });
        requestAnimationFrame(loop);
    }
    requestAnimationFrame(loop);
})();
</script>
@endsection
