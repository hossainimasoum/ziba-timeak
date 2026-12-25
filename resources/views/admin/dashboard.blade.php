@extends('layouts.app')

@section('title', auth()->user()->isPlatformOwner() ? __('app.owner_dashboard_title') : __('app.admin_dashboard_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'fa';
    $isOwner = auth()->user()->isPlatformOwner();
    $assignableRoles = $isOwner
        ? [\App\Models\User::ROLE_CUSTOMER, \App\Models\User::ROLE_SALON_OWNER, \App\Models\User::ROLE_MOBILE_STYLIST, \App\Models\User::ROLE_ADMIN]
        : [\App\Models\User::ROLE_CUSTOMER, \App\Models\User::ROLE_SALON_OWNER, \App\Models\User::ROLE_MOBILE_STYLIST];
@endphp

<div class="wrap" style="padding-top:20px;padding-bottom:90px;">
    <div class="hdr" style="border-bottom:1px solid var(--line);margin-bottom:18px;">
        <div>
            <h1>{{ $isOwner ? __('app.owner_dashboard_title') : __('app.admin_dashboard_title') }}</h1>
            <div class="sub">{{ $isOwner ? __('app.owner_dashboard_subtitle') : __('app.admin_dashboard_subtitle') }}</div>
        </div>
        <span class="tag">{{ __('app.roles.' . auth()->user()->role) }}</span>
    </div>

    <!-- Horizontal Top Menu Tabs for Owner / Admin Panel -->
    <div class="panel-tabs" role="tablist">
        <button type="button" data-atab="overview" onclick="switchAdminTab('overview')" class="on">
            {{ $isRtl ? 'نمای کلی و مالی' : 'Overview' }}
        </button>
        <button type="button" data-atab="approvals" onclick="switchAdminTab('approvals')">
            {{ __('app.admin_approvals') }}
            @if(($stats['pending_salons'] + $stats['pending_stylists']) > 0)
                <span class="tag warn">{{ $stats['pending_salons'] + $stats['pending_stylists'] }}</span>
            @endif
        </button>
        <button type="button" data-atab="users" onclick="switchAdminTab('users')">
            {{ __('app.admin_users') }} ({{ $users->count() }})
        </button>
        <button type="button" data-atab="bookings" onclick="switchAdminTab('bookings')">
            {{ $isRtl ? 'سفارش‌ها و نوبت‌ها' : 'Global Bookings' }} ({{ $allBookings->count() }})
        </button>
        <button type="button" data-atab="reports" onclick="switchAdminTab('reports')">
            {{ __('app.admin_reports') }} ({{ $reports->count() }})
        </button>
        <button type="button" data-atab="reviews" onclick="switchAdminTab('reviews')">
            {{ $isRtl ? 'نظرات مشتریان' : 'Reviews' }} ({{ $reviews->count() }})
        </button>
    </div>

    <!-- TAB 1: Overview & Create Staff Admin -->
    <div id="admin-pane-overview" class="space-y-6">
        <div class="statg">
            <div class="card stat"><span class="mute sm">{{ __('app.total_users_count') }}</span><b>{{ $stats['users'] }}</b></div>
            <div class="card stat"><span class="mute sm">{{ __('app.pending_salons_count') }}</span><b>{{ $stats['pending_salons'] }}</b></div>
            <div class="card stat"><span class="mute sm">{{ __('app.pending_stylists_count') }}</span><b>{{ $stats['pending_stylists'] }}</b></div>
            <div class="card stat"><span class="mute sm">{{ __('app.open_reports_count') }}</span><b>{{ $stats['open_reports'] }}</b></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="card stat"><span class="mute sm">{{ __('app.total_bookings') }}</span><b>{{ $stats['total_bookings'] }}</b></div>
            <div class="card stat"><span class="mute sm">{{ __('app.verified_deposits_total') }}</span><b>{{ number_format($stats['verified_deposits']) }} <span class="sm mute">{{ __('app.currency') }}</span></b></div>
            <div class="card stat"><span class="mute sm">{{ __('app.gross_booking_volume') }}</span><b>{{ number_format($stats['gross_revenue']) }} <span class="sm mute">{{ __('app.currency') }}</span></b></div>
        </div>

        @if($isOwner)
            <div class="card pad space-y-4">
                <div>
                    <h2 class="big">{{ __('app.create_staff_admin_title') }}</h2>
                    <p class="mute sm" style="margin-top:4px">{{ __('app.create_staff_admin_hint') }}</p>
                </div>
                <form method="POST" action="{{ route('admin.staff.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    @csrf
                    <div>
                        <label class="l">{{ __('app.full_name') }}</label>
                        <input type="text" name="name" required class="inp">
                    </div>
                    <div>
                        <label class="l">{{ __('app.email') }}</label>
                        <input type="email" name="email" required dir="ltr" class="inp">
                    </div>
                    <div>
                        <label class="l">{{ __('app.phone') }}</label>
                        <input type="text" name="phone" required dir="ltr" class="inp">
                    </div>
                    <div>
                        <label class="l">{{ __('app.city') }}</label>
                        <input type="text" name="city" value="Tehran" required class="inp">
                    </div>
                    <div>
                        <label class="l">{{ __('app.temp_password_label') }}</label>
                        <div class="flex gap-2">
                            <input type="text" name="password" minlength="8" required dir="ltr" placeholder="min 8 chars" class="inp">
                            <button type="submit" class="btn s" style="flex:none">{{ __('app.create_admin_btn') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- TAB 2: Salon & Mobile Stylist Approvals (Searchable + Top 5 Default + Delete Button) -->
    <div id="admin-pane-approvals" class="hidden space-y-5">
        <div class="card pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="big">{{ __('app.admin_approvals') }}</h2>
                <input type="text" id="adminSearchProviders" oninput="filterList('provider-row', this.value, 'providerToggleBtn', 5)"
                       placeholder="{{ $isRtl ? 'جستجوی سالن یا آرایشگر...' : 'Search salons or stylists...' }}"
                       class="inp" style="max-width:300px;padding:9px 14px;">
            </div>

            <div class="space-y-3">
                @php $pIdx = 0; @endphp
                @foreach($salons as $salon)
                    <div class="row provider-row {{ $pIdx >= 5 ? 'hidden' : '' }}" data-search="{{ strtolower($salon->name_en.' '.$salon->name_fa.' '.$salon->city_en.' '.$salon->owner?->email) }}" style="flex-wrap:wrap">
                        <div class="grow">
                            <div class="meta">
                                <span class="tag">{{ __('app.categories.' . $salon->category) }}</span>
                                <x-status-badge :status="$salon->status" />
                            </div>
                            <div class="b" style="margin-top:6px">{{ $salon->name_en }} / {{ $salon->name_fa }}</div>
                            <div class="mute sm">{{ $salon->city_en }} • {{ $salon->owner?->name }} ({{ $salon->owner?->email }})</div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.salons.status', $salon) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="admin_note" value="{{ $salon->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}" class="inp" style="width:180px;padding:8px 12px;">
                                <button type="submit" name="status" value="approved" class="btn s">{{ __('app.approve_btn') }}</button>
                                <button type="submit" name="status" value="rejected" class="btn ghost s">{{ __('app.reject_btn') }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.salons.delete', $salon) }}" onsubmit="return confirm('{{ $isRtl ? 'آیا از حذف کامل این سالن مطمئن هستید؟' : 'Permanently delete this salon?' }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn bad s">{{ __('app.delete_label') }}</button>
                            </form>
                        </div>
                    </div>
                    @php $pIdx++; @endphp
                @endforeach

                @foreach($stylists as $stylist)
                    <div class="row provider-row {{ $pIdx >= 5 ? 'hidden' : '' }}" data-search="{{ strtolower($stylist->display_name_en.' '.$stylist->display_name_fa.' '.$stylist->city_en.' '.$stylist->user?->email) }}" style="flex-wrap:wrap">
                        <div class="grow">
                            <div class="meta">
                                <span class="tag">{{ __('app.categories.' . $stylist->specialty) }}</span>
                                <x-status-badge :status="$stylist->status" />
                            </div>
                            <div class="b" style="margin-top:6px">{{ $stylist->display_name_en }} / {{ $stylist->display_name_fa }}</div>
                            <div class="mute sm">{{ $stylist->city_en }} • {{ $stylist->user?->name }} ({{ $stylist->user?->email }})</div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.stylists.status', $stylist) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="admin_note" value="{{ $stylist->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}" class="inp" style="width:180px;padding:8px 12px;">
                                <button type="submit" name="status" value="approved" class="btn s">{{ __('app.approve_btn') }}</button>
                                <button type="submit" name="status" value="rejected" class="btn ghost s">{{ __('app.reject_btn') }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.stylists.delete', $stylist) }}" onsubmit="return confirm('{{ $isRtl ? 'آیا از حذف کامل این آرایشگر سیار مطمئن هستید؟' : 'Permanently delete this mobile stylist?' }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn bad s">{{ __('app.delete_label') }}</button>
                            </form>
                        </div>
                    </div>
                    @php $pIdx++; @endphp
                @endforeach
            </div>

            @if($pIdx > 5)
                <div class="center pt-2">
                    <button type="button" id="providerToggleBtn" onclick="toggleShowAll('provider-row', this, 5)" class="btn ghost s">
                        {{ $isRtl ? 'نمایش همه (' . $pIdx . ')' : 'Show All (' . $pIdx . ')' }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 3: Manage Users (Top 5 Featured + Live Search + Delete User Button) -->
    <div id="admin-pane-users" class="hidden space-y-5">
        <div class="card pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="big">{{ __('app.admin_users') }}</h2>
                    <p class="mute sm">{{ $isRtl ? '۵ کاربر کلیدی نمایش داده شده‌اند — برای یافتن سایر کاربران جست‌وجو کنید یا همه را باز کنید.' : 'Showing top 5 key users — search by name, email, or city to find any user.' }}</p>
                </div>
                <input type="text" id="adminSearchUsers" oninput="filterList('user-row', this.value, 'userToggleBtn', 5)"
                       placeholder="{{ $isRtl ? 'جستجوی نام، ایمیل یا شهر کاربر...' : 'Search user by name, email, role...' }}"
                       class="inp" style="max-width:320px;padding:9px 14px;">
            </div>

            <div class="space-y-3">
                @foreach($users as $uIdx => $u)
                    <div class="row user-row {{ $uIdx >= 5 ? 'hidden' : '' }}" data-search="{{ strtolower($u->name.' '.$u->email.' '.$u->city.' '.$u->role) }}" style="flex-wrap:wrap">
                        <div class="grow" style="min-width:210px">
                            <div class="b">{{ $u->name }}</div>
                            <div class="mute sm" dir="ltr">{{ $u->email }} • {{ $u->city }}</div>
                        </div>

                        @if($u->isPlatformOwner())
                            <div class="flex items-center gap-2">
                                <span class="tag">🔒 {{ __('app.roles.platform_owner') }}</span>
                                <x-status-badge status="active" />
                            </div>
                        @elseif(! $isOwner && $u->isAdminOrOwner())
                            <div class="flex items-center gap-2">
                                <span class="tag">{{ __('app.roles.admin') }}</span>
                                <x-status-badge :status="$u->is_active ? 'active' : 'suspended'" />
                            </div>
                        @else
                            <div class="flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="inp" style="width:190px;padding:8px 34px 8px 12px;">
                                        @foreach($assignableRoles as $r)
                                            <option value="{{ $r }}" @selected($u->role === $r)>{{ __('app.roles.' . $r) }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-1.5 sm">
                                        <input type="checkbox" name="is_active" value="1" @checked($u->is_active)>
                                        <x-status-badge :status="$u->is_active ? 'active' : 'suspended'" />
                                    </label>
                                    <button type="submit" class="btn s">{{ __('app.update_role') }}</button>
                                </form>

                                @if((int) $u->id !== (int) auth()->id())
                                    <form method="POST" action="{{ route('admin.users.delete', $u) }}" onsubmit="return confirm('{{ $isRtl ? 'آیا از حذف کامل این کاربر و اطلاعات او مطمئن هستید؟' : 'Permanently delete this user account?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn bad s">{{ __('app.delete_label') }}</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($users->count() > 5)
                <div class="center pt-2">
                    <button type="button" id="userToggleBtn" onclick="toggleShowAll('user-row', this, 5)" class="btn ghost s">
                        {{ $isRtl ? 'نمایش همه کاربران (' . $users->count() . ')' : 'Show All Users (' . $users->count() . ')' }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 4: Global Bookings Oversight (Top 5 + Searchable) -->
    <div id="admin-pane-bookings" class="hidden space-y-5">
        <div class="card pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="big">{{ __('app.global_bookings_title') }}</h2>
                    <p class="mute sm">{{ __('app.global_bookings_hint') }}</p>
                </div>
                <input type="text" oninput="filterList('booking-row', this.value, 'bookingToggleBtn', 5)"
                       placeholder="{{ $isRtl ? 'جستجوی کد رزرو، مشتری یا سالن...' : 'Search booking code, client, salon...' }}"
                       class="inp" style="max-width:300px;padding:9px 14px;">
            </div>

            <div class="space-y-3">
                @forelse($allBookings as $bIdx => $booking)
                    <div class="row booking-row {{ $bIdx >= 5 ? 'hidden' : '' }}" data-search="{{ strtolower($booking->booking_code.' '.$booking->customer?->name.' '.$booking->bookable?->displayName()) }}" style="flex-wrap:wrap">
                        <div class="grow">
                            <div class="meta">
                                <span class="tag" dir="ltr">{{ $booking->booking_code }}</span>
                                <x-status-badge :status="$booking->status" />
                                <span class="mute sm">{{ $booking->bookable?->displayName() }}</span>
                            </div>
                            <div class="b sm" style="margin-top:6px">{{ $booking->customer?->name }} — {{ $booking->service?->displayName() }}</div>
                            <div class="mute sm">
                                <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span> • {{ number_format((float) $booking->total_price) }} {{ __('app.currency') }}
                            </div>
                        </div>
                        @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation', 'deposit_rejected', 'confirmed'], true))
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                @if($booking->status !== 'confirmed')
                                    <button type="submit" name="action" value="confirm" class="btn s">{{ __('app.confirm_deposit_btn') }}</button>
                                @endif
                                @if($booking->status === 'awaiting_confirmation')
                                    <button type="submit" name="action" value="reject_deposit" class="btn ghost s" style="color:var(--warn);border-color:rgba(226,182,99,.45)">{{ __('app.reject_deposit_btn') }}</button>
                                @endif
                                <button type="submit" name="action" value="complete" class="btn alt s">{{ __('app.mark_completed_btn') }}</button>
                                <button type="submit" name="action" value="cancel" class="btn ghost s">{{ __('app.reject_cancel_btn') }}</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="empty">{{ __('app.no_bookings_yet') }}</div>
                @endforelse
            </div>

            @if($allBookings->count() > 5)
                <div class="center pt-2">
                    <button type="button" id="bookingToggleBtn" onclick="toggleShowAll('booking-row', this, 5)" class="btn ghost s">
                        {{ $isRtl ? 'نمایش همه (' . $allBookings->count() . ')' : 'Show All (' . $allBookings->count() . ')' }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 5: Reports Moderation -->
    <div id="admin-pane-reports" class="hidden space-y-5">
        <div class="card pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="big">{{ __('app.admin_reports') }}</h2>
                <input type="text" oninput="filterList('report-row', this.value, 'reportToggleBtn', 25)"
                       placeholder="{{ $isRtl ? 'جستجو در گزارش‌ها...' : 'Search reports...' }}"
                       class="inp" style="max-width:280px;padding:9px 14px;">
            </div>
            <div class="space-y-3">
                @forelse($reports as $report)
                    <div class="card pad space-y-3 report-row" data-search="{{ strtolower($report->reason.' '.$report->details.' '.$report->reporter?->name.' '.$report->reportable?->displayName()) }}">
                        <div class="meta">
                            <x-status-badge :status="$report->status" />
                            <b>{{ $report->reason }}</b>
                            @if($report->reportable)
                                <span class="tag">{{ $report->reportable->displayName() }}</span>
                            @endif
                            <span class="mute sm">• {{ $report->reporter?->name }}</span>
                            @if($report->resolver)
                                <span class="mute sm">• {{ $isRtl ? 'بررسی توسط:' : 'Resolved by:' }} {{ $report->resolver->name }}</span>
                            @endif
                        </div>
                        <p class="mute sm">{{ $report->details }}</p>
                        <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="inp">
                                @foreach(\App\Models\Report::STATUSES as $st)
                                    <option value="{{ $st }}" @selected($report->status === $st)>{{ __('app.statuses.' . $st) }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="admin_resolution_note" value="{{ $report->admin_resolution_note }}" placeholder="{{ __('app.resolution_note') }}" class="sm:col-span-2 inp">
                            <button type="submit" class="btn s">{{ __('app.update_report') }}</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">{{ __('app.no_providers_found') }}</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 6: Client Reviews Moderation -->
    <div id="admin-pane-reviews" class="hidden space-y-5">
        <div class="card pad space-y-4">
            <h2 class="big">{{ __('app.admin_reviews_moderation') }}</h2>
            <div class="space-y-3">
                @forelse($reviews as $review)
                    <div class="row" style="flex-wrap:wrap">
                        <div class="grow">
                            <div class="meta">
                                <b>{{ $review->customer?->name }}</b>
                                <x-star-rating :rating="$review->rating" />
                                <span class="mute sm">{{ $review->reviewable?->displayName() }}</span>
                                @if(! $review->is_visible)
                                    <span class="tag bad">{{ $isRtl ? 'مخفی' : 'Hidden' }}</span>
                                @endif
                            </div>
                            <p class="mute sm" style="margin-top:4px">{{ $review->comment ?: '—' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn ghost s">
                                {{ $review->is_visible ? __('app.hide_review_btn') : __('app.show_review_btn') }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="empty">{{ __('app.no_reviews_yet') }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function switchAdminTab(tab) {
    ['overview', 'approvals', 'users', 'bookings', 'reports', 'reviews'].forEach(function (k) {
        var pane = document.getElementById('admin-pane-' + k);
        var btn = document.querySelector('[data-atab="' + k + '"]');
        if (pane) pane.classList.toggle('hidden', k !== tab);
        if (btn) btn.classList.toggle('on', k === tab);
    });
    try { sessionStorage.setItem('ziba_admin_tab', tab); } catch (e) {}
}
(function () {
    try {
        var saved = sessionStorage.getItem('ziba_admin_tab');
        if (saved && document.getElementById('admin-pane-' + saved)) switchAdminTab(saved);
    } catch (e) {}
})();

function filterList(rowClass, query, toggleBtnId, limit) {
    var q = (query || '').trim().toLowerCase();
    var rows = document.querySelectorAll('.' + rowClass);
    var btn = document.getElementById(toggleBtnId);
    if (q === '') {
        rows.forEach(function (row, idx) {
            row.classList.toggle('hidden', idx >= limit);
        });
        if (btn) { btn.classList.remove('hidden'); btn.dataset.expanded = '0'; }
        return;
    }
    if (btn) btn.classList.add('hidden');
    rows.forEach(function (row) {
        var hay = row.dataset.search || row.textContent.toLowerCase();
        row.classList.toggle('hidden', hay.indexOf(q) === -1);
    });
}

function toggleShowAll(rowClass, btn, limit) {
    var expanded = btn.dataset.expanded === '1';
    var rows = document.querySelectorAll('.' + rowClass);
    rows.forEach(function (row, idx) {
        row.classList.toggle('hidden', expanded ? (idx >= limit) : false);
    });
    btn.dataset.expanded = expanded ? '0' : '1';
    btn.textContent = expanded
        ? @json($isRtl ? 'نمایش همه' : 'Show All') + ' (' + rows.length + ')'
        : @json($isRtl ? 'نمایش ۵ مورد اول' : 'Show Top 5 Only');
}
</script>
@endsection
