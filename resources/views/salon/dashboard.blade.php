@extends('layouts.app')

@section('title', __('app.salon_dashboard_title'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-espresso">{{ __('app.salon_dashboard_title') }}</h1>
            @if($salon)
                <div class="mt-1 flex items-center gap-2 text-xs">
                    <x-status-badge :status="$salon->status" />
                    @if($salon->admin_note)
                        <span class="text-stone-600">{{ $salon->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.total_bookings') }}</div><div class="mt-1 text-2xl font-bold text-espresso">{{ $stats['total'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.pending_confirmations') }}</div><div class="mt-1 text-2xl font-bold text-sky-700">{{ $stats['awaiting'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.confirmed_bookings') }}</div><div class="mt-1 text-2xl font-bold text-emerald-700">{{ $stats['confirmed'] }}</div></div>
        <div class="rounded-2xl border border-stone-200 bg-white p-4"><div class="text-xs text-stone-500">{{ __('app.completed_bookings') }}</div><div class="mt-1 text-2xl font-bold text-amber-800">{{ $stats['completed'] }}</div></div>
    </div>

    <!-- Salon Profile -->
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-espresso mb-2">{{ __('app.salon_info_tab') }}</h2>
        @if(! $salon)
            <p class="text-sm text-amber-800 mb-4">{{ __('app.create_salon_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('salon.profile.save') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.name_en') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $salon?->name_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.name_fa') }}</label>
                <input type="text" name="name_fa" value="{{ old('name_fa', $salon?->name_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.category_label') }}</label>
                <select name="category" required class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2 text-sm">
                    @foreach(\App\Models\Salon::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $salon?->category) === $cat)>{{ __('app.categories.' . $cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $salon?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $salon?->city_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $salon?->city_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.address_en') }}</label>
                <input type="text" name="address_en" value="{{ old('address_en', $salon?->address_en) }}" required class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.address_fa') }}</label>
                <input type="text" name="address_fa" value="{{ old('address_fa', $salon?->address_fa) }}" required dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.opening_hours') }}</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $salon?->opening_hours ?? '09:00 - 21:00') }}" required dir="ltr" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $salon?->deposit_card_info) }}" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.description_en') }}</label>
                <textarea name="description_en" rows="2" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">{{ old('description_en', $salon?->description_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">{{ __('app.description_fa') }}</label>
                <textarea name="description_fa" rows="2" dir="rtl" class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm">{{ old('description_fa', $salon?->description_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="rounded-xl bg-espresso px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-900 transition">
                    {{ __('app.save_profile') }}
                </button>
            </div>
        </form>
    </div>

    @if($salon)
        <!-- Services -->
        <div>
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.salon_services_tab') }}</h2>
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('salon.services.store'),
                'updateRouteName' => 'salon.services.update',
                'deleteRouteName' => 'salon.services.delete',
            ])
        </div>

        <!-- Appointments -->
        <div>
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.salon_appointments_tab') }}</h2>
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'salon.bookings.status',
            ])
        </div>

        <!-- Customers Directory -->
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-espresso mb-4">{{ __('app.salon_customers_tab') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-start">
                    <thead class="border-b border-stone-200 text-xs text-stone-500">
                        <tr>
                            <th class="py-2 text-start">{{ __('app.customer_name') }}</th>
                            <th class="py-2 text-start">{{ __('app.phone') }}</th>
                            <th class="py-2 text-start">{{ __('app.email') }}</th>
                            <th class="py-2 text-start">{{ __('app.bookings_history') }}</th>
                            <th class="py-2 text-start">{{ __('app.last_visit') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($customers as $entry)
                            <tr>
                                <td class="py-3 font-semibold text-espresso">{{ $entry['customer']->name }}</td>
                                <td class="py-3 text-stone-600" dir="ltr">{{ $entry['customer']->phone }}</td>
                                <td class="py-3 text-stone-600" dir="ltr">{{ $entry['customer']->email }}</td>
                                <td class="py-3 font-bold text-amber-800">{{ $entry['count'] }}</td>
                                <td class="py-3 text-stone-600" dir="ltr">{{ \Illuminate\Support\Carbon::parse($entry['latest_at'])->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-stone-500">{{ __('app.no_bookings_yet') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
