@extends('layouts.app')

@section('title', __('app.admin_dashboard_title'))

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 space-y-10">
    <div class="border-b border-black/10 pb-5">
        <h1 class="text-[28px] sm:text-[32px] font-light text-[#0D0D0D]">{{ __('app.admin_dashboard_title') }}</h1>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-[3px] border border-black/15 bg-[#FAFAFA] p-5"><div class="text-xs text-[#666666]">{{ __('app.total_users_count') }}</div><div class="mt-2 text-3xl font-light text-[#0D0D0D]">{{ $stats['users'] }}</div></div>
        <div class="rounded-[3px] border border-black/15 bg-[#FAFAFA] p-5"><div class="text-xs text-[#666666]">{{ __('app.pending_salons_count') }}</div><div class="mt-2 text-3xl font-light text-[#0D0D0D]">{{ $stats['pending_salons'] }}</div></div>
        <div class="rounded-[3px] border border-black/15 bg-[#FAFAFA] p-5"><div class="text-xs text-[#666666]">{{ __('app.pending_stylists_count') }}</div><div class="mt-2 text-3xl font-light text-[#0D0D0D]">{{ $stats['pending_stylists'] }}</div></div>
        <div class="rounded-[3px] border border-black/15 bg-[#FAFAFA] p-5"><div class="text-xs text-[#666666]">{{ __('app.open_reports_count') }}</div><div class="mt-2 text-3xl font-light text-[#0D0D0D]">{{ $stats['open_reports'] }}</div></div>
    </div>

    <!-- Salon & Mobile Stylist Approvals -->
    <div class="rounded-[3px] border border-black/15 bg-white p-6 sm:p-8 space-y-6">
        <h2 class="text-2xl font-light text-[#0D0D0D]">{{ __('app.admin_approvals') }}</h2>

        <div class="space-y-3">
            @foreach($salons as $salon)
                <div class="rounded-[3px] border border-black/10 bg-[#FAFAFA] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-[3px] border border-black/15 bg-white px-2.5 py-0.5 text-[11px] text-[#555555]">{{ __('app.categories.' . $salon->category) }}</span>
                            <x-status-badge :status="$salon->status" />
                        </div>
                        <div class="mt-2 text-base font-light text-[#0D0D0D]">{{ $salon->name_en }} / {{ $salon->name_fa }}</div>
                        <div class="text-xs text-[#666666]">{{ $salon->city_en }} • {{ $salon->owner->name }} ({{ $salon->owner->email }})</div>
                    </div>
                    <form method="POST" action="{{ route('admin.salons.status', $salon) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $salon->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="rounded-[3px] border border-black/25 bg-transparent px-3.5 py-1.5 text-xs text-[#555555] hover:border-black hover:text-[#0D0D0D] transition">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach

            @foreach($stylists as $stylist)
                <div class="rounded-[3px] border border-black/10 bg-[#FAFAFA] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-[3px] border border-black/15 bg-white px-2.5 py-0.5 text-[11px] text-[#555555]">{{ __('app.categories.' . $stylist->specialty) }}</span>
                            <x-status-badge :status="$stylist->status" />
                        </div>
                        <div class="mt-2 text-base font-light text-[#0D0D0D]">{{ $stylist->display_name_en }} / {{ $stylist->display_name_fa }}</div>
                        <div class="text-xs text-[#666666]">{{ $stylist->city_en }} ({{ __('app.coverage_radius', ['km' => $stylist->max_radius_km]) }}) • {{ $stylist->user->name }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.stylists.status', $stylist) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $stylist->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="vand-input px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="rounded-[3px] border border-black/25 bg-transparent px-3.5 py-1.5 text-xs text-[#555555] hover:border-black hover:text-[#0D0D0D] transition">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Manage Reports -->
    <div class="rounded-[3px] border border-black/15 bg-white p-6 sm:p-8 space-y-4">
        <h2 class="text-2xl font-light text-[#0D0D0D]">{{ __('app.admin_reports') }}</h2>
        @forelse($reports as $report)
            <div class="rounded-[3px] border border-black/10 bg-[#FAFAFA] p-4 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$report->status" />
                            <span class="text-sm font-normal text-[#0D0D0D]">{{ $report->reason }}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#444444]">{{ $report->details }}</p>
                        <div class="mt-1.5 text-[11px] text-[#666666]">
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
                        <button type="submit" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1.5 text-xs font-normal text-white hover:bg-[#444444] transition">
                            {{ __('app.update_report') }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-[#666666]">—</p>
        @endforelse
    </div>

    <!-- Manage Users -->
    <div class="rounded-[3px] border border-black/15 bg-white p-6 sm:p-8">
        <h2 class="text-2xl font-light text-[#0D0D0D] mb-4">{{ __('app.admin_users') }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="border-b border-black/15 text-xs text-[#666666]">
                    <tr>
                        <th class="py-3 text-start font-normal">{{ __('app.full_name') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.email') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.city') }}</th>
                        <th class="py-3 text-start font-normal">{{ __('app.account_type') }} & {{ __('app.active_label') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @foreach($users as $user)
                        <tr>
                            <td class="py-3.5 text-[#0D0D0D]">{{ $user->name }}</td>
                            <td class="py-3.5 text-[#666666]" dir="ltr">{{ $user->email }}</td>
                            <td class="py-3.5 text-[#666666]">{{ $user->city }}</td>
                            <td class="py-3.5">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-wrap items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="vand-input px-2.5 py-1 text-xs">
                                        @foreach(\App\Models\User::ROLES as $role)
                                            <option value="{{ $role }}" @selected($user->role === $role)>{{ __('app.roles.' . $role) }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-2 text-xs">
                                        <input type="checkbox" name="is_active" value="1" @checked($user->is_active)>
                                        <x-status-badge :status="$user->is_active ? 'active' : 'suspended'" />
                                    </label>
                                    <button type="submit" class="rounded-[3px] bg-[#0D0D0D] px-3.5 py-1 text-xs font-normal text-white hover:bg-[#444444] transition">
                                        {{ __('app.update_role') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
