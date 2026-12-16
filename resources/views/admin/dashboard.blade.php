@extends('layouts.app')

@section('title', auth()->user()->isPlatformOwner() ? __('app.owner_dashboard_title') : __('app.admin_dashboard_title'))

@section('content')
@php
    $isOwner = auth()->user()->isPlatformOwner();
    $assignableRoles = $isOwner
        ? [\App\Models\User::ROLE_CUSTOMER, \App\Models\User::ROLE_SALON_OWNER, \App\Models\User::ROLE_MOBILE_STYLIST, \App\Models\User::ROLE_ADMIN]
        : [\App\Models\User::ROLE_CUSTOMER, \App\Models\User::ROLE_SALON_OWNER, \App\Models\User::ROLE_MOBILE_STYLIST];
@endphp

<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 space-y-10">
    <div class="border-b v-border pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-light v-text">
                {{ $isOwner ? __('app.owner_dashboard_title') : __('app.admin_dashboard_title') }}
            </h1>
            <p class="mt-1 text-xs v-muted">
                {{ $isOwner ? __('app.owner_dashboard_subtitle') : __('app.admin_dashboard_subtitle') }}
            </p>
        </div>
        <span class="rounded-[3px] v-btn-primary px-3.5 py-1.5 text-xs font-normal self-start sm:self-auto">
            {{ __('app.roles.' . auth()->user()->role) }}
        </span>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.total_users_count') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['users'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.pending_salons_count') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['pending_salons'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.pending_stylists_count') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['pending_stylists'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.open_reports_count') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['open_reports'] }}</div></div>
    </div>

    <!-- System & Financial Reports Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="v-card p-5">
            <div class="text-xs v-muted">{{ __('app.total_bookings') }}</div>
            <div class="mt-2 text-2xl font-light v-text">{{ $stats['total_bookings'] }}</div>
        </div>
        <div class="v-card p-5">
            <div class="text-xs v-muted">{{ __('app.verified_deposits_total') }}</div>
            <div class="mt-2 text-2xl font-light v-text">{{ number_format($stats['verified_deposits']) }} <span class="text-xs v-muted">{{ __('app.currency') }}</span></div>
        </div>
        <div class="v-card p-5">
            <div class="text-xs v-muted">{{ __('app.gross_booking_volume') }}</div>
            <div class="mt-2 text-2xl font-light v-text">{{ number_format($stats['gross_revenue']) }} <span class="text-xs v-muted">{{ __('app.currency') }}</span></div>
        </div>
    </div>

    <!-- Exclusive to Platform Owner: Create New Staff Admin -->
    @if($isOwner)
        <div class="v-card p-6 sm:p-8 space-y-5">
            <div>
                <h2 class="text-2xl font-light v-text">{{ __('app.create_staff_admin_title') }}</h2>
                <p class="mt-1 text-xs v-muted">{{ __('app.create_staff_admin_hint') }}</p>
            </div>

            <form method="POST" action="{{ route('admin.staff.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.full_name') }}</label>
                    <input type="text" name="name" required class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.email') }}</label>
                    <input type="email" name="email" required dir="ltr" class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" required dir="ltr" class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="Tehran" required class="w-full vand-input px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] v-muted mb-1">{{ __('app.temp_password_label') }}</label>
                    <div class="flex gap-2">
                        <input type="text" name="password" minlength="8" required dir="ltr" placeholder="min 8 chars" class="w-full vand-input px-3 py-2 text-xs">
                        <button type="submit" class="shrink-0 v-btn-primary px-4 py-2 text-xs font-normal">
                            {{ __('app.create_admin_btn') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <!-- Salon & Mobile Stylist Approvals -->
    <div class="v-card p-6 sm:p-8 space-y-6">
        <h2 class="text-2xl font-light v-text">{{ __('app.admin_approvals') }}</h2>

        <div class="space-y-3">
            @foreach($salons as $salon)
                <div class="rounded-[3px] border v-border v-surface-alt p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-[3px] border v-border v-surface px-2.5 py-0.5 text-[11px] v-muted">{{ __('app.categories.' . $salon->category) }}</span>
                            <x-status-badge :status="$salon->status" />
                        </div>
                        <div class="mt-2 text-base font-light v-text">{{ $salon->name_en }} / {{ $salon->name_fa }}</div>
                        <div class="text-xs v-muted">{{ $salon->city_en }} • {{ $salon->owner->name }} ({{ $salon->owner->email }})</div>
                    </div>
                    <form method="POST" action="{{ route('admin.salons.status', $salon) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $salon->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="v-btn-primary px-3.5 py-1.5 text-xs font-normal">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="v-btn-outline px-3.5 py-1.5 text-xs">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach

            @foreach($stylists as $stylist)
                <div class="rounded-[3px] border v-border v-surface-alt p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-[3px] border v-border v-surface px-2.5 py-0.5 text-[11px] v-muted">{{ __('app.categories.' . $stylist->specialty) }}</span>
                            <x-status-badge :status="$stylist->status" />
                        </div>
                        <div class="mt-2 text-base font-light v-text">{{ $stylist->display_name_en }} / {{ $stylist->display_name_fa }}</div>
                        <div class="text-xs v-muted">{{ $stylist->city_en }} ({{ __('app.coverage_radius', ['km' => $stylist->max_radius_km]) }}) • {{ $stylist->user->name }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.stylists.status', $stylist) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $stylist->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="v-btn-primary px-3.5 py-1.5 text-xs font-normal">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="v-btn-outline px-3.5 py-1.5 text-xs">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Global Bookings Oversight (All Stores) -->
    <div class="v-card p-6 sm:p-8 space-y-4">
        <div>
            <h2 class="text-2xl font-light v-text">{{ __('app.global_bookings_title') }}</h2>
            <p class="mt-1 text-xs v-muted">{{ __('app.global_bookings_hint') }}</p>
        </div>

        <div class="space-y-3">
            @forelse($allBookings as $booking)
                <div class="rounded-[3px] border v-border v-surface-alt p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-[3px] border v-border v-surface px-2 py-0.5 text-xs font-mono v-text" dir="ltr">{{ $booking->booking_code }}</span>
                            <x-status-badge :status="$booking->status" />
                            <span class="text-xs v-muted">{{ $booking->bookable?->displayName() }}</span>
                        </div>
                        <div class="mt-1.5 text-sm v-text">
                            {{ $booking->customer?->name }} — {{ $booking->service?->displayName() }}
                        </div>
                        <div class="mt-1 text-xs v-muted flex flex-wrap gap-3">
                            <span dir="ltr">{{ $booking->appointment_at->format('Y-m-d H:i') }}</span>
                            <span>{{ number_format((float) $booking->total_price) }} {{ __('app.currency') }}</span>
                            @if($booking->deposit_reference)
                                <span>Ref: <strong class="font-mono v-text" dir="ltr">{{ $booking->deposit_reference }}</strong></span>
                            @endif
                            @if($booking->deposit_receipt_path)
                                <a href="{{ route('bookings.receipt', $booking) }}" target="_blank" class="underline v-text">{{ __('app.view_receipt') }}</a>
                            @endif
                        </div>
                    </div>

                    @if(! in_array($booking->status, ['completed', 'cancelled'], true))
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            @if(in_array($booking->status, ['pending_deposit', 'awaiting_confirmation'], true))
                                <button type="submit" name="action" value="confirm" class="v-btn-primary px-3 py-1.5 text-xs font-normal">
                                    {{ __('app.confirm_deposit_btn') }}
                                </button>
                            @endif
                            @if($booking->status === 'confirmed')
                                <button type="submit" name="action" value="complete" class="v-btn-primary px-3 py-1.5 text-xs font-normal">
                                    {{ __('app.mark_completed_btn') }}
                                </button>
                            @endif
                            <button type="submit" name="action" value="cancel" class="v-btn-outline px-3 py-1.5 text-xs">
                                {{ __('app.reject_cancel_btn') }}
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm v-muted">—</p>
            @endforelse
        </div>
    </div>

    <!-- Manage Reports -->
    <div class="v-card p-6 sm:p-8 space-y-4">
        <h2 class="text-2xl font-light v-text">{{ __('app.admin_reports') }}</h2>
        @forelse($reports as $report)
            <div class="rounded-[3px] border v-border v-surface-alt p-4 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$report->status" />
                            <span class="text-sm font-normal v-text">{{ $report->reason }}</span>
                        </div>
                        <p class="mt-1.5 text-xs v-text-secondary">{{ $report->details }}</p>
                        <div class="mt-1.5 text-[11px] v-muted">
                            {{ __('app.reporter_label') }}: {{ $report->reporter->name }} •
                            {{ __('app.reported_item') }}: {{ method_exists($report->reportable, 'displayName') ? $report->reportable->displayName() : class_basename($report->reportable_type) . ' #' . $report->reportable_id }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="vand-input px-3 py-1.5 text-xs">
                            @foreach(\App\Models\Report::STATUSES as $st)
                                <option value="{{ $st }}" @selected($report->status === $st)>{{ __('app.statuses.' . $st) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="admin_resolution_note" value="{{ $report->admin_resolution_note }}" placeholder="{{ __('app.resolution_note') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        <button type="submit" class="v-btn-primary px-3.5 py-1.5 text-xs font-normal">
                            {{ __('app.update_report') }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm v-muted">—</p>
        @endforelse
    </div>

    <!-- Reviews Moderation -->
    <div class="v-card p-6 sm:p-8 space-y-4">
        <h2 class="text-2xl font-light v-text">{{ __('app.admin_reviews_moderation') }}</h2>
        @forelse($reviews as $review)
            <div class="rounded-[3px] border v-border v-surface-alt p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2.5 text-xs">
                        <span class="font-medium v-text">{{ $review->customer->name }}</span>
                        <span>•</span>
                        <span class="v-muted">{{ method_exists($review->reviewable, 'displayName') ? $review->reviewable->displayName() : 'Provider' }}</span>
                        <x-star-rating :rating="$review->rating" />
                    </div>
                    @if($review->comment)
                        <p class="mt-1.5 text-xs v-text-secondary {{ $review->is_visible ? '' : 'line-through opacity-60' }}">{{ $review->comment }}</p>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="{{ $review->is_visible ? 'v-btn-outline' : 'v-btn-primary' }} px-3.5 py-1.5 text-xs">
                        {{ $review->is_visible ? __('app.hide_review_btn') : __('app.show_review_btn') }}
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm v-muted">—</p>
        @endforelse
    </div>

    <!-- Manage Users (Hierarchical Protection) -->
    <div class="v-card p-6 sm:p-8">
        <h2 class="text-2xl font-light v-text mb-4">{{ __('app.admin_users') }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="border-b v-border text-xs v-muted">
                    <tr>
                        <th class="py-3 text-start font-normal">{{ __('app.full_name') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.email') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.city') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.account_type') }} & {{ __('app.active_label') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        @php
                            $rowProtected = $user->isPlatformOwner() || (! $isOwner && $user->isAdminOrOwner());
                        @endphp
                        <tr class="border-b v-border last:border-b-0">
                            <td class="py-3.5 v-text">{{ $user->name }}</td>
                            <td class="py-3.5 v-muted" dir="ltr">{{ $user->email }}</td>
                            <td class="py-3.5 v-muted">{{ $user->city }}</td>
                            <td class="py-3.5">
                                @if($rowProtected)
                                    <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                        <span class="rounded-[3px] v-btn-primary px-2.5 py-1 text-[11px]">
                                            🔒 {{ __('app.roles.' . $user->role) }}
                                        </span>
                                        <x-status-badge :status="$user->is_active ? 'active' : 'suspended'" />
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="vand-input px-2.5 py-1 text-xs">
                                            @foreach($assignableRoles as $role)
                                                <option value="{{ $role }}" @selected($user->role === $role)>{{ __('app.roles.' . $role) }}</option>
                                            @endforeach
                                        </select>
                                        <label class="inline-flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="is_active" value="1" @checked($user->is_active)>
                                            <x-status-badge :status="$user->is_active ? 'active' : 'suspended'" />
                                        </label>
                                        <button type="submit" class="v-btn-primary px-3.5 py-1 text-xs font-normal">
                                            {{ __('app.update_role') }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
