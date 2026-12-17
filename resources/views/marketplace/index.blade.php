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

<!-- Seamless Infinite-Loop 3D Swirling Salon Tools Hero Animation (Jeton-style 3D Helical Accordion with Sculptural Salon Tools) -->
<script>
(function () {
    var cv = document.getElementById('heroCv');
    if (!cv || !cv.getContext) return;
    var ctx = cv.getContext('2d');
    var dpr = 1, W = 0, H = 0;
    var isRtl = document.documentElement.dir === 'rtl';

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

    // Exact 10.0-second seamless loop: all frequencies are integer multiples of omega
    var LOOP_MS = 10000;
    var TAU = Math.PI * 2;

    // 10 sculptural 3D salon tools cycling cleanly along the diagonal vortex
    // Types: 0 = Shears (Scissors), 1 = Styling Comb, 2 = Oval Hand Mirror, 3 = Straight Razor, 4 = Cushion Styling Brush
    var TOOL_COUNT = 10;
    var tools = Array.from({ length: TOOL_COUNT }, function (_, i) {
        return {
            index: i,
            type: i % 5,
            baseAngle: (i / TOOL_COUNT) * TAU
        };
    });

    // Subtle ambient dust motes (also strictly periodic over LOOP_MS for a 100% seamless loop)
    var motes = Array.from({ length: 34 }, function (_, i) {
        var seed = (i + 1) * 19.37;
        return {
            bx: (Math.sin(seed) * 0.5 + 0.5),
            by: (Math.cos(seed * 1.7) * 0.5 + 0.5),
            rx: 0.03 + (i % 5) * 0.008,
            ry: 0.04 + (i % 4) * 0.01,
            r: 0.7 + (i % 3) * 0.65,
            p: (i / 34) * TAU,
            freq: 1 + (i % 2)
        };
    });

    function makeMetalGrad(r, lightShift) {
        var gx = -r * (0.75 - 0.35 * lightShift);
        var gy = -r * (0.85 - 0.25 * lightShift);
        var g = ctx.createLinearGradient(gx, gy, r * 0.9, r * 0.9);
        g.addColorStop(0, '#FAF0DF');
        g.addColorStop(0.28, '#DFC39D');
        g.addColorStop(0.58, '#B89468');
        g.addColorStop(0.84, '#6E4856');
        g.addColorStop(1, '#3B222C');
        return g;
    }

    function makeSideBevelGrad(r) {
        var g = ctx.createLinearGradient(-r, -r, r, r);
        g.addColorStop(0, '#4C2E3B');
        g.addColorStop(0.5, '#8E6D49');
        g.addColorStop(1, '#29171E');
        return g;
    }

    function makeRimStroke(r) {
        var g = ctx.createLinearGradient(-r, -r, r, r);
        g.addColorStop(0, 'rgba(255, 246, 230, 0.92)');
        g.addColorStop(0.45, 'rgba(205, 176, 137, 0.40)');
        g.addColorStop(1, 'rgba(27, 17, 21, 0.35)');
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

    // 0: 3D Sculptural Barber Shears (Scissors)
    function drawShearsShape(s, snipAngle, isBevel) {
        ctx.save();
        var bladeLen = s * 0.96;
        var handleLen = s * 0.56;

        for (var side = -1; side <= 1; side += 2) {
            ctx.save();
            ctx.rotate(side * snipAngle);

            // Tapered precision shear blade
            ctx.beginPath();
            ctx.moveTo(-s * 0.08, -side * s * 0.045);
            ctx.quadraticCurveTo(bladeLen * 0.48, -side * s * 0.085, bladeLen, 0);
            ctx.quadraticCurveTo(bladeLen * 0.45, side * s * 0.02, -s * 0.08, side * s * 0.032);
            ctx.closePath();
            ctx.fill();
            if (!isBevel) ctx.stroke();

            // Shank connecting pivot to finger ring
            ctx.beginPath();
            ctx.moveTo(-s * 0.05, 0);
            ctx.quadraticCurveTo(-handleLen * 0.55, side * s * 0.14, -handleLen, side * s * 0.25);
            ctx.lineWidth = s * 0.085;
            ctx.lineCap = 'round';
            ctx.strokeStyle = isBevel ? ctx.fillStyle : ctx.fillStyle;
            ctx.stroke();

            // Finger ring (outer + hollow cutout via evenodd)
            var rx = -handleLen - s * 0.16;
            var ry = side * s * 0.30;
            ctx.beginPath();
            ctx.ellipse(rx, ry, s * 0.21, s * 0.17, side * 0.28, 0, TAU);
            ctx.ellipse(rx, ry, s * 0.115, s * 0.09, side * 0.28, 0, TAU, true);
            ctx.fill('evenodd');
            if (!isBevel) {
                ctx.lineWidth = 1.3;
                ctx.strokeStyle = makeRimStroke(s);
                ctx.beginPath();
                ctx.ellipse(rx, ry, s * 0.21, s * 0.17, side * 0.28, 0, TAU);
                ctx.stroke();
            }

            // Pinky tang rest on top ring
            if (side === 1) {
                ctx.beginPath();
                ctx.moveTo(rx - s * 0.18, ry + s * 0.09);
                ctx.quadraticCurveTo(rx - s * 0.34, ry + s * 0.20, rx - s * 0.38, ry + s * 0.30);
                ctx.lineWidth = s * 0.05;
                ctx.strokeStyle = ctx.fillStyle;
                ctx.stroke();
            }

            ctx.restore();
        }

        // Center tension jewel screw
        ctx.beginPath();
        ctx.arc(0, 0, s * 0.075, 0, TAU);
        ctx.fillStyle = isBevel ? '#29171E' : '#FAF0DF';
        ctx.fill();
        ctx.restore();
    }

    // 1: 3D Sculptural Styling Comb
    function drawCombShape(s, isBevel) {
        var w = s * 1.56;
        var h = s * 0.56;
        var x0 = -w * 0.5;
        var y0 = -h * 0.5;
        var spineH = h * 0.34;

        // Solid rounded spine
        roundRectPath(x0, y0, w, spineH, spineH * 0.48);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Precision tapered teeth
        var teeth = 16;
        var pad = w * 0.07;
        var usable = w - pad * 2;
        var step = usable / teeth;
        var toothW = step * 0.54;
        var toothH = h - spineH;

        for (var i = 0; i < teeth; i++) {
            var tx = x0 + pad + i * step + (step - toothW) * 0.5;
            roundRectPath(tx, y0 + spineH - 2, toothW, toothH, toothW * 0.45);
            ctx.fill();
        }
    }

    // 2: 3D Luxury Oval Salon Hand Mirror
    function drawMirrorShape(s, lightShift, isBevel) {
        var rx = s * 0.52;
        var ry = s * 0.66;

        // Tapered ergonomic handle
        roundRectPath(-s * 0.085, ry * 0.82, s * 0.17, s * 0.62, s * 0.08);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Outer mirror frame
        ctx.beginPath();
        ctx.ellipse(0, -s * 0.10, rx, ry, 0, 0, TAU);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Inner reflective glass face with moving studio sheen
        if (!isBevel) {
            ctx.save();
            ctx.beginPath();
            ctx.ellipse(0, -s * 0.10, rx * 0.82, ry * 0.84, 0, 0, TAU);
            var glass = ctx.createLinearGradient(-rx, -ry, rx, ry);
            glass.addColorStop(0, '#2C1B23');
            glass.addColorStop(0.38 + lightShift * 0.15, '#7E5A68');
            glass.addColorStop(0.50 + lightShift * 0.15, '#F5E4CA');
            glass.addColorStop(0.62 + lightShift * 0.15, '#593A46');
            glass.addColorStop(1, '#1E1217');
            ctx.fillStyle = glass;
            ctx.fill();
            ctx.lineWidth = 1.2;
            ctx.strokeStyle = 'rgba(255, 244, 224, 0.55)';
            ctx.stroke();
            ctx.restore();
        }
    }

    // 3: 3D Folded Barber Straight Razor
    function drawRazorShape(s, openWave, isBevel) {
        ctx.save();
        ctx.translate(-s * 0.1, s * 0.12);

        // Sleek curved handle scale
        ctx.save();
        ctx.rotate(-0.28);
        ctx.beginPath();
        ctx.moveTo(-s * 0.72, -s * 0.07);
        ctx.quadraticCurveTo(0, -s * 0.14, s * 0.55, -s * 0.055);
        ctx.arc(s * 0.55, 0, s * 0.055, -Math.PI * 0.5, Math.PI * 0.5);
        ctx.quadraticCurveTo(0, s * 0.09, -s * 0.72, s * 0.065);
        ctx.arc(-s * 0.72, 0, s * 0.065, Math.PI * 0.5, -Math.PI * 0.5);
        ctx.closePath();
        ctx.fill();
        if (!isBevel) ctx.stroke();
        ctx.restore();

        // Satin razor blade pivoted open
        ctx.save();
        ctx.translate(s * 0.42, -s * 0.12);
        ctx.rotate(-2.15 + openWave * 0.12);
        roundRectPath(0, -s * 0.085, s * 0.86, s * 0.17, s * 0.04);
        if (!isBevel) {
            var bladeG = ctx.createLinearGradient(0, -s * 0.1, s * 0.86, s * 0.1);
            bladeG.addColorStop(0, '#FFF7EA');
            bladeG.addColorStop(0.55, '#D8C2A3');
            bladeG.addColorStop(1, '#7D6352');
            ctx.fillStyle = bladeG;
        }
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Pivot pin
        ctx.beginPath();
        ctx.arc(s * 0.04, 0, s * 0.035, 0, TAU);
        ctx.fillStyle = isBevel ? '#29171E' : '#1B1115';
        ctx.fill();
        ctx.restore();

        ctx.restore();
    }

    // 4: 3D Oval Cushion Salon Styling Brush
    function drawBrushShape(s, isBevel) {
        var rx = s * 0.48;
        var ry = s * 0.62;

        // Ergonomic handle
        roundRectPath(-s * 0.09, ry * 0.78, s * 0.18, s * 0.64, s * 0.085);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Brush head body
        ctx.beginPath();
        ctx.ellipse(0, -s * 0.10, rx, ry, 0, 0, TAU);
        ctx.fill();
        if (!isBevel) ctx.stroke();

        // Dark espresso cushion pad + champagne-gold bristle tips
        if (!isBevel) {
            ctx.beginPath();
            ctx.ellipse(0, -s * 0.10, rx * 0.76, ry * 0.78, 0, 0, TAU);
            ctx.fillStyle = '#2B1B22';
            ctx.fill();
            ctx.strokeStyle = 'rgba(205, 176, 137, 0.35)';
            ctx.lineWidth = 1;
            ctx.stroke();

            // Gold bristle pins arranged in oval rings
            ctx.fillStyle = '#F3E3CA';
            var rows = [-0.42, -0.21, 0, 0.21, 0.42];
            rows.forEach(function (ryNorm, rIdx) {
                var cols = rIdx === 0 || rIdx === 4 ? 3 : 5;
                var span = (rIdx === 0 || rIdx === 4 ? 0.34 : 0.54) * rx;
                for (var c = 0; c < cols; c++) {
                    var px = cols === 1 ? 0 : -span + (c / (cols - 1)) * (span * 2);
                    var py = -s * 0.10 + ryNorm * ry * 1.15;
                    ctx.beginPath();
                    ctx.arc(px, py, s * 0.026, 0, TAU);
                    ctx.fill();
                }
            });
        }
    }

    function drawTool3D(item) {
        var s = item.size;
        var bevel = makeSideBevelGrad(s);
        var face = makeMetalGrad(s, item.lightShift);
        var rim = makeRimStroke(s);

        ctx.save();
        ctx.translate(item.x, item.y);
        ctx.rotate(item.rot);
        ctx.scale(item.scaleX, item.scaleY);
        ctx.globalAlpha = item.alpha;

        // 1) Soft cast shadow onto deeper layers (gives Jeton-like floating depth)
        ctx.save();
        ctx.shadowColor = 'rgba(10, 4, 8, 0.62)';
        ctx.shadowBlur = 28;
        ctx.shadowOffsetX = (isRtl ? 1 : -1) * 14;
        ctx.shadowOffsetY = 18;

        // 2) Extruded 3D thickness layers (stacked slices for genuine 3D solid volume)
        var slices = 5;
        var depthDx = (isRtl ? 1 : -1) * (s * 0.018);
        var depthDy = s * 0.024;
        for (var k = slices; k >= 1; k--) {
            ctx.save();
            ctx.translate(depthDx * k, depthDy * k);
            ctx.fillStyle = bevel;
            if (k < slices) {
                ctx.shadowColor = 'transparent';
                ctx.shadowBlur = 0;
            }
            renderToolGeometry(item.type, s, item.lightShift, item.animWave, true);
            ctx.restore();
        }
        ctx.restore();

        // 3) Crisp metallic champagne-gold top face + specular rim highlight
        ctx.fillStyle = face;
        ctx.strokeStyle = rim;
        ctx.lineWidth = 1.4;
        renderToolGeometry(item.type, s, item.lightShift, item.animWave, false);

        ctx.restore();
    }

    function renderToolGeometry(type, s, lightShift, animWave, isBevel) {
        if (type === 0) {
            drawShearsShape(s, 0.16 + 0.09 * animWave, isBevel);
        } else if (type === 1) {
            drawCombShape(s, isBevel);
        } else if (type === 2) {
            drawMirrorShape(s, lightShift, isBevel);
        } else if (type === 3) {
            drawRazorShape(s, animWave, isBevel);
        } else {
            drawBrushShape(s, isBevel);
        }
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

        // Exact periodic phase [0, 2*PI) -> 100% seamless loop
        var phase = ((ts % LOOP_MS) / LOOP_MS) * TAU;

        // Ambient studio glows matching index.html palette
        var maxDim = Math.max(W, H);
        drawGlow(W * (0.54 + 0.18 * Math.sin(phase)), H * (0.36 + 0.14 * Math.cos(phase)), maxDim * 0.52, 'rgba(205, 176, 137, 0.24)');
        drawGlow(W * (0.38 + 0.16 * Math.cos(phase)), H * (0.58 + 0.14 * Math.sin(phase)), maxDim * 0.50, 'rgba(168, 78, 120, 0.26)');

        // Subtle periodic gold dust motes
        motes.forEach(function (m) {
            var mx = (m.bx + m.rx * Math.cos(phase * m.freq + m.p)) * W;
            var my = (m.by + m.ry * Math.sin(phase * m.freq + m.p)) * H;
            var ma = 0.16 + 0.32 * (0.5 + 0.5 * Math.sin(phase * 2 + m.p));
            ctx.beginPath();
            ctx.arc(mx, my, m.r, 0, TAU);
            ctx.fillStyle = 'rgba(236, 212, 176, ' + ma + ')';
            ctx.fill();
        });

        // Focal position of the swirling 3D salon-tool vortex (leaves headline crisp & unobstructed)
        var cx = W < 900 ? W * 0.50 : (isRtl ? W * 0.36 : W * 0.64);
        var cy = W < 900 ? H * 0.34 : H * 0.44;
        var baseUnit = Math.min(W, H) * (W < 640 ? 0.165 : 0.155);

        // Jeton-like breathing accordion expansion & compression along tilted diagonal spine
        var breathe = 0.5 + 0.5 * Math.sin(phase); // 0..1..0 smoothly per loop
        var spineSpread = baseUnit * (1.25 + 0.85 * breathe);
        var swirlRadius = baseUnit * (0.55 + 0.38 * Math.cos(phase));
        var dirX = isRtl ? -1 : 1;

        var renderQueue = [];

        for (var i = 0; i < TOOL_COUNT; i++) {
            var tool = tools[i];
            // Continuous 3D helical swirl angle
            var theta = phase + tool.baseAngle;
            var z = Math.cos(theta);           // -1 (back) .. +1 (front)
            var orbit = Math.sin(theta);       // lateral swirl offset
            var axial = Math.sin(theta - 0.7); // position along diagonal spine

            // Diagonal 3D spine + perpendicular swirl ellipse (matches file.mp4 diagonal cascade)
            var x = cx + dirX * (axial * spineSpread * 0.92 + orbit * swirlRadius * 0.68);
            var y = cy + (-axial * spineSpread * 0.84 + orbit * swirlRadius * 0.42);

            // True 3D perspective scale, foreshortening tilt, and smooth orientation
            var persp = 0.76 + 0.32 * ((z + 1) * 0.5); // 0.76 at back -> 1.08 in front
            var tiltY = 0.74 + 0.22 * (0.5 + 0.5 * Math.sin(theta * 1 + 0.6));
            var rot = (dirX * -0.38) + 0.42 * Math.sin(theta) + (tool.type === 1 ? 0.35 : 0);

            renderQueue.push({
                type: tool.type,
                z: z,
                x: x,
                y: y,
                size: baseUnit * persp,
                scaleX: 1,
                scaleY: tiltY,
                rot: rot,
                alpha: 0.42 + 0.56 * ((z + 1) * 0.5),
                lightShift: z,
                animWave: Math.sin(phase * 2 + tool.baseAngle)
            });
        }

        // Painter's algorithm: draw farthest tools first, nearest foreground tools last
        renderQueue.sort(function (a, b) { return a.z - b.z; });
        for (var j = 0; j < renderQueue.length; j++) {
            drawTool3D(renderQueue[j]);
        }

        requestAnimationFrame(loop);
    }

    requestAnimationFrame(loop);
})();
</script>
@endsection
