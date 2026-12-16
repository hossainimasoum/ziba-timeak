@extends('layouts.app')

@section('title', __('app.salon_dashboard_title'))

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-12 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b v-border pb-5">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-light v-text">{{ __('app.salon_dashboard_title') }}</h1>
            @if($salon)
                <div class="mt-2 flex items-center gap-3 text-xs">
                    <x-status-badge :status="$salon->status" />
                    @if($salon->admin_note)
                        <span class="v-muted">{{ $salon->admin_note }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($salon && $salon->status === 'approved')
            <a href="{{ route('salons.show', $salon->slug) }}" class="v-btn-outline px-4 py-2 text-xs">
                {{ __('app.view_public_listing_btn') }}
            </a>
        @endif
    </div>

    @if($salon && $salon->status === 'pending')
        <div class="rounded-[3px] border v-border-strong v-surface-band p-4 text-xs v-text">
            ⏳ {{ __('app.pending_approval_banner') }}
        </div>
    @elseif($salon && $salon->status === 'approved')
        <div class="rounded-[3px] border v-border v-surface-alt p-4 text-xs v-text-secondary flex items-center justify-between gap-3">
            <span>✓ {{ __('app.approved_live_banner') }}</span>
            <a href="{{ route('salons.show', $salon->slug) }}" class="v-text underline">{{ __('app.view_public_listing_btn') }}</a>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.total_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['total'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.pending_confirmations') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['awaiting'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.confirmed_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['confirmed'] }}</div></div>
        <div class="rounded-[3px] border v-border v-surface-alt p-5"><div class="text-xs v-muted">{{ __('app.completed_bookings') }}</div><div class="mt-2 text-3xl font-light v-text">{{ $stats['completed'] }}</div></div>
    </div>

    <div class="v-card p-6 sm:p-8">
        <h2 class="text-2xl font-light v-text mb-2">{{ __('app.salon_info_tab') }}</h2>
        @if(! $salon)
            <p class="text-sm v-muted mb-4">{{ __('app.create_salon_prompt') }}</p>
        @endif

        <form method="POST" action="{{ route('salon.profile.save') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.name_en') }}</label>
                <input type="text" name="name_en" value="{{ old('name_en', $salon?->name_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.name_fa') }}</label>
                <input type="text" name="name_fa" value="{{ old('name_fa', $salon?->name_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.category_label') }}</label>
                <select name="category" required class="w-full vand-input px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Salon::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $salon?->category) === $cat)>{{ __('app.categories.' . $cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $salon?->phone ?? auth()->user()->phone) }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.city_en') }}</label>
                <input type="text" name="city_en" value="{{ old('city_en', $salon?->city_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.city_fa') }}</label>
                <input type="text" name="city_fa" value="{{ old('city_fa', $salon?->city_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.address_en') }}</label>
                <input type="text" name="address_en" value="{{ old('address_en', $salon?->address_en) }}" required class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.address_fa') }}</label>
                <input type="text" name="address_fa" value="{{ old('address_fa', $salon?->address_fa) }}" required dir="rtl" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.opening_hours') }}</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $salon?->opening_hours ?? '09:00 - 21:00') }}" required dir="ltr" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.deposit_card_info_label') }}</label>
                <input type="text" name="deposit_card_info" value="{{ old('deposit_card_info', $salon?->deposit_card_info) }}" class="w-full vand-input px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.description_en') }}</label>
                <textarea name="description_en" rows="2" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('description_en', $salon?->description_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs v-muted mb-1.5">{{ __('app.description_fa') }}</label>
                <textarea name="description_fa" rows="2" dir="rtl" class="w-full vand-input px-3.5 py-2 text-sm">{{ old('description_fa', $salon?->description_fa) }}</textarea>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="v-btn-primary px-6 py-2.5 text-sm font-normal">
                    {{ __('app.save_profile') }}
                </button>
            </div>
        </form>
    </div>

    @if($salon)
        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.salon_services_tab') }}</h2>
            @include('partials.service-manager', [
                'services' => $services,
                'storeRoute' => route('salon.services.store'),
                'updateRouteName' => 'salon.services.update',
                'deleteRouteName' => 'salon.services.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.portfolio_gallery_title') }}</h2>
            @include('partials.photo-gallery-manager', [
                'photos' => $photos,
                'storeRoute' => route('salon.photos.store'),
                'deleteRouteName' => 'salon.photos.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.time_blocks_title') }}</h2>
            @include('partials.time-blocks-manager', [
                'timeBlocks' => $timeBlocks,
                'storeRoute' => route('salon.time_blocks.store'),
                'deleteRouteName' => 'salon.time_blocks.delete',
            ])
        </div>

        <div>
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.salon_appointments_tab') }}</h2>
            @include('partials.booking-manager', [
                'bookings' => $bookings,
                'statusRouteName' => 'salon.bookings.status',
            ])
        </div>

        <div class="v-card p-6 sm:p-8">
            <h2 class="text-2xl font-light v-text mb-4">{{ __('app.salon_customers_tab') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-start">
                    <thead class="border-b v-border text-xs v-muted">
                        <tr>
                            <th class="py-3 text-start font-normal">{{ __('app.customer_name') }}</th>
                            <th class="py-3 text-start font-normal">{{ __('app.phone') }}</th>
                            <th class="py-3 text-start font-normal">{{ __('app.email') }}</th>
                            <th class="py-3 text-start font-normal">{{ __('app.bookings_history') }}</th>
                            <th class="py-3 text-start font-normal">{{ __('app.last_visit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $entry)
                            <tr class="border-b v-border last:border-b-0">
                                <td class="py-3.5 v-text">{{ $entry['customer']->name }}</td>
                                <td class="py-3.5 v-muted" dir="ltr">{{ $entry['customer']->phone }}</td>
                                <td class="py-3.5 v-muted" dir="ltr">{{ $entry['customer']->email }}</td>
                                <td class="py-3.5 v-text">{{ $entry['count'] }}</td>
                                <td class="py-3.5 v-muted" dir="ltr">{{ \Illuminate\Support\Carbon::parse($entry['latest_at'])->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center v-muted">{{ __('app.no_bookings_yet') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
