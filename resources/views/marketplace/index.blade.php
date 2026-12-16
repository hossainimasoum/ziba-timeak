@extends('layouts.app')

@section('title', __('app.nav_explore'))

@section('content')
@php
    $isFiltered = $q !== '' || $city !== '' || $category !== '' || $type !== 'all' || $minRating > 0 || $maxPrice !== null || $sort !== 'latest';
    $featuredServices = $featuredServices ?? collect();
@endphp

<!-- 1. Jeton-Style Hero Layout in index.html Espresso & Champagne-Gold Palette + Looping 3D Salon Mirror/Time-Slot Disc Stack Animation -->
<section class="relative overflow-hidden border-b v-border" style="min-height: calc(92svh - 76px); display: flex; align-items: flex-end;">
    <!-- Ambient Radial Glow from index.html -->
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(85% 75% at 72% 28%, rgba(205, 176, 137, 0.20) 0%, rgba(90, 51, 70, 0.22) 38%, transparent 72%), radial-gradient(70% 60% at 15% 88%, rgba(139, 105, 65, 0.16) 0%, transparent 65%);">
    </div>

    <!-- Looping Code Animation Canvas (Inspired by file.mp4 Jeton 3D Accordion Discs, Purpose-Built for Salon Mirrors & Time-SlotTokens) -->
    <canvas id="zibaHeroDiscCanvas" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>

    <div class="relative z-10 max-w-[1260px] w-full mx-auto px-5 sm:px-8 pt-14 pb-12 sm:pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <!-- Hero Headline (Bottom-Aligned Editorial Display like Jeton & index.html) -->
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full border v-border-strong px-3.5 py-1 text-xs v-acc-text" style="background: var(--v-acc-soft);">
                    <span class="w-1.5 h-1.5 rounded-full" style="background: var(--v-acc);"></span>
                    <span>{{ __('app.hero_badge') }}</span>
                </span>

                <h1 class="text-[38px] sm:text-[58px] lg:text-[68px] font-extralight leading-[1.15] tracking-tight v-text">
                    <span class="block">{{ __('app.hero_headline_1') }}</span>
                    <span class="block v-acc-text">{{ __('app.hero_headline_2') }}</span>
                </h1>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#top-salons-section" class="v-btn-primary px-7 py-3.5 text-sm">
                        {{ __('app.book_appointment') }}
                    </a>
                    <a href="{{ route('mobile.hub') }}" class="v-btn-outline px-7 py-3.5 text-sm">
                        {{ __('app.nav_stylists') }}
                    </a>
                </div>
            </div>

            <!-- Right/End Supporting Tagline & Compact Filter Pill Bar (Jeton Bottom-Right Lead + Floating Pill Dock) -->
            <div class="lg:col-span-5 space-y-5">
                <p class="text-sm sm:text-base v-muted leading-relaxed max-w-md">
                    {{ __('app.hero_subtitle') }}
                </p>

                <form method="GET" action="{{ route('home') }}"
                      class="v-card p-3.5 sm:p-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5"
                      style="background: var(--v-glass); backdrop-filter: blur(18px);">
                    <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('app.search_placeholder') }}"
                           class="sm:col-span-2 vand-input px-4 py-2.5 text-sm">

                    <select name="type" class="vand-input px-3 py-2 text-xs sm:text-sm">
                        <option value="all" @selected($type === 'all')>{{ __('app.all_provider_types') }}</option>
                        <option value="salon" @selected($type === 'salon')>{{ __('app.type_salons_only') }}</option>
                        <option value="mobile_stylist" @selected($type === 'mobile_stylist')>{{ __('app.type_mobile_only') }}</option>
                    </select>

                    <select name="category" class="vand-input px-3 py-2 text-xs sm:text-sm">
                        <option value="">{{ __('app.all_categories') }}</option>
                        <option value="mens_barbershop" @selected($category === 'mens_barbershop')>{{ __('app.categories.mens_barbershop') }}</option>
                        <option value="womens_salon" @selected($category === 'womens_salon')>{{ __('app.categories.womens_salon') }}</option>
                        <option value="unisex" @selected($category === 'unisex')>{{ __('app.categories.unisex') }}</option>
                        <option value="mens_barber" @selected($category === 'mens_barber')>{{ __('app.categories.mens_barber') }}</option>
                        <option value="womens_stylist" @selected($category === 'womens_stylist')>{{ __('app.categories.womens_stylist') }}</option>
                    </select>

                    <select name="city" class="vand-input px-3 py-2 text-xs sm:text-sm">
                        <option value="">{{ __('app.all_cities') }}</option>
                        @foreach($cities as $cityOption)
                            <option value="{{ $cityOption }}" @selected($city === $cityOption)>{{ $cityOption }}</option>
                        @endforeach
                    </select>

                    <select name="min_rating" class="vand-input px-3 py-2 text-xs sm:text-sm">
                        <option value="0" @selected((float) $minRating === 0.0)>{{ __('app.any_rating') }}</option>
                        <option value="4" @selected((float) $minRating === 4.0)>4.0+ ★</option>
                        <option value="3" @selected((float) $minRating === 3.0)>3.0+ ★</option>
                    </select>

                    <input type="number" name="max_price" value="{{ $maxPrice }}" min="0" step="1000"
                           placeholder="{{ __('app.max_price_placeholder') }} ({{ __('app.currency') }})"
                           class="vand-input px-3 py-2 text-xs sm:text-sm">

                    <select name="sort" class="vand-input px-3 py-2 text-xs sm:text-sm">
                        <option value="latest" @selected($sort === 'latest')>{{ __('app.sort_latest') }}</option>
                        <option value="rating_desc" @selected($sort === 'rating_desc')>{{ __('app.sort_rating_desc') }}</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>{{ __('app.sort_price_asc') }}</option>
                    </select>

                    <button type="submit" class="sm:col-span-2 v-btn-primary px-6 py-2.5 text-sm">
                        {{ __('app.search_button') }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom Floating Category Pill Bar (Inspired by Jeton Bottom Floating Pill) -->
        <div class="mt-8 pt-4 border-t v-border flex flex-wrap items-center justify-between gap-4">
            <span class="inline-flex items-center gap-2 text-xs v-muted">
                <span class="inline-block w-1.5 h-1.5 rounded-full animate-pulse" style="background: var(--v-acc);"></span>
                <span>↓ {{ __('app.hero_scroll_cue') }}</span>
            </span>

            <div class="inline-flex flex-wrap items-center gap-1.5 rounded-full border v-border-strong p-1.5" style="background: var(--v-glass); backdrop-filter: blur(16px);">
                <a href="{{ route('home') }}"
                   class="px-4 py-1.5 rounded-full text-xs transition {{ $type === 'all' && $category === '' ? 'v-btn-primary' : 'v-muted hover:v-text' }}">
                    {{ __('app.nav_home') }}
                </a>
                <a href="{{ route('home', ['type' => 'salon', 'category' => 'mens_barbershop']) }}"
                   class="px-4 py-1.5 rounded-full text-xs transition {{ $category === 'mens_barbershop' ? 'v-btn-primary' : 'v-muted hover:v-text' }}">
                    {{ __('app.discipline_mens') }}
                </a>
                <a href="{{ route('home', ['type' => 'salon', 'category' => 'womens_salon']) }}"
                   class="px-4 py-1.5 rounded-full text-xs transition {{ $category === 'womens_salon' ? 'v-btn-primary' : 'v-muted hover:v-text' }}">
                    {{ __('app.discipline_womens') }}
                </a>
                <a href="{{ route('mobile.hub') }}"
                   class="px-4 py-1.5 rounded-full text-xs transition v-muted hover:v-text">
                    {{ __('app.discipline_mobile') }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 1 OF LANDING STRUCTURE: ۱. آرایشگاه‌های برتر (Top Salons) -->
<section id="top-salons-section" class="py-16 sm:py-24 border-b v-border">
    <div class="max-w-[1220px] mx-auto px-5 sm:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-[30px] sm:text-[44px] font-extralight v-text leading-tight">
                    {{ __('app.top_salons_title') }}
                </h2>
                <p class="mt-2 text-sm sm:text-base v-muted">
                    {{ __('app.top_salons_subtitle') }}
                </p>
            </div>
            <a href="{{ route('home', ['type' => 'salon']) }}" class="text-sm v-acc-text border-b pb-0.5 hover:opacity-80" style="border-color: var(--v-acc);">
                {{ __('app.all_salons_link') }}
            </a>
        </div>

        @if($salons->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($salons as $salon)
                    <x-provider-card :provider="$salon" type="salon" />
                @endforeach
            </div>
        @elseif($isFiltered)
            <div class="v-card p-10 text-center v-muted text-sm">
                {{ __('app.no_providers_found') }}
            </div>
        @endif
    </div>
</section>

<!-- SECTION 2 OF LANDING STRUCTURE: ۲. آرایشگاه داری؟ (Own a Salon?) -->
@if(! $isFiltered)
<section class="py-16 sm:py-24 border-b v-border v-surface-alt">
    <div class="max-w-[960px] mx-auto px-5 sm:px-8 text-center space-y-5">
        <div class="mx-auto w-14 h-14 rounded-2xl flex items-center justify-center" style="background: var(--v-acc-soft); color: var(--v-acc);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 9l1.5-5h13L20 9M4 9v11h16V9M4 9c0 2 2 3 4 3s4-1 4-3c0 2 2 3 4 3s4-1 4-3"/>
            </svg>
        </div>
        <h2 class="text-[30px] sm:text-[46px] font-extralight v-text leading-tight">
            {{ __('app.own_a_salon_title') }}
        </h2>
        <p class="text-sm sm:text-base v-muted max-w-xl mx-auto leading-relaxed">
            {{ __('app.own_a_salon_desc') }}
        </p>
        <div class="pt-2">
            @auth
                @if(auth()->user()->role === 'salon_owner')
                    <a href="{{ route('salon.dashboard') }}" class="inline-flex items-center justify-center v-btn-primary px-8 py-3.5 text-sm">
                        {{ __('app.nav_salon_panel') }}
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center v-btn-primary px-8 py-3.5 text-sm">
                        {{ __('app.register_salon_btn') }}
                    </a>
                @endif
            @else
                <a href="{{ route('register', ['role' => 'salon_owner']) }}" class="inline-flex items-center justify-center v-btn-primary px-8 py-3.5 text-sm">
                    {{ __('app.register_salon_btn') }}
                </a>
            @endauth
        </div>
    </div>
</section>
@endif

<!-- SECTION 3 OF LANDING STRUCTURE: ۳. آرایشگر به محل تو می‌آید (Mobile Stylist Split Feature & Approved Mobile Stylists) -->
<section id="mobile-stylists-section" class="py-16 sm:py-24 border-b v-border">
    <div class="max-w-[1220px] mx-auto px-5 sm:px-8 space-y-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[5/4] rounded-2xl border v-border flex flex-col items-center justify-center p-8 relative overflow-hidden"
                     style="background: radial-gradient(circle at 25% 20%, rgba(255, 232, 205, 0.22), transparent 50%), linear-gradient(145deg, #4b2d3d, #8a6c52);">
                    <svg width="86" height="86" viewBox="0 0 24 24" fill="none" stroke="rgba(255,236,210,0.65)" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/>
                    </svg>
                    <span class="mt-4 text-xs tracking-widest uppercase" style="color: rgba(255,236,210,0.75);">
                        {{ __('app.discipline_mobile') }}
                    </span>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <h2 class="text-[30px] sm:text-[46px] font-extralight v-text leading-tight">
                    {{ __('app.stylist_comes_title') }}
                </h2>
                <p class="text-sm sm:text-base v-muted max-w-xl leading-relaxed">
                    {{ __('app.stylist_comes_desc') }}
                </p>
                <div class="pt-1">
                    <a href="{{ route('mobile.hub') }}" class="inline-flex items-center justify-center v-btn-primary px-8 py-3.5 text-sm">
                        {{ __('app.browse_mobile_stylists_btn') }}
                    </a>
                </div>
            </div>
        </div>

        @if($stylists->isNotEmpty())
            <div>
                <div class="flex items-center justify-between border-b v-border pb-3 mb-6">
                    <h3 class="text-xl font-light v-text">{{ __('app.featured_stylists') }}</h3>
                    <a href="{{ route('mobile.hub') }}" class="text-xs v-acc-text hover:underline">{{ __('app.all_stylists_link') }}</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stylists as $stylist)
                        <x-provider-card :provider="$stylist" type="mobile_stylist" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Services Price Transparency Section (Linked from Top Menu خدمات, No 3-Step / No Customer Reviews on Landing Page) -->
@if($featuredServices->isNotEmpty() && ! $isFiltered)
<section id="services-section" class="py-16 sm:py-24 v-surface-alt">
    <div class="max-w-[1220px] mx-auto px-5 sm:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-[28px] sm:text-[40px] font-extralight v-text">{{ __('app.nav_services') }}</h2>
                <p class="mt-1 text-sm v-muted">{{ __('app.services_and_prices') }}</p>
            </div>
        </div>

        <div class="border-t v-border divide-y" style="border-color: var(--v-border);">
            @foreach($featuredServices as $svc)
                @php
                    $svcOwner = $svc->serviceable;
                    $svcUrl = $svcOwner instanceof \App\Models\Salon
                        ? route('salons.show', $svcOwner->slug)
                        : ($svcOwner instanceof \App\Models\MobileStylist ? route('stylists.show', $svcOwner->slug) : route('home'));
                @endphp
                <a href="{{ $svcUrl }}"
                   class="group py-5 px-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:ps-4 transition-all"
                   style="border-color: var(--v-border);">
                    <div>
                        <div class="text-lg sm:text-2xl font-light v-text group-hover:v-acc-text transition">
                            {{ $svc->displayName() }}
                        </div>
                        <div class="text-xs v-muted mt-0.5">
                            {{ $svcOwner?->displayName() }} • {{ __('app.duration_mins', ['mins' => $svc->duration_minutes]) }}
                        </div>
                    </div>
                    <div class="text-sm font-semibold v-acc-text whitespace-nowrap">
                        {{ number_format((float) $svc->price) }} {{ __('app.currency') }}
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Looping 3D Accordion Salon Mirror & Time-Slot Disc Stack Animation (Code Version of file.mp4 in index.html Palette) -->
<script>
(function () {
    const canvas = document.getElementById('zibaHeroDiscCanvas');
    if (!canvas || !canvas.getContext) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const ctx = canvas.getContext('2d');
    let W = 0, H = 0, dpr = 1;

    function resize() {
        dpr = Math.min(2, window.devicePixelRatio || 1);
        W = canvas.clientWidth;
        H = canvas.clientHeight;
        canvas.width = W * dpr;
        canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize);

    const DISC_COUNT = 13;
    const isRtl = document.documentElement.dir === 'rtl';

    function drawSalonEmblem(cx, cy, rx, ry, rotAngle, isDark) {
        ctx.save();
        ctx.translate(cx, cy);
        ctx.scale(1, ry / rx);
        ctx.rotate(rotAngle);

        const strokeCol = isDark ? 'rgba(27, 17, 21, 0.42)' : 'rgba(255, 251, 246, 0.62)';
        ctx.strokeStyle = strokeCol;
        ctx.lineWidth = 1.6;
        ctx.lineCap = 'round';

        // Clock / appointment dial ticks around mirror rim
        const tickR = rx * 0.78;
        for (let i = 0; i < 12; i++) {
            const a = (i / 12) * Math.PI * 2;
            const inner = i % 3 === 0 ? tickR * 0.86 : tickR * 0.92;
            ctx.beginPath();
            ctx.moveTo(Math.cos(a) * inner, Math.sin(a) * inner);
            ctx.lineTo(Math.cos(a) * tickR, Math.sin(a) * tickR);
            ctx.stroke();
        }

        // Stylist Scissors & Comb Minimalist Monogram inside top mirror token
        const s = rx * 0.28;
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.arc(-s * 0.55, -s * 0.45, s * 0.24, 0, Math.PI * 2);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(-s * 0.55, s * 0.45, s * 0.24, 0, Math.PI * 2);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(-s * 0.34, -s * 0.30);
        ctx.lineTo(s * 0.75, s * 0.55);
        ctx.moveTo(-s * 0.34, s * 0.30);
        ctx.lineTo(s * 0.75, -s * 0.55);
        ctx.stroke();

        ctx.restore();
    }

    function renderLoop(ts) {
        if (!document.body.contains(canvas)) return;
        ctx.clearRect(0, 0, W, H);

        const t = ts * 0.001;
        const isDark = document.documentElement.classList.contains('theme-dark');

        // Smooth looping breathing/compression wave (exactly like Jeton's expanding & compressing 3D disc stack)
        // Cycle period ~5.2 seconds
        const cycle = (Math.sin(t * 1.22) + 1) * 0.5; // 0..1 smooth loop
        const ease = cycle * cycle * (3 - 2 * cycle); // smoothstep

        // Position stack in the upper-center / visual focal zone so headline & filter card remain crisp
        const centerX = W < 1024
            ? W * 0.52
            : (isRtl ? W * 0.42 : W * 0.56);
        const centerY = W < 1024 ? H * 0.30 : H * 0.38;

        const baseRadius = Math.min(W, H) * (W < 640 ? 0.20 : 0.185);
        // Diagonal 3D stack axis (bottom-left to top-right like file.mp4)
        const axisX = isRtl ? -1 : 1;
        const axisY = -0.88;

        // Ambient soft studio aura behind the stack
        const aura = ctx.createRadialGradient(centerX, centerY, baseRadius * 0.15, centerX, centerY, baseRadius * 2.5);
        if (isDark) {
            aura.addColorStop(0, 'rgba(205, 176, 137, 0.24)');
            aura.addColorStop(0.48, 'rgba(122, 68, 95, 0.16)');
            aura.addColorStop(1, 'rgba(27, 17, 21, 0)');
        } else {
            aura.addColorStop(0, 'rgba(139, 105, 65, 0.20)');
            aura.addColorStop(0.5, 'rgba(154, 91, 134, 0.10)');
            aura.addColorStop(1, 'rgba(246, 239, 232, 0)');
        }
        ctx.fillStyle = aura;
        ctx.fillRect(0, 0, W, H);

        // Spread compresses tightly then fans out with a travelling wave along the discs
        const minSpread = baseRadius * 0.095;
        const maxSpread = baseRadius * 0.27;

        for (let i = 0; i < DISC_COUNT; i++) {
            const norm = i / (DISC_COUNT - 1); // 0 (bottom) -> 1 (top)
            const centered = norm - 0.5;

            // Traveling accordion wave across discs (matches the slinky/stack ripple in file.mp4)
            const wavePhase = Math.sin(t * 2.44 - norm * 3.1);
            const localSpread = minSpread + (maxSpread - minSpread) * ease + wavePhase * (baseRadius * 0.032);

            const offset = centered * DISC_COUNT * localSpread;
            const lateralSway = Math.sin(t * 1.22 + norm * 2.2) * (baseRadius * 0.06);

            const x = centerX + axisX * offset + lateralSway;
            const y = centerY + axisY * offset;

            // Slight scale taper & 3D tilt per disc
            const scale = 0.86 + 0.16 * Math.sin(norm * Math.PI);
            const rx = baseRadius * scale;
            const tiltFactor = 0.66 + 0.10 * Math.cos(t * 1.22 + norm * 1.8);
            const ry = rx * tiltFactor;
            const angle = (axisX * -0.42) + Math.sin(t * 0.9 + norm * 1.5) * 0.06;

            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle);

            // Soft drop shadow cast onto lower disc
            ctx.shadowColor = isDark ? 'rgba(10, 4, 7, 0.55)' : 'rgba(65, 42, 30, 0.22)';
            ctx.shadowBlur = 24;
            ctx.shadowOffsetX = -axisX * 10;
            ctx.shadowOffsetY = 14;

            // 3D Bevel / Thickness Rim of Disc
            const thickness = Math.max(4, baseRadius * 0.055);
            const rimGrad = ctx.createLinearGradient(-rx, -ry, rx, ry);
            if (isDark) {
                rimGrad.addColorStop(0, '#5A3846');
                rimGrad.addColorStop(0.5, '#A98C63');
                rimGrad.addColorStop(1, '#3B232E');
            } else {
                rimGrad.addColorStop(0, '#7A5A3A');
                rimGrad.addColorStop(0.5, '#C7A67B');
                rimGrad.addColorStop(1, '#5D4230');
            }
            ctx.beginPath();
            ctx.ellipse(-axisX * (thickness * 0.35), thickness * 0.65, rx, ry, 0, 0, Math.PI * 2);
            ctx.fillStyle = rimGrad;
            ctx.fill();

            // Reset shadow for crisp upper face
            ctx.shadowColor = 'transparent';
            ctx.shadowBlur = 0;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 0;

            // Disc Upper Face Gradient (Champagne Gold -> Warm Rose-Plum -> Espresso Bronze from index.html)
            const faceGrad = ctx.createLinearGradient(-rx * 0.85, -ry * 0.9, rx * 0.95, ry * 0.95);
            if (isDark) {
                faceGrad.addColorStop(0, '#F3E3CA');
                faceGrad.addColorStop(0.42, '#CDB089');
                faceGrad.addColorStop(0.82, '#8A5A6A');
                faceGrad.addColorStop(1, '#4A2C3A');
            } else {
                faceGrad.addColorStop(0, '#DFC49E');
                faceGrad.addColorStop(0.48, '#B69163');
                faceGrad.addColorStop(0.88, '#8B6258');
                faceGrad.addColorStop(1, '#68454F');
            }

            ctx.beginPath();
            ctx.ellipse(0, 0, rx, ry, 0, 0, Math.PI * 2);
            ctx.fillStyle = faceGrad;
            ctx.fill();

            // Specular Champagne Rim Highlight (Crisp razor-thin metallic edge like file.mp4)
            const edgeGrad = ctx.createLinearGradient(-rx, -ry, rx, ry);
            edgeGrad.addColorStop(0, isDark ? 'rgba(255, 245, 228, 0.85)' : 'rgba(255, 252, 246, 0.9)');
            edgeGrad.addColorStop(0.5, 'rgba(205, 176, 137, 0.25)');
            edgeGrad.addColorStop(1, 'rgba(27, 17, 21, 0.2)');
            ctx.lineWidth = 1.5;
            ctx.strokeStyle = edgeGrad;
            ctx.stroke();

            ctx.restore();

            // On the top-most salon mirror disc, render the subtle clock-slot & scissors emblem
            if (i === DISC_COUNT - 1) {
                drawSalonEmblem(x, y, rx, ry, t * 0.25, isDark);
            }
        }

        requestAnimationFrame(renderLoop);
    }

    requestAnimationFrame(renderLoop);
})();
</script>
@endsection
