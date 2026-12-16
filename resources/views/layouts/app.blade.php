@php
    $isRtl = app()->getLocale() === 'fa';
    $user = auth()->user();
    $bookingsRoute = $user
        ? route($user->dashboardRouteName())
        : route('login');
    $isHomeActive = request()->routeIs('home') && request()->query('type') !== 'salon' && request()->query('type') !== 'mobile_stylist';
    $isBookingsActive = request()->routeIs('customer.*', 'salon.*', 'stylist.*', 'admin.*');
    $isMobileActive = request()->routeIs('mobile.hub') || request()->query('type') === 'mobile_stylist';
    $isProfileActive = request()->routeIs('profile.*');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="theme-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1b1115">
    <title>@yield('title', __('app.brand_name')) — {{ __('app.brand_tagline') }}</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('zibatime_theme');
                if (saved === 'light') {
                    document.documentElement.classList.remove('theme-dark');
                } else {
                    document.documentElement.classList.add('theme-dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Vazirmatn:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '"Vazirmatn"', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', '"Vazirmatn"', 'serif'],
                        persian: ['"Vazirmatn"', 'tahoma', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Warm Espresso & Champagne-Gold Palette from index.html (Dark default + Light inverse) */
        :root {
            --v-bg: #F6EFE8;
            --v-header: rgba(246, 239, 232, 0.88);
            --v-surface: #FFFFFF;
            --v-surface-alt: #EFE5DB;
            --v-surface-band: #E9DDD0;
            --v-text: #23161B;
            --v-text-secondary: #4D3941;
            --v-muted: #78646C;
            --v-subtle: #9A868E;
            --v-border: rgba(120, 90, 65, 0.18);
            --v-border-strong: rgba(120, 90, 65, 0.34);
            --v-acc: #8B6941;
            --v-acc-hover: #725431;
            --v-acc-soft: rgba(139, 105, 65, 0.14);
            --v-on-acc: #FFFDF9;
            --v-btn-bg: #8B6941;
            --v-btn-text: #FFFDF9;
            --v-btn-hover: #725431;
            --v-pill-soft: rgba(139, 105, 65, 0.15);
            --v-ok: #2F8A68;
            --v-warn: #B88022;
            --v-bad: #C2434A;
            --v-shadow: rgba(35, 22, 27, 0.08);
            --v-glass: rgba(255, 251, 246, 0.84);
        }

        html.theme-dark {
            --v-bg: #1B1115;
            --v-header: rgba(27, 17, 21, 0.84);
            --v-surface: #251A1F;
            --v-surface-alt: #20151A;
            --v-surface-band: #30232A;
            --v-text: #F3EBE4;
            --v-text-secondary: #D9CCC3;
            --v-muted: #B6A79F;
            --v-subtle: #7F716A;
            --v-border: rgba(226, 206, 178, 0.14);
            --v-border-strong: rgba(226, 206, 178, 0.30);
            --v-acc: #CDB089;
            --v-acc-hover: #DCC39F;
            --v-acc-soft: rgba(205, 176, 137, 0.14);
            --v-on-acc: #1B1115;
            --v-btn-bg: #CDB089;
            --v-btn-text: #1B1115;
            --v-btn-hover: #DCC39F;
            --v-pill-soft: rgba(205, 176, 137, 0.16);
            --v-ok: #86C9A8;
            --v-warn: #E2B663;
            --v-bad: #E8837F;
            --v-shadow: rgba(0, 0, 0, 0.42);
            --v-glass: rgba(37, 26, 31, 0.82);
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }

        body {
            background-color: var(--v-bg);
            color: var(--v-text);
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, sans-serif' : '"Plus Jakarta Sans", "Vazirmatn", system-ui, sans-serif' }};
            transition: background-color 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        .vand-editorial-serif {
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, serif' : '"Playfair Display", "Vazirmatn", serif' }};
        }

        .v-bg { background-color: var(--v-bg); }
        .v-header {
            background-color: var(--v-header);
            -webkit-backdrop-filter: blur(20px) saturate(1.4);
            backdrop-filter: blur(20px) saturate(1.4);
        }
        .v-surface { background-color: var(--v-surface); }
        .v-surface-alt { background-color: var(--v-surface-alt); }
        .v-surface-band { background-color: var(--v-surface-band); }
        .v-text { color: var(--v-text); }
        .v-text-secondary { color: var(--v-text-secondary); }
        .v-muted { color: var(--v-muted); }
        .v-subtle { color: var(--v-subtle); }
        .v-acc-text { color: var(--v-acc); }
        .v-border { border-color: var(--v-border); }
        .v-border-strong { border-color: var(--v-border-strong); }
        .v-pill-soft { background-color: var(--v-pill-soft); color: var(--v-acc); }

        .v-btn-primary {
            background-color: var(--v-btn-bg);
            color: var(--v-btn-text);
            border-radius: 999px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.18s ease, color 0.2s ease;
        }
        .v-btn-primary:hover {
            background-color: var(--v-btn-hover);
        }
        .v-btn-primary:active {
            transform: scale(0.97);
        }

        .v-btn-outline {
            background-color: transparent;
            color: var(--v-text);
            border: 1px solid var(--v-border-strong);
            border-radius: 999px;
            transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
        }
        .v-btn-outline:hover {
            border-color: var(--v-acc);
            color: var(--v-acc);
            background-color: var(--v-acc-soft);
        }

        .v-card {
            background-color: var(--v-surface);
            border: 1px solid var(--v-border);
            border-radius: 16px;
            box-shadow: 0 10px 30px var(--v-shadow);
        }
        .v-card-hover:hover {
            border-color: var(--v-acc);
        }

        .vand-input {
            background-color: var(--v-surface);
            border: 1px solid var(--v-border-strong);
            color: var(--v-text);
            border-radius: 12px;
            transition: border-color 0.2s ease;
        }
        .vand-input:focus {
            border-color: var(--v-acc);
            outline: none;
        }
        .vand-input::placeholder {
            color: var(--v-subtle);
        }
        .vand-input option {
            background-color: var(--v-surface);
            color: var(--v-text);
        }

        /* Top Menu Underline Effect from index.html */
        .ny-toplink {
            position: relative;
            padding: 6px 0;
            color: var(--v-muted);
            font-size: 14.5px;
            transition: color 0.25s ease;
        }
        .ny-toplink::after {
            content: '';
            position: absolute;
            inset-inline: 0;
            bottom: 0;
            height: 1px;
            background: var(--v-acc);
            transform: scaleX(0);
            transform-origin: {{ $isRtl ? 'right' : 'left' }};
            transition: transform 0.45s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .ny-toplink:hover,
        .ny-toplink.is-active {
            color: var(--v-text);
        }
        .ny-toplink:hover::after,
        .ny-toplink.is-active::after {
            transform: scaleX(1);
        }

        /* Nowbat-Ara Floating Dock Sidebar (Right on Desktop RTL / Left on LTR, Bottom Pill on Mobile) */
        .na-sidebar {
            position: fixed;
            z-index: 48;
            display: flex;
            background: var(--v-glass);
            -webkit-backdrop-filter: saturate(1.8) blur(22px);
            backdrop-filter: saturate(1.8) blur(22px);
            box-shadow: 0 12px 34px var(--v-shadow);
            border: 1px solid var(--v-border-strong);
        }
        .na-sidebar a {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            font-size: 11px;
            color: var(--v-muted);
            padding: 8px 10px;
            border-radius: 18px;
            min-width: 62px;
            transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .na-sidebar a:hover {
            color: var(--v-text);
        }
        .na-sidebar a.is-on {
            color: var(--v-acc);
            background: var(--v-acc-soft);
            font-weight: 700;
        }
        .na-logo-badge {
            display: none;
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: var(--v-acc);
            color: var(--v-on-acc);
            place-items: center;
            margin-bottom: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        @media (max-width: 1023px) {
            .na-sidebar {
                left: 12px;
                right: 12px;
                bottom: max(12px, env(safe-area-inset-bottom));
                height: 68px;
                border-radius: 28px;
                justify-content: space-around;
                align-items: center;
            }
            .na-shell-pad {
                padding-bottom: 96px;
            }
        }
        @media (min-width: 1024px) {
            .na-sidebar {
                {{ $isRtl ? 'right: 18px;' : 'left: 18px;' }}
                top: 96px;
                bottom: 24px;
                width: 86px;
                border-radius: 30px;
                flex-direction: column;
                align-items: center;
                gap: 10px;
                padding: 18px 6px;
            }
            .na-logo-badge {
                display: grid;
            }
            .na-shell-pad {
                {{ $isRtl ? 'padding-right: 112px;' : 'padding-left: 112px;' }}
            }
        }

        /* Segmented Control (Nowbat-Ara Bookings Tabs) */
        .na-seg {
            display: flex;
            background: var(--v-surface);
            border: 1px solid var(--v-border);
            border-radius: 15px;
            padding: 4px;
        }
        .na-seg button {
            flex: 1;
            padding: 9px 8px;
            border-radius: 12px;
            font-size: 13.5px;
            color: var(--v-muted);
            text-align: center;
            transition: all 0.25s ease;
        }
        .na-seg button.is-on {
            background: var(--v-surface-band);
            color: var(--v-text);
            font-weight: 700;
            box-shadow: 0 2px 10px var(--v-shadow);
        }

        .theme-only-dark { display: none; }
        .theme-only-light { display: inline-flex; }
        html.theme-dark .theme-only-dark { display: inline-flex; }
        html.theme-dark .theme-only-light { display: none; }
    </style>
</head>
<body class="min-h-screen flex flex-col v-bg v-text antialiased">
    <!-- Top Header Menu (index.html style: Brand + خانه | خدمات | آرایشگاه‌ها | آرایشگرها + ورود / ثبت‌نام) -->
    <header class="sticky top-0 z-50 v-header border-b v-border">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-8">
            <div class="flex h-[76px] items-center justify-between gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                        <span class="w-2.5 h-2.5 rotate-45 block" style="background: var(--v-acc);"></span>
                        <span class="text-xl font-light tracking-tight v-text group-hover:opacity-80 transition">
                            {{ __('app.brand_name') }}
                        </span>
                    </a>

                    <!-- Top Navigation Bar (خانه | خدمات | آرایشگاه‌ها | آرایشگرها) -->
                    <nav class="hidden md:flex items-center gap-7">
                        <a href="{{ route('home') }}"
                           class="ny-toplink {{ $isHomeActive ? 'is-active' : '' }}">
                            {{ __('app.nav_home') }}
                        </a>
                        <a href="{{ route('home') }}#services-section"
                           class="ny-toplink">
                            {{ __('app.nav_services') }}
                        </a>
                        <a href="{{ route('home', ['type' => 'salon']) }}"
                           class="ny-toplink {{ request()->query('type') === 'salon' ? 'is-active' : '' }}">
                            {{ __('app.nav_salons') }}
                        </a>
                        <a href="{{ route('mobile.hub') }}"
                           class="ny-toplink {{ $isMobileActive ? 'is-active' : '' }}">
                            {{ __('app.nav_stylists') }}
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3.5">
                    <!-- Dark / Light Mode Switch -->
                    <button type="button" onclick="toggleZibaTheme()"
                            title="{{ __('app.theme_toggle_label') }}"
                            aria-label="{{ __('app.theme_toggle_label') }}"
                            class="inline-flex items-center gap-1.5 border v-border-strong v-surface rounded-full px-3 py-1.5 text-[11px] v-text hover:opacity-85 transition">
                        <span class="theme-only-light items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('app.theme_dark') }}</span>
                        </span>
                        <span class="theme-only-dark items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('app.theme_light') }}</span>
                        </span>
                    </button>

                    <!-- Language Switcher -->
                    <div class="inline-flex items-center border v-border-strong rounded-full text-[11px] overflow-hidden" aria-label="Language switcher">
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'en' ? 'v-btn-primary rounded-none' : 'v-muted' }}">
                            EN
                        </a>
                        <a href="{{ route('locale.switch', 'fa') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'fa' ? 'v-btn-primary rounded-none' : 'v-muted' }}">
                            فارسی
                        </a>
                    </div>

                    @auth
                        @php
                            $unreadNotifCount = auth()->user()->appNotifications()->whereNull('read_at')->count();
                        @endphp
                        <!-- Header Notification Bell -->
                        <div class="relative">
                            <button type="button" id="notif-bell-btn"
                                    onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')"
                                    class="relative inline-flex items-center justify-center rounded-full border v-border-strong v-surface w-9 h-9 v-text hover:opacity-80 transition"
                                    aria-label="{{ __('app.notifications_title') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                                </svg>
                                <span id="notif-badge" class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} absolute -top-1 -end-1 rounded-full v-btn-primary px-1.5 text-[10px]">
                                    {{ $unreadNotifCount }}
                                </span>
                            </button>

                            <div id="notif-dropdown" class="hidden absolute end-0 mt-2 w-80 max-w-[90vw] v-card p-4 z-50 space-y-3">
                                <div class="flex items-center justify-between border-b v-border pb-2">
                                    <span class="text-xs font-semibold v-text">{{ __('app.notifications_title') }}</span>
                                    <button type="button" id="notif-mark-read-btn" class="text-[11px] v-acc-text hover:underline">
                                        {{ __('app.mark_all_read') }}
                                    </button>
                                </div>
                                <div id="notif-list" class="space-y-2 max-h-64 overflow-y-auto text-xs">
                                    <div class="v-muted py-2">{{ __('app.loading_label') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="hidden md:flex items-center gap-3 text-[13.5px]">
                            <a href="{{ $bookingsRoute }}" class="v-muted hover:v-text transition">
                                @if(auth()->user()->role === 'salon_owner')
                                    {{ __('app.nav_salon_panel') }}
                                @elseif(auth()->user()->role === 'mobile_stylist')
                                    {{ __('app.nav_stylist_panel') }}
                                @elseif(auth()->user()->isAdminOrOwner())
                                    {{ auth()->user()->isPlatformOwner() ? __('app.nav_owner_panel') : __('app.nav_admin_panel') }}
                                @else
                                    {{ __('app.nav_my_bookings') }}
                                @endif
                            </a>
                            <a href="{{ route('profile.edit') }}" class="v-acc-text font-medium hover:underline">
                                {{ auth()->user()->name }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="v-btn-outline px-4 py-1.5 text-xs">
                                    {{ __('app.nav_logout') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="hidden md:flex items-center gap-3 text-[14px]">
                            <a href="{{ route('login') }}" class="v-text hover:opacity-80 transition px-2 py-1">
                                {{ __('app.nav_login') }}
                            </a>
                            <a href="{{ route('register') }}" class="v-btn-primary px-5 py-2 text-xs">
                                {{ __('app.nav_register') }}
                            </a>
                        </div>
                    @endauth

                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center rounded-full border v-border-strong w-9 h-9 v-text"
                            aria-label="Toggle Menu">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Top Drawer -->
            <div id="mobile-menu" class="hidden md:hidden pb-5 pt-3 border-t v-border space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block py-2 v-text">{{ __('app.nav_home') }}</a>
                <a href="{{ route('home') }}#services-section" class="block py-2 v-text">{{ __('app.nav_services') }}</a>
                <a href="{{ route('home', ['type' => 'salon']) }}" class="block py-2 v-text">{{ __('app.nav_salons') }}</a>
                <a href="{{ route('mobile.hub') }}" class="block py-2 v-text">{{ __('app.nav_stylists') }}</a>
                @auth
                    <a href="{{ $bookingsRoute }}" class="block py-2 v-acc-text font-medium">{{ __('app.nav_my_bookings') }}</a>
                    <a href="{{ route('profile.edit') }}" class="block py-2 v-text">{{ __('app.profile_title') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-start py-2 v-muted">{{ __('app.nav_logout') }}</button>
                    </form>
                @else
                    <div class="pt-2 flex gap-2">
                        <a href="{{ route('login') }}" class="flex-1 py-2.5 text-center v-btn-outline">{{ __('app.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2.5 text-center v-btn-primary">{{ __('app.nav_register') }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Nowbat-Ara Floating Sidebar Menu (Scissors Badge + خانه | نوبت‌ها | سیار | پروفایل) -->
    <nav class="na-sidebar" aria-label="Quick Navigation">
        <a href="{{ route('home') }}" class="na-logo-badge" title="{{ __('app.brand_name') }}" style="min-width:46px;padding:0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6" cy="6" r="2.6"/><circle cx="6" cy="18" r="2.6"/><path d="M8 7.5L20 18M8 16.5L20 6"/>
            </svg>
        </a>

        <a href="{{ route('home') }}" class="{{ $isHomeActive ? 'is-on' : '' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>
            </svg>
            <span>{{ __('app.nav_home') }}</span>
        </a>

        <a href="{{ $bookingsRoute }}" class="{{ $isBookingsActive ? 'is-on' : '' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="3.5"/><path d="M8 3v4M16 3v4M3 10h18"/>
            </svg>
            <span>{{ __('app.nav_bookings_short') }}</span>
        </a>

        <a href="{{ route('mobile.hub') }}" class="{{ $isMobileActive ? 'is-on' : '' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 17v-4l2-5.5h12L20 13v4"/><path d="M3.5 17h17"/><circle cx="8" cy="17" r="1.7"/><circle cx="16" cy="17" r="1.7"/><path d="M4 13h16"/>
            </svg>
            <span>{{ __('app.nav_mobile_short') }}</span>
        </a>

        <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="{{ $isProfileActive ? 'is-on' : '' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
            </svg>
            <span>{{ __('app.nav_profile_short') }}</span>
        </a>
    </nav>

    <div class="na-shell-pad flex-1 flex flex-col">
        <main class="flex-1">
            @if(session('success') || session('error') || $errors->any())
                <div class="max-w-[1220px] mx-auto px-5 sm:px-8 pt-6 space-y-3">
                    @if(session('success'))
                        <div class="rounded-2xl border v-border-strong v-surface px-5 py-3.5 text-sm v-text flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full" style="background: var(--v-ok);"></span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-2xl border v-border-strong v-surface px-5 py-3.5 text-sm v-text flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full" style="background: var(--v-bad);"></span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="rounded-2xl border v-border-strong v-surface px-5 py-3.5 text-sm v-text">
                            <ul class="list-disc ps-5 space-y-1 v-text-secondary">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="v-surface-alt border-t v-border mt-12">
            <div class="max-w-[1220px] mx-auto px-5 sm:px-8 py-14 flex flex-col md:flex-row justify-between gap-10">
                <div class="space-y-4 max-w-md">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rotate-45 block" style="background: var(--v-acc);"></span>
                        <span class="text-xl font-light v-text">{{ __('app.brand_name') }}</span>
                    </div>
                    <p class="text-sm v-muted leading-relaxed">{{ __('app.footer_manifesto_2') }}</p>
                </div>

                <div class="grid grid-cols-2 gap-10 text-sm">
                    <div class="space-y-2">
                        <div class="font-semibold v-text text-xs uppercase tracking-wider">{{ __('app.nav_explore') }}</div>
                        <a href="{{ route('home') }}#services-section" class="block v-muted hover:v-text">{{ __('app.nav_services') }}</a>
                        <a href="{{ route('home', ['type' => 'salon']) }}" class="block v-muted hover:v-text">{{ __('app.nav_salons') }}</a>
                        <a href="{{ route('mobile.hub') }}" class="block v-muted hover:v-text">{{ __('app.nav_stylists') }}</a>
                    </div>
                    <div class="space-y-2">
                        <div class="font-semibold v-text text-xs uppercase tracking-wider">{{ __('app.account_type') }}</div>
                        @auth
                            <a href="{{ $bookingsRoute }}" class="block v-muted hover:v-text">{{ __('app.roles.' . auth()->user()->role) }}</a>
                            <a href="{{ route('profile.edit') }}" class="block v-muted hover:v-text">{{ __('app.nav_profile_short') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="block v-muted hover:v-text">{{ __('app.nav_login') }}</a>
                            <a href="{{ route('register') }}" class="block v-muted hover:v-text">{{ __('app.nav_register') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
            <div class="max-w-[1220px] mx-auto px-5 sm:px-8 py-5 border-t v-border flex flex-wrap items-center justify-between gap-4 text-xs v-subtle">
                <span>© {{ date('Y') }} {{ __('app.brand_name') }}</span>
                <span>{{ __('app.footer_note') }}</span>
            </div>
        </footer>
    </div>

    <script>
        function toggleZibaTheme() {
            var root = document.documentElement;
            var isDark = root.classList.toggle('theme-dark');
            try {
                localStorage.setItem('zibatime_theme', isDark ? 'dark' : 'light');
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('zibatime:theme-changed'));
        }

        @auth
        (function () {
            const bellBtn = document.getElementById('notif-bell-btn');
            const badgeEl = document.getElementById('notif-badge');
            const listEl = document.getElementById('notif-list');
            const markBtn = document.getElementById('notif-mark-read-btn');
            if (!bellBtn || !listEl) return;

            const pollUrl = @json(route('notifications.poll'));
            const readUrl = @json(route('notifications.read_all'));
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            async function refreshNotifications() {
                try {
                    const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.unread_count > 0) {
                        badgeEl.textContent = data.unread_count;
                        badgeEl.classList.remove('hidden');
                    } else {
                        badgeEl.classList.add('hidden');
                    }
                    if (!data.items || data.items.length === 0) {
                        listEl.innerHTML = '<div class="v-muted py-2">{{ __("app.no_notifications") }}</div>';
                        return;
                    }
                    listEl.innerHTML = '';
                    data.items.forEach(function (item) {
                        const row = document.createElement('a');
                        row.href = item.link || '#';
                        row.className = 'block rounded-xl border v-border p-2.5 hover:opacity-85 ' + (item.unread ? 'v-surface-band' : 'v-surface');
                        const t = document.createElement('div');
                        t.className = 'font-medium v-text';
                        t.textContent = item.title;
                        row.appendChild(t);
                        if (item.body) {
                            const b = document.createElement('div');
                            b.className = 'v-muted mt-0.5 line-clamp-2';
                            b.textContent = item.body;
                            row.appendChild(b);
                        }
                        const ts = document.createElement('div');
                        ts.className = 'text-[10px] v-subtle mt-1';
                        ts.textContent = item.created_at;
                        row.appendChild(ts);
                        listEl.appendChild(row);
                    });
                } catch (e) {}
            }

            if (markBtn) {
                markBtn.addEventListener('click', async function () {
                    await fetch(readUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                    refreshNotifications();
                });
            }

            refreshNotifications();
            setInterval(refreshNotifications, 8000);
        })();
        @endauth
    </script>
</body>
</html>
