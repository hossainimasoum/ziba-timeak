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
        body {
            background-color: #FFFFFF;
            color: #0D0D0D;
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, sans-serif' : '"Plus Jakarta Sans", "Vazirmatn", system-ui, sans-serif' }};
        }
        .vand-editorial-serif {
            font-family: {{ $isRtl ? '"Vazirmatn", tahoma, serif' : '"Playfair Display", "Vazirmatn", serif' }};
        }
        .vand-input {
            background-color: #FFFFFF;
            border: 1px solid rgba(0, 0, 0, 0.18);
            color: #0D0D0D;
            border-radius: 3px;
        }
        .vand-input:focus {
            border-color: #0D0D0D;
            outline: none;
        }
        .vand-input::placeholder {
            color: #888888;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-white text-[#0D0D0D] antialiased selection:bg-[#0D0D0D] selection:text-white">
    <!-- Inverse White VAND-style minimal header (~94px) -->
    <header class="bg-white/95 border-b border-black/10 shadow-[0_1px_16px_rgba(0,0,0,0.04)]">
        <div class="max-w-[1170px] mx-auto px-5 sm:px-8">
            <div class="flex h-[94px] items-center justify-between gap-4">
                <!-- Wide letter-spaced wordmark -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="text-sm sm:text-base font-light tracking-[0.42em] text-[#0D0D0D] uppercase group-hover:text-[#666666] transition" dir="ltr">
                        Z I B A T I M E
                    </span>
                </a>

                <!-- Minimalist Desktop Navigation & Auth Links -->
                <div class="flex items-center gap-5 sm:gap-7">
                    <nav class="hidden md:flex items-center gap-6 text-[13px] font-normal">
                        <a href="{{ route('home') }}"
                           class="transition {{ request()->routeIs('home') ? 'text-[#0D0D0D] font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                            {{ __('app.nav_explore') }}
                        </a>
                        @auth
                            @if(auth()->user()->role === 'customer')
                                <a href="{{ route('customer.bookings.index') }}"
                                   class="transition {{ request()->routeIs('customer.*') ? 'text-[#0D0D0D] font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                                    {{ __('app.nav_my_bookings') }}
                                </a>
                            @elseif(auth()->user()->role === 'salon_owner')
                                <a href="{{ route('salon.dashboard') }}"
                                   class="transition {{ request()->routeIs('salon.*') ? 'text-[#0D0D0D] font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                                    {{ __('app.nav_salon_panel') }}
                                </a>
                            @elseif(auth()->user()->role === 'mobile_stylist')
                                <a href="{{ route('stylist.dashboard') }}"
                                   class="transition {{ request()->routeIs('stylist.*') ? 'text-[#0D0D0D] font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                                    {{ __('app.nav_stylist_panel') }}
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="transition {{ request()->routeIs('admin.*') ? 'text-[#0D0D0D] font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                                    {{ __('app.nav_admin_panel') }}
                                </a>
                            @endif
                        @endauth
                    </nav>

                    <!-- Monochrome Inverse Locale Switcher -->
                    <div class="inline-flex items-center border border-black/20 rounded-[3px] text-[11px] tracking-wide overflow-hidden" aria-label="Language switcher">
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-[#0D0D0D] text-white font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                            EN
                        </a>
                        <a href="{{ route('locale.switch', 'fa') }}"
                           class="px-2.5 py-1 transition {{ app()->getLocale() === 'fa' ? 'bg-[#0D0D0D] text-white font-medium' : 'text-[#666666] hover:text-[#0D0D0D]' }}">
                            فارسی
                        </a>
                    </div>

                    @auth
                        <div class="hidden md:flex items-center gap-4 text-[13px]">
                            <span class="text-[#666666]">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-[#666666] hover:text-[#0D0D0D] transition">
                                    {{ __('app.nav_logout') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="hidden md:flex items-center gap-2 text-[13px] text-[#666666]">
                            <a href="{{ route('login') }}" class="hover:text-[#0D0D0D] transition">{{ __('app.nav_login') }}</a>
                            <span class="text-black/25">/</span>
                            <a href="{{ route('register') }}" class="hover:text-[#0D0D0D] transition">{{ __('app.nav_register') }}</a>
                        </div>
                    @endauth

                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center rounded-[3px] border border-black/20 p-2 text-[#0D0D0D] hover:bg-black/5"
                            aria-label="Toggle Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu" class="hidden md:hidden pb-5 pt-2 border-t border-black/10 space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block py-2 text-[#0D0D0D] hover:text-[#666666]">{{ __('app.nav_explore') }}</a>
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('customer.bookings.index') }}" class="block py-2 text-[#0D0D0D]">{{ __('app.nav_my_bookings') }}</a>
                    @elseif(auth()->user()->role === 'salon_owner')
                        <a href="{{ route('salon.dashboard') }}" class="block py-2 text-[#0D0D0D]">{{ __('app.nav_salon_panel') }}</a>
                    @elseif(auth()->user()->role === 'mobile_stylist')
                        <a href="{{ route('stylist.dashboard') }}" class="block py-2 text-[#0D0D0D]">{{ __('app.nav_stylist_panel') }}</a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-[#0D0D0D]">{{ __('app.nav_admin_panel') }}</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-start py-2 text-[#666666] hover:text-[#0D0D0D]">{{ __('app.nav_logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-[#0D0D0D]">{{ __('app.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="block py-2.5 text-center bg-[#0D0D0D] text-white rounded-[3px] font-normal">{{ __('app.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="max-w-[1170px] mx-auto px-5 sm:px-8 pt-6 space-y-3">
                @if(session('success'))
                    <div class="rounded-[3px] border border-black/25 bg-[#F6F6F6] px-5 py-3.5 text-sm text-[#0D0D0D]">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-[3px] border border-black bg-[#F6F6F6] px-5 py-3.5 text-sm text-[#0D0D0D]">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-[3px] border border-black bg-[#F6F6F6] px-5 py-3.5 text-sm text-[#0D0D0D]">
                        <ul class="list-disc ps-5 space-y-1 text-[#333333]">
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

    <!-- Asymmetric VAND-style Inverse White Editorial Footer -->
    <footer class="bg-[#FAFAFA] border-t border-black/10">
        <div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-16 sm:py-24 flex flex-col md:flex-row justify-between gap-12">
            <!-- Start Column: Large Wordmark + 2-paragraph Manifesto -->
            <div class="flex flex-col justify-between gap-12 max-w-[420px]">
                <div class="text-xl sm:text-2xl font-light tracking-[0.55em] text-[#0D0D0D] uppercase" dir="ltr">
                    Z I B A T I M E
                </div>
                <div class="vand-editorial-serif text-[14px] text-[#666666] space-y-5 leading-relaxed">
                    <p>{{ __('app.footer_manifesto_1') }}</p>
                    <p>{{ __('app.footer_manifesto_2') }}</p>
                </div>
            </div>

            <!-- End Column: Monochrome Seal + Vertical Navigation Links -->
            <div class="flex flex-col items-start md:items-end justify-between gap-8">
                <div class="h-[88px] w-[88px] border border-black/20 rounded-[3px] flex flex-col items-center justify-center text-center p-2 bg-white">
                    <span class="text-xs tracking-[0.3em] text-[#0D0D0D] font-light" dir="ltr">Z T</span>
                    <span class="mt-1 text-[9px] tracking-[0.15em] text-[#666666] uppercase">Verified</span>
                </div>

                <div class="flex flex-col items-start md:items-end text-[14px] leading-[2em] vand-editorial-serif">
                    <a href="{{ route('home') }}" class="text-[#0D0D0D] hover:text-[#666666] transition">{{ __('app.nav_explore') }}</a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="text-[#0D0D0D] hover:text-[#666666] transition">
                            {{ __('app.roles.' . auth()->user()->role) }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-[#0D0D0D] hover:text-[#666666] transition">{{ __('app.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="text-[#666666] hover:text-[#0D0D0D] transition">{{ __('app.nav_register') }}</a>
                    @endauth
                    <span class="text-[#777777] text-xs pt-2 font-sans">{{ __('app.footer_note') }}</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
