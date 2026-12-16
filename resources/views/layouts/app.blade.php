@php
    $isRtl = app()->getLocale() === 'fa';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.brand_name')) — {{ __('app.brand_tagline') }}</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('zibatime_theme') === 'dark') {
                    document.documentElement.classList.add('theme-dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        :root {
            --v-bg: #FFFFFF;
            --v-header: rgba(255, 255, 255, 0.96);
            --v-surface: #FFFFFF;
            --v-surface-alt: #FAFAFA;
            --v-surface-band: #F6F6F6;
            --v-text: #0D0D0D;
            --v-text-secondary: #444444;
            --v-muted: #666666;
            --v-subtle: #888888;
            --v-border: rgba(0, 0, 0, 0.13);
            --v-border-strong: rgba(0, 0, 0, 0.28);
            --v-btn-bg: #0D0D0D;
            --v-btn-text: #FFFFFF;
            --v-btn-hover: #444444;
            --v-pill-soft: #E8E8E8;
            --v-shadow: rgba(0, 0, 0, 0.04);
        }

        html.theme-dark {
            --v-bg: #000000;
            --v-header: rgba(13, 13, 13, 0.95);
            --v-surface: #141414;
            --v-surface-alt: #0D0D0D;
            --v-surface-band: #1A1A1A;
            --v-text: #FFFFFF;
            --v-text-secondary: #D4D4D4;
            --v-muted: #A0A09F;
            --v-subtle: #7E7D7D;
            --v-border: rgba(255, 255, 255, 0.14);
            --v-border-strong: rgba(255, 255, 255, 0.30);
            --v-btn-bg: #FFFFFF;
            --v-btn-text: #000000;
            --v-btn-hover: #999999;
            --v-pill-soft: #333333;
            --v-shadow: rgba(0, 0, 0, 0.35);
        }

        body {
            background-color: var(--v-bg);
            color: var(--v-text);
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, sans-serif' : '"Plus Jakarta Sans", "Vazirmatn", system-ui, sans-serif' }};
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .vand-editorial-serif {
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, serif' : '"Playfair Display", "Vazirmatn", serif' }};
        }

        .v-bg { background-color: var(--v-bg); }
        .v-header { background-color: var(--v-header); }
        .v-surface { background-color: var(--v-surface); }
        .v-surface-alt { background-color: var(--v-surface-alt); }
        .v-surface-band { background-color: var(--v-surface-band); }
        .v-text { color: var(--v-text); }
        .v-text-secondary { color: var(--v-text-secondary); }
        .v-muted { color: var(--v-muted); }
        .v-subtle { color: var(--v-subtle); }
        .v-border { border-color: var(--v-border); }
        .v-border-strong { border-color: var(--v-border-strong); }
        .v-pill-soft { background-color: var(--v-pill-soft); color: var(--v-text); }

        .v-btn-primary {
            background-color: var(--v-btn-bg);
            color: var(--v-btn-text);
            border-radius: 3px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .v-btn-primary:hover {
            background-color: var(--v-btn-hover);
        }

        .v-btn-outline {
            background-color: transparent;
            color: var(--v-text-secondary);
            border: 1px solid var(--v-border-strong);
            border-radius: 3px;
            transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
        }
        .v-btn-outline:hover {
            border-color: var(--v-text);
            color: var(--v-text);
            background-color: var(--v-surface-band);
        }

        .v-card {
            background-color: var(--v-surface);
            border: 1px solid var(--v-border);
            border-radius: 3px;
            box-shadow: 0 2px 14px var(--v-shadow);
        }
        .v-card-hover:hover {
            border-color: var(--v-text);
        }

        .vand-input {
            background-color: var(--v-surface);
            border: 1px solid var(--v-border-strong);
            color: var(--v-text);
            border-radius: 3px;
        }
        .vand-input:focus {
            border-color: var(--v-text);
            outline: none;
        }
        .vand-input::placeholder {
            color: var(--v-subtle);
        }
        .vand-input option {
            background-color: var(--v-surface);
            color: var(--v-text);
        }

        /* Theme switch button indicator visibility */
        .theme-only-dark { display: none; }
        .theme-only-light { display: inline-flex; }
        html.theme-dark .theme-only-dark { display: inline-flex; }
        html.theme-dark .theme-only-light { display: none; }
    </style>
</head>
<body class="min-h-screen flex flex-col v-bg v-text antialiased">
    <!-- Minimalist VAND Header (~94px) -->
    <header class="v-header border-b v-border shadow-[0_1px_16px_rgba(0,0,0,0.04)]">
        <div class="max-w-[1170px] mx-auto px-5 sm:px-8">
            <div class="flex h-[94px] items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <span class="whitespace-nowrap text-xs sm:text-base font-light tracking-[0.22em] sm:tracking-[0.52em] v-text uppercase group-hover:opacity-70 transition" dir="ltr">
                        ZIBATIME
                    </span>
                </a>

                <div class="flex items-center gap-3 sm:gap-5">
                    <nav class="hidden md:flex items-center gap-6 text-[13px] font-normal">
                        <a href="{{ route('home') }}"
                           class="transition {{ request()->routeIs('home') ? 'v-text font-medium' : 'v-muted hover:opacity-100' }}">
                            {{ __('app.nav_explore') }}
                        </a>
                        @auth
                            @if(auth()->user()->role === 'customer')
                                <a href="{{ route('customer.bookings.index') }}"
                                   class="transition {{ request()->routeIs('customer.*') ? 'v-text font-medium' : 'v-muted' }}">
                                    {{ __('app.nav_my_bookings') }}
                                </a>
                            @elseif(auth()->user()->role === 'salon_owner')
                                <a href="{{ route('salon.dashboard') }}"
                                   class="transition {{ request()->routeIs('salon.*') ? 'v-text font-medium' : 'v-muted' }}">
                                    {{ __('app.nav_salon_panel') }}
                                </a>
                            @elseif(auth()->user()->role === 'mobile_stylist')
                                <a href="{{ route('stylist.dashboard') }}"
                                   class="transition {{ request()->routeIs('stylist.*') ? 'v-text font-medium' : 'v-muted' }}">
                                    {{ __('app.nav_stylist_panel') }}
                                </a>
                            @elseif(auth()->user()->isAdminOrOwner())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="transition {{ request()->routeIs('admin.*') ? 'v-text font-medium' : 'v-muted' }}">
                                    {{ auth()->user()->isPlatformOwner() ? __('app.nav_owner_panel') : __('app.nav_admin_panel') }}
                                </a>
                            @endif
                        @endauth
                    </nav>

                    <!-- Dark / Light Mode Switch -->
                    <button type="button" onclick="toggleZibaTheme()"
                            title="{{ __('app.theme_toggle_label') }}"
                            aria-label="{{ __('app.theme_toggle_label') }}"
                            class="inline-flex items-center gap-1.5 border v-border-strong v-surface rounded-[3px] px-2.5 py-1 text-[11px] v-text hover:opacity-80 transition">
                        <span class="theme-only-light items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                            </svg>
                            <span>{{ __('app.theme_dark') }}</span>
                        </span>
                        <span class="theme-only-dark items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                            </svg>
                            <span>{{ __('app.theme_light') }}</span>
                        </span>
                    </button>

                    <!-- Monochrome Locale Switcher -->
                    <div class="inline-flex items-center border v-border-strong rounded-[3px] text-[11px] tracking-wide overflow-hidden" aria-label="Language switcher">
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'en' ? 'v-btn-primary rounded-none font-medium' : 'v-muted' }}">
                            EN
                        </a>
                        <a href="{{ route('locale.switch', 'fa') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'fa' ? 'v-btn-primary rounded-none font-medium' : 'v-muted' }}">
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
                                    class="relative inline-flex items-center justify-center rounded-[3px] border v-border-strong v-surface p-1.5 v-text hover:opacity-80 transition"
                                    aria-label="{{ __('app.notifications_title') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                                </svg>
                                <span id="notif-badge" class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} ms-1 rounded-full v-btn-primary px-1.5 py-0.2 text-[10px]">
                                    {{ $unreadNotifCount }}
                                </span>
                            </button>

                            <div id="notif-dropdown" class="hidden absolute end-0 mt-2 w-80 max-w-[90vw] v-card p-4 z-50 space-y-3">
                                <div class="flex items-center justify-between border-b v-border pb-2">
                                    <span class="text-xs font-medium v-text">{{ __('app.notifications_title') }}</span>
                                    <button type="button" id="notif-mark-read-btn" class="text-[11px] v-muted hover:underline">
                                        {{ __('app.mark_all_read') }}
                                    </button>
                                </div>
                                <div id="notif-list" class="space-y-2 max-h-64 overflow-y-auto text-xs">
                                    <div class="v-muted py-2">{{ __('app.loading_label') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="hidden md:flex items-center gap-4 text-[13px]">
                            <a href="{{ route('profile.edit') }}" class="v-muted hover:opacity-100 transition underline-offset-4 hover:underline">
                                {{ auth()->user()->name }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="v-muted hover:opacity-100 transition">
                                    {{ __('app.nav_logout') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="hidden md:flex items-center gap-2 text-[13px] v-muted">
                            <a href="{{ route('login') }}" class="hover:opacity-100 transition">{{ __('app.nav_login') }}</a>
                            <span class="opacity-40">/</span>
                            <a href="{{ route('register') }}" class="hover:opacity-100 transition">{{ __('app.nav_register') }}</a>
                        </div>
                    @endauth

                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center rounded-[3px] border v-border-strong p-2 v-text"
                            aria-label="Toggle Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu" class="hidden md:hidden pb-5 pt-2 border-t v-border space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block py-2 v-text">{{ __('app.nav_explore') }}</a>
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('customer.bookings.index') }}" class="block py-2 v-text">{{ __('app.nav_my_bookings') }}</a>
                    @elseif(auth()->user()->role === 'salon_owner')
                        <a href="{{ route('salon.dashboard') }}" class="block py-2 v-text">{{ __('app.nav_salon_panel') }}</a>
                    @elseif(auth()->user()->role === 'mobile_stylist')
                        <a href="{{ route('stylist.dashboard') }}" class="block py-2 v-text">{{ __('app.nav_stylist_panel') }}</a>
                    @elseif(auth()->user()->isAdminOrOwner())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 v-text">
                            {{ auth()->user()->isPlatformOwner() ? __('app.nav_owner_panel') : __('app.nav_admin_panel') }}
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="block py-2 v-text">{{ __('app.profile_title') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-start py-2 v-muted">{{ __('app.nav_logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 v-text">{{ __('app.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="block py-2.5 text-center v-btn-primary font-normal">{{ __('app.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="max-w-[1170px] mx-auto px-5 sm:px-8 pt-6 space-y-3">
                @if(session('success'))
                    <div class="rounded-[3px] border v-border-strong v-surface-band px-5 py-3.5 text-sm v-text">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-[3px] border v-border-strong v-surface-band px-5 py-3.5 text-sm v-text">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-[3px] border v-border-strong v-surface-band px-5 py-3.5 text-sm v-text">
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

    <!-- Asymmetric VAND Editorial Footer -->
    <footer class="v-surface-alt border-t v-border">
        <div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-16 sm:py-24 flex flex-col md:flex-row justify-between gap-12">
            <div class="flex flex-col justify-between gap-12 max-w-[420px]">
                <div class="text-xl sm:text-2xl font-light tracking-[0.55em] v-text uppercase" dir="ltr">
                    Z I B A T I M E
                </div>
                <div class="vand-editorial-serif text-[14px] v-muted space-y-5 leading-relaxed">
                    <p>{{ __('app.footer_manifesto_1') }}</p>
                    <p>{{ __('app.footer_manifesto_2') }}</p>
                </div>
            </div>

            <div class="flex flex-col items-start md:items-end justify-between gap-8">
                <div class="h-[88px] w-[88px] border v-border-strong rounded-[3px] flex flex-col items-center justify-center text-center p-2 v-surface">
                    <span class="text-xs tracking-[0.3em] v-text font-light" dir="ltr">Z T</span>
                    <span class="mt-1 text-[9px] tracking-[0.15em] v-muted uppercase">Verified</span>
                </div>

                <div class="flex flex-col items-start md:items-end text-[14px] leading-[2em] vand-editorial-serif">
                    <a href="{{ route('home') }}" class="v-text hover:opacity-70 transition">{{ __('app.nav_explore') }}</a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="v-text hover:opacity-70 transition">
                            {{ __('app.roles.' . auth()->user()->role) }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="v-text hover:opacity-70 transition">{{ __('app.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="v-muted hover:opacity-100 transition">{{ __('app.nav_register') }}</a>
                    @endauth
                    <span class="v-subtle text-xs pt-2 font-sans">{{ __('app.footer_note') }}</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleZibaTheme() {
            var root = document.documentElement;
            var isDark = root.classList.toggle('theme-dark');
            try {
                localStorage.setItem('zibatime_theme', isDark ? 'dark' : 'light');
            } catch (e) {}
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
                        row.className = 'block rounded-[3px] border v-border p-2.5 hover:opacity-80 ' + (item.unread ? 'v-surface-band' : 'v-surface');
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
