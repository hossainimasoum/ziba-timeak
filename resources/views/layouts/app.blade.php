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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: '#FAF7F2',
                        sand: '#F2ECE2',
                        espresso: '#1C1917',
                        terracotta: '#B45309',
                        roseclay: '#9A3412',
                        sage: '#15803D',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '"Vazirmatn"', 'system-ui', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', '"Vazirmatn"', 'serif'],
                        persian: ['"Vazirmatn"', '"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #FAF7F2;
            color: #1C1917;
            font-family: {{ $isRtl ? '"Vazirmatn", system-ui, sans-serif' : '"Plus Jakarta Sans", "Vazirmatn", system-ui, sans-serif' }};
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-amber-200 selection:text-stone-900">
    <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-ivory/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-espresso text-amber-300 font-bold text-lg shadow-sm group-hover:bg-amber-800 transition">
                            Z
                        </span>
                        <div class="leading-tight">
                            <span class="block text-lg font-bold tracking-tight text-espresso">{{ __('app.brand_name') }}</span>
                            <span class="hidden sm:block text-[11px] text-stone-500">{{ __('app.brand_tagline') }}</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        <a href="{{ route('home') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-stone-200/70 text-espresso font-semibold' : 'text-stone-600 hover:text-espresso hover:bg-stone-100' }}">
                            {{ __('app.nav_explore') }}
                        </a>
                        @auth
                            @if(auth()->user()->role === 'customer')
                                <a href="{{ route('customer.bookings.index') }}"
                                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('customer.*') ? 'bg-stone-200/70 text-espresso font-semibold' : 'text-stone-600 hover:text-espresso hover:bg-stone-100' }}">
                                    {{ __('app.nav_my_bookings') }}
                                </a>
                            @elseif(auth()->user()->role === 'salon_owner')
                                <a href="{{ route('salon.dashboard') }}"
                                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('salon.*') ? 'bg-stone-200/70 text-espresso font-semibold' : 'text-stone-600 hover:text-espresso hover:bg-stone-100' }}">
                                    {{ __('app.nav_salon_panel') }}
                                </a>
                            @elseif(auth()->user()->role === 'mobile_stylist')
                                <a href="{{ route('stylist.dashboard') }}"
                                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('stylist.*') ? 'bg-stone-200/70 text-espresso font-semibold' : 'text-stone-600 hover:text-espresso hover:bg-stone-100' }}">
                                    {{ __('app.nav_stylist_panel') }}
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.*') ? 'bg-stone-200/70 text-espresso font-semibold' : 'text-stone-600 hover:text-espresso hover:bg-stone-100' }}">
                                    {{ __('app.nav_admin_panel') }}
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Bilingual EN / FA Switcher -->
                    <div class="inline-flex items-center rounded-xl border border-stone-300 bg-white p-0.5 text-xs font-semibold shadow-sm" aria-label="Language switcher">
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'en' ? 'bg-espresso text-white' : 'text-stone-600 hover:text-espresso' }}">
                            EN
                        </a>
                        <a href="{{ route('locale.switch', 'fa') }}"
                           class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'fa' ? 'bg-espresso text-white' : 'text-stone-600 hover:text-espresso' }}">
                            فارسی
                        </a>
                    </div>

                    @auth
                        <div class="hidden sm:flex items-center gap-2 text-xs text-stone-600 bg-white border border-stone-200 rounded-xl px-3 py-1.5">
                            <span class="font-semibold text-espresso">{{ auth()->user()->name }}</span>
                            <span class="text-stone-400">•</span>
                            <span class="text-amber-800 font-medium">{{ __('app.roles.' . auth()->user()->role) }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-xs font-semibold border border-stone-300 text-stone-700 hover:bg-stone-100 transition">
                                {{ __('app.nav_logout') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:inline-flex px-3.5 py-2 rounded-xl text-sm font-semibold text-stone-700 hover:bg-stone-100 transition">
                            {{ __('app.nav_login') }}
                        </a>
                        <a href="{{ route('register') }}" class="hidden md:inline-flex px-4 py-2 rounded-xl text-sm font-semibold bg-espresso text-white hover:bg-amber-900 transition shadow-sm">
                            {{ __('app.nav_register') }}
                        </a>
                    @endauth

                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white p-2 text-stone-700 hover:bg-stone-100"
                            aria-label="Toggle Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-stone-200 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                    {{ __('app.nav_explore') }}
                </a>
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('customer.bookings.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                            {{ __('app.nav_my_bookings') }}
                        </a>
                    @elseif(auth()->user()->role === 'salon_owner')
                        <a href="{{ route('salon.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                            {{ __('app.nav_salon_panel') }}
                        </a>
                    @elseif(auth()->user()->role === 'mobile_stylist')
                        <a href="{{ route('stylist.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                            {{ __('app.nav_stylist_panel') }}
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                            {{ __('app.nav_admin_panel') }}
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-start px-3 py-2 rounded-lg text-sm font-semibold text-rose-700 hover:bg-rose-50">
                            {{ __('app.nav_logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100">
                        {{ __('app.nav_login') }}
                    </a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold bg-espresso text-white">
                        {{ __('app.nav_register') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-sm">
                    <ul class="list-disc ps-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-stone-200 bg-sand/70 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-600">
            <div class="font-semibold text-espresso">{{ __('app.brand_name') }} — {{ __('app.brand_tagline') }}</div>
            <div>{{ __('app.footer_note') }}</div>
        </div>
    </footer>
</body>
</html>
