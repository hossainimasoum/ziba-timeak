@extends('layouts.app')

@section('title', __('app.admin_dashboard_title'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-espresso">{{ __('app.admin_dashboard_title') }}</h1>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.total_users_count') }}</div><div class="mt-1 text-2xl font-bold text-espresso">{{ $stats['users'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.pending_salons_count') }}</div><div class="mt-1 text-2xl font-bold text-amber-800">{{ $stats['pending_salons'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.pending_stylists_count') }}</div><div class="mt-1 text-2xl font-bold text-sky-700">{{ $stats['pending_stylists'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.open_reports_count') }}</div><div class="mt-1 text-2xl font-bold text-rose-700">{{ $stats['open_reports'] }}</div></div>
    </div>

    <!-- Salon & Mobile Stylist Approvals -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-6">
        <h2 class="text-xl font-bold text-espresso">{{ __('app.admin_approvals') }}</h2>

        <div class="space-y-3">
            @foreach($salons as $salon)
                <div class="rounded-2xl border border-stone-200 bg-ivory p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-sand px-2.5 py-0.5 text-[11px] font-semibold text-amber-900">{{ __('app.categories.' . $salon->category) }}</span>
                            <x-status-badge :status="$salon->status" />
                        </div>
                        <div class="mt-1 font-bold text-espresso">{{ $salon->name_en }} / {{ $salon->name_fa }}</div>
                        <div class="text-xs text-stone-600">{{ $salon->city_en }} • {{ $salon->owner->name }} ({{ $salon->owner->email }})</div>
                    </div>
                    <form method="POST" action="{{ route('admin.salons.status', $salon) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $salon->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="rounded-xl bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="rounded-xl border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach

            @foreach($stylists as $stylist)
                <div class="rounded-2xl border border-stone-200 bg-ivory p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-sand px-2.5 py-0.5 text-[11px] font-semibold text-amber-900">{{ __('app.categories.' . $stylist->specialty) }}</span>
                            <x-status-badge :status="$stylist->status" />
                        </div>
                        <div class="mt-1 font-bold text-espresso">{{ $stylist->display_name_en }} / {{ $stylist->display_name_fa }}</div>
                        <div class="text-xs text-stone-600">{{ $stylist->city_en }} ({{ __('app.coverage_radius', ['km' => $stylist->max_radius_km]) }}) • {{ $stylist->user->name }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.stylists.status', $stylist) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="admin_note" value="{{ $stylist->admin_note }}" placeholder="{{ __('app.admin_note_placeholder') }}"
                               class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs">
                        <button type="submit" name="status" value="approved" class="rounded-xl bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800">{{ __('app.approve_btn') }}</button>
                        <button type="submit" name="status" value="rejected" class="rounded-xl border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">{{ __('app.reject_btn') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Manage Reports -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-4">
        <h2 class="text-xl font-bold text-espresso">{{ __('app.admin_reports') }}</h2>
        @forelse($reports as $report)
            <div class="rounded-2xl border border-stone-200 bg-ivory p-4 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$report->status" />
                            <span class="text-sm font-bold text-espresso">{{ $report->reason }}</span>
                        </div>
                        <p class="mt-1 text-xs text-stone-700">{{ $report->details }}</p>
                        <div class="mt-1 text-[11px] text-stone-500">
                            {{ __('app.reporter_label') }}: {{ $report->reporter->name }} •
                            {{ __('app.reported_item') }}: {{ method_exists($report->reportable, 'displayName') ? $report->reportable->displayName() : class_basename($report->reportable_type) . ' #' . $report->reportable_id }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs">
                            @foreach(\App\Models\Report::STATUSES as $st)
                                <option value="{{ $st }}" @selected($report->status === $st)>{{ __('app.statuses.' . $st) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="admin_resolution_note" value="{{ $report->admin_resolution_note }}" placeholder="{{ __('app.resolution_note') }}"
                               class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs">
                        <button type="submit" class="rounded-xl bg-espresso px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-900">
                            {{ __('app.update_report') }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-stone-500">—</p>
        @endforelse
    </div>

    <!-- Manage Users -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.admin_users') }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="border-b border-stone-200 text-xs text-stone-500">
                    <tr>
                        <th class="py-2 text-start">{{ __('app.full_name') }}</th>
                        <th class="py-2 text-start">{{ __('app.email') }}</th>
                        <th class="py-2 text-start">{{ __('app.city') }}</th>
                        <th class="py-2 text-start">{{ __('app.account_type') }} & {{ __('app.active_label') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($users as $user)
                        <tr>
                            <td class="py-3 font-semibold text-espresso">{{ $user->name }}</td>
                            <td class="py-3 text-stone-600" dir="ltr">{{ $user->email }}</td>
                            <td class="py-3 text-stone-600">{{ $user->city }}</td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-wrap items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="rounded-xl border border-stone-300 bg-white px-2.5 py-1 text-xs">
                                        @foreach(\App\Models\User::ROLES as $role)
                                            <option value="{{ $role }}" @selected($user->role === $role)>{{ __('app.roles.' . $role) }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-1.5 text-xs">
                                        <input type="checkbox" name="is_active" value="1" @checked($user->is_active)>
                                        <x-status-badge :status="$user->is_active ? 'active' : 'suspended'" />
                                    </label>
                                    <button type="submit" class="rounded-lg bg-espresso px-3 py-1 text-xs font-semibold text-white hover:bg-amber-900">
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
