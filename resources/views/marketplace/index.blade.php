@extends('layouts.app')

@section('title', __('app.nav_home'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $isFiltered = $q !== '' || $city !== '' || $category !== '' || $type !== 'all' || $minRating > 0 || $maxPrice !== null || $sort !== 'latest';
    $featuredServices = $featuredServices ?? collect();
    $featuredReviews = $featuredReviews ?? collect();
@endphp

<!-- Hero with Seamless Looping 3D Swirling Salon Tools Animation -->
<section class="hero">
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
        @guest
        <div class="hc rvl sm:hidden" style="--d:1.08s;margin-top:14px">
            <a href="{{ route('login') }}" class="btn ghost s" style="flex:1">{{ __('app.nav_login') }}</a>
            <a href="{{ route('register') }}" class="btn alt s" style="flex:1;border:1px solid rgba(205,176,137,.35)">{{ __('app.nav_register') }}</a>
        </div>
        @endguest
    </div>
    <div class="scue"><i></i></div>
</section>

@if($isFiltered)
<!-- Filtered Results View -->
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
<!-- 1. آرایشگاه‌های برتر (Top Salons) -->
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

<!-- 2. آرایشگاه داری؟ (Own a Salon?) -->
<section class="sx">
    <div class="wrap band">
        <h2>{{ __('app.own_a_salon_title') }}</h2>
        <p>{{ __('app.own_a_salon_desc') }}</p>
        <a href="{{ route('register', ['role' => 'salon_owner']) }}" class="btn">{{ __('app.register_salon_btn') }}</a>
    </div>
</section>

<!-- 3. آرایشگر به محل تو می‌آید (The Stylist Comes to Your Location) -->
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

<!-- آرایشگرها (Stylists Carousel) -->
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

<!-- خدمات (Services List) -->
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

<!-- نظر مشتری‌ها (Customer Feedbacks — without 3-Step Reservation section) -->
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
@endif

<!-- Seamless Blended 3D Women's & Salon Tools Background Animation with Mouse Move & Click Interaction -->
<script>
(function () {
    var cv = document.getElementById('heroCv');
    var heroEl = cv ? cv.closest('.hero') : null;
    if (!cv || !cv.getContext || !heroEl) return;
    var ctx = cv.getContext('2d');
    var dpr = 1, W = 0, H = 0;

    function resize() {
        dpr = Math.min(2, window.devicePixelRatio || 1);
        W = cv.clientWidth;
        H = cv.clientHeight;
        cv.width = W * dpr;
        cv.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize);

    var LOOP_MS = 14000;
    var TAU = Math.PI * 2;

    // 9 completely distinct tools (0 duplicates!) — predominantly women's beauty & hair tools, distributed across different zones:
    // 0: Salon Blow Dryer
    // 1: Luxury Lipstick
    // 2: Fluffy Makeup Powder/Blush Brush
    // 3: Perfume / Hair Serum Atomizer Flacon
    // 4: Manicure Nail Polish Bottle
    // 5: Women's Hair Curling Wand
    // 6: Oval Vanity Hand Mirror
    // 7: Women's Pintail Parting Comb
    // 8: Delicate Hairstylist Shears
    var anchors = [
        { ax: 0.16, ay: 0.22, ox: 0.055, oy: 0.065, scale: 1.02, dir: 1,  phaseOff: 0.00 },
        { ax: 0.42, ay: 0.18, ox: 0.060, oy: 0.050, scale: 0.90, dir: -1, phaseOff: 0.72 },
        { ax: 0.72, ay: 0.20, ox: 0.065, oy: 0.060, scale: 1.00, dir: 1,  phaseOff: 1.45 },
        { ax: 0.88, ay: 0.42, ox: 0.050, oy: 0.070, scale: 0.94, dir: -1, phaseOff: 2.15 },
        { ax: 0.64, ay: 0.48, ox: 0.070, oy: 0.055, scale: 0.88, dir: 1,  phaseOff: 2.85 },
        { ax: 0.28, ay: 0.46, ox: 0.060, oy: 0.065, scale: 0.96, dir: -1, phaseOff: 3.55 },
        { ax: 0.82, ay: 0.74, ox: 0.055, oy: 0.055, scale: 1.04, dir: 1,  phaseOff: 4.25 },
        { ax: 0.52, ay: 0.76, ox: 0.065, oy: 0.048, scale: 0.92, dir: -1, phaseOff: 4.95 },
        { ax: 0.14, ay: 0.72, ox: 0.050, oy: 0.058, scale: 0.94, dir: 1,  phaseOff: 5.65 }
    ];

    var tools = anchors.map(function (cfg, idx) {
        return {
            type: idx, // Every single tool is unique (0..8)
            ax: cfg.ax,
            ay: cfg.ay,
            ox: cfg.ox,
            oy: cfg.oy,
            baseScale: cfg.scale,
            dir: cfg.dir,
            phaseOff: cfg.phaseOff,
            // Interactive spring physics offsets (mouse move + click impulse)
            px: 0, py: 0,
            vx: 0, vy: 0,
            extraRot: 0,
            vRot: 0,
            screenX: 0,
            screenY: 0
        };
    });

    // Interactive Pointer State
    var pointer = {
        x: 0.5, y: 0.45,
        tx: 0.5, ty: 0.45,
        active: false,
        strength: 0
    };
    var ripples = [];
    var bursts = [];

    function updatePointerFromClient(clientX, clientY) {
        var rect = heroEl.getBoundingClientRect();
        if (!rect.width || !rect.height) return null;
        var nx = (clientX - rect.left) / rect.width;
        var ny = (clientY - rect.top) / rect.height;
        if (nx >= -0.05 && nx <= 1.05 && ny >= -0.05 && ny <= 1.05) {
            pointer.tx = Math.max(0, Math.min(1, nx));
            pointer.ty = Math.max(0, Math.min(1, ny));
            pointer.active = true;
            return { x: pointer.tx * W, y: pointer.ty * H };
        }
        pointer.active = false;
        return null;
    }

    window.addEventListener('mousemove', function (e) {
        updatePointerFromClient(e.clientX, e.clientY);
    }, { passive: true });

    window.addEventListener('touchmove', function (e) {
        if (e.touches && e.touches[0]) {
            updatePointerFromClient(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });

    function triggerClickSwirl(clientX, clientY) {
        var pt = updatePointerFromClient(clientX, clientY);
        if (!pt) return;

        // Expanding soft atmospheric ripple
        ripples.push({ x: pt.x, y: pt.y, r: 8, maxR: Math.min(W, H) * 0.42, alpha: 0.45 });

        // Delicate champagne-rose sparkle particles
        for (var k = 0; k < 16; k++) {
            var ang = (k / 16) * TAU + Math.random() * 0.3;
            var spd = 1.4 + Math.random() * 3.2;
            bursts.push({
                x: pt.x,
                y: pt.y,
                vx: Math.cos(ang) * spd,
                vy: Math.sin(ang) * spd,
                r: 1.1 + Math.random() * 2.0,
                life: 1.0
            });
        }

        // Apply radial + swirling tangential 3D impulse to every tool
        var reach = Math.max(W, H) * 0.55;
        tools.forEach(function (t) {
            var dx = t.screenX - pt.x;
            var dy = t.screenY - pt.y;
            var dist = Math.sqrt(dx * dx + dy * dy) || 1;
            var falloff = Math.max(0.18, 1 - dist / reach);
            var nx = dx / dist;
            var ny = dy / dist;
            // Swirl tangent + gentle outward push
            var tx = -ny * t.dir;
            var ty = nx * t.dir;
            var force = (9 + 15 * falloff) * falloff;
            t.vx += (nx * 0.58 + tx * 0.82) * force;
            t.vy += (ny * 0.58 + ty * 0.82) * force;
            t.vRot += t.dir * (0.09 + 0.18 * falloff);
        });
    }

    heroEl.addEventListener('mousedown', function (e) {
        triggerClickSwirl(e.clientX, e.clientY);
    });
    heroEl.addEventListener('touchstart', function (e) {
        if (e.touches && e.touches[0]) {
            triggerClickSwirl(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });

    // Ambient periodic dust motes
    var motes = Array.from({ length: 30 }, function (_, i) {
        var seed = (i + 1) * 17.13;
        return {
            bx: (Math.sin(seed) * 0.5 + 0.5),
            by: (Math.cos(seed * 1.9) * 0.5 + 0.5),
            rx: 0.03 + (i % 5) * 0.008,
            ry: 0.04 + (i % 4) * 0.01,
            r: 0.7 + (i % 3) * 0.6,
            p: (i / 30) * TAU,
            freq: 1 + (i % 2)
        };
    });

    // Translucent atmospheric background-blended satin & rose-gold shaders
    function makeBlendedFaceGrad(r, lightShift, tintMode) {
        var gx = -r * (0.7 - 0.3 * lightShift);
        var gy = -r * (0.8 - 0.25 * lightShift);
        var g = ctx.createLinearGradient(gx, gy, r * 0.9, r * 0.9);
        if (tintMode === 'rose') {
            g.addColorStop(0, 'rgba(238, 198, 206, 0.54)');
            g.addColorStop(0.38, 'rgba(186, 112, 140, 0.44)');
            g.addColorStop(0.75, 'rgba(104, 52, 76, 0.36)');
            g.addColorStop(1, 'rgba(46, 24, 35, 0.30)');
        } else {
            g.addColorStop(0, 'rgba(244, 224, 196, 0.52)');
            g.addColorStop(0.34, 'rgba(205, 176, 137, 0.44)');
            g.addColorStop(0.72, 'rgba(128, 82, 96, 0.36)');
            g.addColorStop(1, 'rgba(48, 27, 36, 0.28)');
        }
        return g;
    }

    function makeBlendedBevelGrad(r) {
        var g = ctx.createLinearGradient(-r, -r, r, r);
        g.addColorStop(0, 'rgba(72, 40, 54, 0.34)');
        g.addColorStop(0.5, 'rgba(142, 106, 76, 0.32)');
        g.addColorStop(1, 'rgba(34, 19, 26, 0.34)');
        return g;
    }

    function makeBlendedRimStroke(r, nearBoost) {
        var hi = Math.min(0.85, 0.46 + nearBoost * 0.32);
        var g = ctx.createLinearGradient(-r, -r, r, r);
        g.addColorStop(0, 'rgba(250, 232, 206, ' + hi + ')');
        g.addColorStop(0.5, 'rgba(205, 176, 137, 0.24)');
        g.addColorStop(1, 'rgba(90, 51, 70, 0.18)');
        return g;
    }

    function roundRectPath(x, y, w, h, rad) {
        var r = Math.min(rad, Math.abs(w) * 0.5, Math.abs(h) * 0.5);
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    // 0: Women's Salon Blow Dryer (Hair Dryer)
    function drawHairDryer(s, isBevel) {
        ctx.save();
        // Angled ergonomic handle
        ctx.save();
        ctx.translate(-s * 0.08, s * 0.14);
        ctx.rotate(0.24);
        roundRectPath(-s * 0.11, 0, s * 0.22, s * 0.66, s * 0.09);
        ctx.fill();
        if (!isBevel) ctx.stroke();
        ctx.restore();

        // Sleek tapered dryer barrel
        ctx.beginPath();
        ctx.moveTo(-s * 0.48, -s * 0.24);
        ctx.quadraticCurveTo(0, -s * 0.28, s * 0.40, -s * 0.16);
        ctx.lineTo(s * 0.40, s * 0.12);
        ctx.quadraticCurveTo(0, s * 0.24, -s * 0.48, s * 0.20);
        ctx.arc(-s * 0.48, -s * 0.02, s * 0.22, Math.PI * 0.5, -Math.PI * 0.5);
        ctx.closePath();
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Concentrator styling nozzle
        roundRectPath(s * 0.42, -s * 0.13, s * 0.22, s * 0.22, s * 0.05);
        ctx.fill();
        if (!isBevel) {
            ctx.stroke();
            // Rear intake turbine ring detail
            ctx.beginPath();
            ctx.arc(-s * 0.46, -s * 0.02, s * 0.12, 0, TAU);
            ctx.stroke();
        }
        ctx.restore();
    }

    // 1: Luxury Women's Lipstick
    function drawLipstick(s, lightShift, isBevel) {
        ctx.save();
        // Lower gold base tube
        roundRectPath(-s * 0.20, s * 0.08, s * 0.40, s * 0.64, s * 0.07);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Mid metallic inner sleeve
        roundRectPath(-s * 0.155, -s * 0.24, s * 0.31, s * 0.34, s * 0.04);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Angled velvet-rose lipstick bullet
        ctx.beginPath();
        ctx.moveTo(-s * 0.135, -s * 0.24);
        ctx.lineTo(-s * 0.135, -s * 0.56);
        ctx.quadraticCurveTo(-s * 0.02, -s * 0.76, s * 0.135, -s * 0.46);
        ctx.lineTo(s * 0.135, -s * 0.24);
        ctx.closePath();
        if (!isBevel) {
            ctx.save();
            ctx.fillStyle = makeBlendedFaceGrad(s, lightShift, 'rose');
            ctx.fill();
            ctx.stroke();
            ctx.restore();
        } else {
            ctx.fill();
        }
        ctx.restore();
    }

    // 2: Fluffy Makeup Blush / Powder Brush
    function drawMakeupBrush(s, lightShift, isBevel) {
        ctx.save();
        // Plush domed bristle fan head
        ctx.beginPath();
        ctx.moveTo(-s * 0.19, -s * 0.06);
        ctx.bezierCurveTo(-s * 0.46, -s * 0.56, s * 0.46, -s * 0.56, s * 0.19, -s * 0.06);
        ctx.closePath();
        if (!isBevel) {
            ctx.save();
            ctx.fillStyle = makeBlendedFaceGrad(s, lightShift, 'rose');
            ctx.fill();
            ctx.stroke();
            // Delicate bristle contour lines
            ctx.beginPath();
            ctx.moveTo(-s * 0.08, -s * 0.10);
            ctx.quadraticCurveTo(-s * 0.14, -s * 0.38, -s * 0.18, -s * 0.54);
            ctx.moveTo(0, -s * 0.10);
            ctx.lineTo(0, -s * 0.58);
            ctx.moveTo(s * 0.08, -s * 0.10);
            ctx.quadraticCurveTo(s * 0.14, -s * 0.38, s * 0.18, -s * 0.54);
            ctx.stroke();
            ctx.restore();
        } else {
            ctx.fill();
        }

        // Gold ferrule collar
        roundRectPath(-s * 0.19, -s * 0.07, s * 0.38, s * 0.22, s * 0.04);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Tapered wand handle
        ctx.beginPath();
        ctx.moveTo(-s * 0.15, s * 0.15);
        ctx.lineTo(s * 0.15, s * 0.15);
        ctx.lineTo(s * 0.09, s * 0.78);
        ctx.arc(0, s * 0.78, s * 0.09, 0, Math.PI);
        ctx.closePath();
        ctx.fill();
        if (!isBevel) ctx.stroke();
        ctx.restore();
    }

    // 3: Perfume / Hair Serum Atomizer Flacon
    function drawPerfumeBottle(s, lightShift, isBevel) {
        ctx.save();
        // Faceted crystal flacon body
        roundRectPath(-s * 0.38, -s * 0.16, s * 0.76, s * 0.78, s * 0.16);
        ctx.fill();
        if (!isBevel) {
            ctx.stroke();
            // Inner rose-elixir liquid level shimmer
            ctx.save();
            roundRectPath(-s * 0.28, -s * 0.04, s * 0.56, s * 0.56, s * 0.10);
            ctx.fillStyle = makeBlendedFaceGrad(s * 0.7, lightShift, 'rose');
            ctx.fill();
            ctx.restore();
        }

        // Bottle neck collar
        roundRectPath(-s * 0.13, -s * 0.32, s * 0.26, s * 0.16, s * 0.03);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Jewel spherical/faceted stopper cap
        ctx.beginPath();
        ctx.ellipse(0, -s * 0.48, s * 0.20, s * 0.15, 0, 0, TAU);
        ctx.fill();
        if (!isBevel) ctx.stroke();
        ctx.restore();
    }

    // 4: Manicure Nail Polish Bottle
    function drawNailPolish(s, lightShift, isBevel) {
        ctx.save();
        // Tall tapered manicure brush cap
        ctx.beginPath();
        ctx.moveTo(-s * 0.10, -s * 0.72);
        ctx.lineTo(s * 0.10, -s * 0.72);
        ctx.lineTo(s * 0.15, -s * 0.12);
        ctx.lineTo(-s * 0.15, -s * 0.12);
        ctx.closePath();
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Thick glass nail-lacquer bottle base
        roundRectPath(-s * 0.34, -s * 0.12, s * 0.68, s * 0.74, s * 0.12);
        ctx.fill();
        if (!isBevel) {
            ctx.stroke();
            ctx.save();
            roundRectPath(-s * 0.25, 0, s * 0.50, s * 0.52, s * 0.08);
            ctx.fillStyle = makeBlendedFaceGrad(s * 0.6, lightShift, 'rose');
            ctx.fill();
            ctx.restore();
        }
        ctx.restore();
    }

    // 5: Women's Hair Curling Wand / Styling Iron
    function drawCurlingWand(s, isBevel) {
        ctx.save();
        // Cool-tip insulated top
        roundRectPath(-s * 0.06, -s * 0.86, s * 0.12, s * 0.14, s * 0.05);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Heated ceramic rose-gold barrel
        roundRectPath(-s * 0.085, -s * 0.72, s * 0.17, s * 0.84, s * 0.04);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Spring hair-clip lever alongside barrel
        ctx.beginPath();
        ctx.moveTo(s * 0.09, -s * 0.56);
        ctx.lineTo(s * 0.14, s * 0.04);
        ctx.lineTo(s * 0.22, s * 0.14);
        ctx.lineWidth = s * 0.045;
        ctx.lineCap = 'round';
        ctx.strokeStyle = isBevel ? ctx.fillStyle : makeBlendedRimStroke(s, 0.3);
        ctx.stroke();

        // Ergonomic power handle
        roundRectPath(-s * 0.115, s * 0.12, s * 0.23, s * 0.68, s * 0.09);
        ctx.fill();
        if (!isBevel) ctx.stroke();
        ctx.restore();
    }

    // 6: Oval Vanity Hand Mirror
    function drawVanityMirror(s, lightShift, isBevel) {
        var rx = s * 0.48;
        var ry = s * 0.62;
        roundRectPath(-s * 0.08, ry * 0.80, s * 0.16, s * 0.60, s * 0.08);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        ctx.beginPath();
        ctx.ellipse(0, -s * 0.10, rx, ry, 0, 0, TAU);
        ctx.fill();
        if (!isBevel) {
            ctx.stroke();
            ctx.save();
            ctx.beginPath();
            ctx.ellipse(0, -s * 0.10, rx * 0.80, ry * 0.82, 0, 0, TAU);
            var glass = ctx.createLinearGradient(-rx, -ry, rx, ry);
            glass.addColorStop(0, 'rgba(38, 22, 30, 0.45)');
            glass.addColorStop(0.45 + lightShift * 0.12, 'rgba(245, 226, 198, 0.42)');
            glass.addColorStop(1, 'rgba(28, 16, 22, 0.45)');
            ctx.fillStyle = glass;
            ctx.fill();
            ctx.restore();
        }
    }

    // 7: Women's Pintail Parting Comb
    function drawPintailComb(s, isBevel) {
        var bodyW = s * 0.96;
        var tailW = s * 0.68;
        var h = s * 0.44;
        var x0 = -s * 0.82;
        var y0 = -h * 0.5;
        var spineH = h * 0.28;

        // Slender parting pin tail
        ctx.beginPath();
        ctx.moveTo(x0, y0 + spineH * 0.5);
        ctx.lineTo(x0 + tailW, y0 + spineH * 0.15);
        ctx.lineTo(x0 + tailW, y0 + spineH * 0.85);
        ctx.closePath();
        ctx.fill();

        // Main comb spine
        roundRectPath(x0 + tailW - 2, y0, bodyW, spineH, spineH * 0.45);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Fine parting teeth
        var teeth = 13;
        var step = (bodyW * 0.88) / teeth;
        var tw = step * 0.52;
        for (var i = 0; i < teeth; i++) {
            var tx = x0 + tailW + bodyW * 0.05 + i * step;
            roundRectPath(tx, y0 + spineH - 1, tw, h - spineH, tw * 0.4);
            ctx.fill();
        }
    }

    // 8: Delicate Hairstylist Shears (Single pair)
    function drawStylistShears(s, snipAngle, isBevel) {
        ctx.save();
        var bladeLen = s * 0.88;
        var handleLen = s * 0.50;
        for (var side = -1; side <= 1; side += 2) {
            ctx.save();
            ctx.rotate(side * snipAngle);
            ctx.beginPath();
            ctx.moveTo(-s * 0.07, -side * s * 0.04);
            ctx.quadraticCurveTo(bladeLen * 0.48, -side * s * 0.075, bladeLen, 0);
            ctx.quadraticCurveTo(bladeLen * 0.45, side * s * 0.018, -s * 0.07, side * s * 0.028);
            ctx.closePath();
            ctx.fill();
            if (!isBevel) ctx.stroke();

            ctx.beginPath();
            ctx.moveTo(-s * 0.04, 0);
            ctx.quadraticCurveTo(-handleLen * 0.55, side * s * 0.13, -handleLen, side * s * 0.23);
            ctx.lineWidth = s * 0.07;
            ctx.lineCap = 'round';
            ctx.strokeStyle = ctx.fillStyle;
            ctx.stroke();

            var rx = -handleLen - s * 0.14;
            var ry = side * s * 0.27;
            ctx.beginPath();
            ctx.ellipse(rx, ry, s * 0.18, s * 0.15, side * 0.25, 0, TAU);
            ctx.ellipse(rx, ry, s * 0.10, s * 0.08, side * 0.25, 0, TAU, true);
            ctx.fill('evenodd');
            ctx.restore();
        }
        ctx.beginPath();
        ctx.arc(0, 0, s * 0.06, 0, TAU);
        ctx.fill();
        ctx.restore();
    }

    function renderToolGeometry(type, s, lightShift, animWave, isBevel) {
        switch (type) {
            case 0: drawHairDryer(s, isBevel); break;
            case 1: drawLipstick(s, lightShift, isBevel); break;
            case 2: drawMakeupBrush(s, lightShift, isBevel); break;
            case 3: drawPerfumeBottle(s, lightShift, isBevel); break;
            case 4: drawNailPolish(s, lightShift, isBevel); break;
            case 5: drawCurlingWand(s, isBevel); break;
            case 6: drawVanityMirror(s, lightShift, isBevel); break;
            case 7: drawPintailComb(s, isBevel); break;
            default: drawStylistShears(s, 0.15 + 0.08 * animWave, isBevel); break;
        }
    }

    function drawTool3D(item) {
        var s = item.size;
        var bevel = makeBlendedBevelGrad(s);
        var face = makeBlendedFaceGrad(s, item.lightShift, item.type % 2 === 1 ? 'rose' : 'gold');
        var rim = makeBlendedRimStroke(s, item.nearBoost);

        ctx.save();
        ctx.translate(item.x, item.y);
        ctx.rotate(item.rot);
        ctx.scale(item.scaleX, item.scaleY);
        ctx.globalAlpha = item.alpha;

        // Soft ambient shadow blended into dark plum background
        ctx.save();
        ctx.shadowColor = 'rgba(18, 8, 14, 0.42)';
        ctx.shadowBlur = 24;
        ctx.shadowOffsetX = 8;
        ctx.shadowOffsetY = 12;

        // 3D extruded bevel slices
        var slices = 4;
        for (var k = slices; k >= 1; k--) {
            ctx.save();
            ctx.translate(k * s * 0.016, k * s * 0.020);
            ctx.fillStyle = bevel;
            if (k < slices) {
                ctx.shadowColor = 'transparent';
                ctx.shadowBlur = 0;
            }
            renderToolGeometry(item.type, s, item.lightShift, item.animWave, true);
            ctx.restore();
        }
        ctx.restore();

        // Atmospheric satin face + subtle luminous rim
        ctx.fillStyle = face;
        ctx.strokeStyle = rim;
        ctx.lineWidth = 1.25;
        renderToolGeometry(item.type, s, item.lightShift, item.animWave, false);

        ctx.restore();
    }

    function drawGlow(x, y, r, color) {
        var g = ctx.createRadialGradient(x, y, 0, x, y, r);
        g.addColorStop(0, color);
        g.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
    }

    function loop(ts) {
        if (!document.body.contains(cv)) return;
        ctx.clearRect(0, 0, W, H);

        var phase = ((ts % LOOP_MS) / LOOP_MS) * TAU;
        var maxDim = Math.max(W, H);

        // Smoothly ease pointer coordinates
        pointer.x += (pointer.tx - pointer.x) * 0.075;
        pointer.y += (pointer.ty - pointer.y) * 0.075;
        var targetStrength = pointer.active ? 1 : 0;
        pointer.strength += (targetStrength - pointer.strength) * 0.06;

        // Ambient background glows + interactive cursor glow blended into background
        drawGlow(W * (0.56 + 0.18 * Math.sin(phase)), H * (0.34 + 0.14 * Math.cos(phase)), maxDim * 0.54, 'rgba(205, 176, 137, 0.18)');
        drawGlow(W * (0.34 + 0.16 * Math.cos(phase)), H * (0.62 + 0.14 * Math.sin(phase)), maxDim * 0.52, 'rgba(164, 78, 118, 0.22)');
        if (pointer.strength > 0.02) {
            drawGlow(pointer.x * W, pointer.y * H, maxDim * 0.30, 'rgba(220, 178, 152, ' + (0.14 * pointer.strength) + ')');
        }

        // Periodic ambient gold motes
        motes.forEach(function (m) {
            var mx = (m.bx + m.rx * Math.cos(phase * m.freq + m.p)) * W + (pointer.x - 0.5) * 24 * pointer.strength;
            var my = (m.by + m.ry * Math.sin(phase * m.freq + m.p)) * H + (pointer.y - 0.5) * 24 * pointer.strength;
            var ma = 0.12 + 0.24 * (0.5 + 0.5 * Math.sin(phase * 2 + m.p));
            ctx.beginPath();
            ctx.arc(mx, my, m.r, 0, TAU);
            ctx.fillStyle = 'rgba(232, 206, 172, ' + ma + ')';
            ctx.fill();
        });

        var baseUnit = Math.min(W, H) * (W < 640 ? 0.115 : 0.105);
        var ptrPxX = pointer.x * W;
        var ptrPxY = pointer.y * H;
        var magnetRadius = Math.min(W, H) * 0.40;

        var renderQueue = [];

        for (var i = 0; i < tools.length; i++) {
            var t = tools[i];
            var theta = phase * t.dir + t.phaseOff;
            var z = Math.cos(theta); // -1..1 depth

            // Individual organic figure-8 swirl around each tool's distinct screen region
            var baseX = (t.ax + t.ox * Math.cos(theta)) * W;
            var baseY = (t.ay + t.oy * Math.sin(theta * 2) * 0.65 + t.oy * Math.sin(theta) * 0.55) * H;

            // Mouse-move 3D parallax + local cursor reaction
            var depthFactor = 0.55 + 0.65 * ((z + 1) * 0.5);
            var parallaxX = (pointer.x - 0.5) * W * 0.075 * depthFactor * pointer.strength;
            var parallaxY = (pointer.y - 0.5) * H * 0.075 * depthFactor * pointer.strength;

            var nearBoost = 0;
            if (pointer.strength > 0.01) {
                var mdx = (baseX + t.px) - ptrPxX;
                var mdy = (baseY + t.py) - ptrPxY;
                var mdist = Math.sqrt(mdx * mdx + mdy * mdy) || 1;
                if (mdist < magnetRadius) {
                    nearBoost = (1 - mdist / magnetRadius) * pointer.strength;
                    // Gentle swirling glide away/around cursor as mouse moves near it
                    t.vx += ((mdx / mdist) * 0.35 - (mdy / mdist) * 0.45 * t.dir) * nearBoost * 1.35;
                    t.vy += ((mdy / mdist) * 0.35 + (mdx / mdist) * 0.45 * t.dir) * nearBoost * 1.35;
                    t.vRot += 0.004 * t.dir * nearBoost;
                }
            }

            // Spring-damper integration so click & hover movements glide smoothly back to loop
            t.vx += -t.px * 0.028;
            t.vy += -t.py * 0.028;
            t.vx *= 0.91;
            t.vy *= 0.91;
            t.px += t.vx;
            t.py += t.vy;

            t.vRot += -t.extraRot * 0.025;
            t.vRot *= 0.92;
            t.extraRot += t.vRot;

            var finalX = baseX + parallaxX + t.px;
            var finalY = baseY + parallaxY + t.py;
            t.screenX = finalX;
            t.screenY = finalY;

            var persp = t.baseScale * (0.80 + 0.28 * ((z + 1) * 0.5)) * (1 + nearBoost * 0.12);
            var tiltY = 0.80 + 0.18 * (0.5 + 0.5 * Math.sin(theta + 0.5));
            var rot = 0.32 * Math.sin(theta) + t.extraRot + (pointer.x - 0.5) * 0.22 * pointer.strength;

            // Blended atmospheric opacity: melts softly into the hero background
            var alpha = (0.24 + 0.30 * ((z + 1) * 0.5)) + nearBoost * 0.20;

            renderQueue.push({
                type: t.type,
                z: z,
                x: finalX,
                y: finalY,
                size: baseUnit * persp,
                scaleX: 1,
                scaleY: tiltY,
                rot: rot,
                alpha: Math.min(0.76, alpha),
                nearBoost: nearBoost,
                lightShift: z,
                animWave: Math.sin(phase * 2 + t.phaseOff)
            });
        }

        // Depth sort back-to-front
        renderQueue.sort(function (a, b) { return a.z - b.z; });
        for (var j = 0; j < renderQueue.length; j++) {
            drawTool3D(renderQueue[j]);
        }

        // Render interactive click ripples & champagne sparkles
        for (var rIdx = ripples.length - 1; rIdx >= 0; rIdx--) {
            var rp = ripples[rIdx];
            rp.r += (rp.maxR - rp.r) * 0.08;
            rp.alpha *= 0.93;
            if (rp.alpha < 0.015) {
                ripples.splice(rIdx, 1);
                continue;
            }
            ctx.beginPath();
            ctx.arc(rp.x, rp.y, rp.r, 0, TAU);
            ctx.strokeStyle = 'rgba(226, 194, 158, ' + rp.alpha + ')';
            ctx.lineWidth = 1.5;
            ctx.stroke();
        }

        for (var bIdx = bursts.length - 1; bIdx >= 0; bIdx--) {
            var bp = bursts[bIdx];
            bp.x += bp.vx;
            bp.y += bp.vy;
            bp.vx *= 0.95;
            bp.vy *= 0.95;
            bp.life *= 0.93;
            if (bp.life < 0.04) {
                bursts.splice(bIdx, 1);
                continue;
            }
            ctx.beginPath();
            ctx.arc(bp.x, bp.y, bp.r * bp.life, 0, TAU);
            ctx.fillStyle = 'rgba(246, 224, 194, ' + (bp.life * 0.75) + ')';
            ctx.fill();
        }

        requestAnimationFrame(loop);
    }

    requestAnimationFrame(loop);
})();
</script>
@endsection
