<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesProviderBookings;
use App\Http\Controllers\Concerns\ManagesProviderPhotos;
use App\Http\Controllers\Concerns\ManagesProviderServices;
use App\Http\Controllers\Concerns\ManagesProviderTimeBlocks;
use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Salon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MobileStylistController extends Controller
{
    use ManagesProviderBookings, ManagesProviderPhotos, ManagesProviderServices, ManagesProviderTimeBlocks;

    protected function ownedProvider(Request $request): Salon|MobileStylist|null
    {
        return $request->user()->mobileStylist;
    }

    public function dashboard(Request $request): View
    {
        $stylist = $request->user()->mobileStylist;
        $services = $stylist ? $stylist->services()->latest()->get() : collect();
        $photos = $stylist ? $stylist->photos()->get() : collect();
        $timeBlocks = $stylist ? $stylist->timeBlocks()->get() : collect();
        $bookings = $stylist ? $stylist->bookings()->with(['customer', 'service', 'messages'])->latest()->get() : collect();

        $stats = [
            'total' => $bookings->count(),
            'awaiting' => $bookings->where('status', Booking::STATUS_AWAITING_CONFIRMATION)->count(),
            'confirmed' => $bookings->where('status', Booking::STATUS_CONFIRMED)->count(),
            'completed' => $bookings->where('status', Booking::STATUS_COMPLETED)->count(),
            'today_count' => $stylist ? $stylist->bookingsCountOnDate(now()) : 0,
            'remaining_today' => $stylist ? $stylist->remainingBookingsOn(now()) : (int) config('subscriptions.stylist_daily_free_limit', 5),
        ];

        $subscriptionPlans = config('subscriptions.stylist_plans', []);

        return view('stylist.dashboard', compact('stylist', 'services', 'photos', 'timeBlocks', 'bookings', 'stats', 'subscriptionPlans'));
    }

    public function editProfile(Request $request): View
    {
        $stylist = $request->user()->mobileStylist;

        return view('stylist.edit-profile', compact('stylist'));
    }

    public function saveProfile(Request $request): RedirectResponse
    {
        if (! $request->filled('display_name') && ($request->filled('display_name_fa') || $request->filled('display_name_en'))) {
            $request->merge(['display_name' => trim((string) ($request->input('display_name_fa') ?: $request->input('display_name_en')))]);
        }
        if (! $request->filled('city') && ($request->filled('city_fa') || $request->filled('city_en'))) {
            $request->merge(['city' => trim((string) ($request->input('city_fa') ?: $request->input('city_en')))]);
        }
        if (! $request->filled('coverage_areas') && ($request->filled('coverage_areas_fa') || $request->filled('coverage_areas_en'))) {
            $request->merge(['coverage_areas' => trim((string) ($request->input('coverage_areas_fa') ?: $request->input('coverage_areas_en')))]);
        }
        if (! $request->has('bio') && ($request->has('bio_fa') || $request->has('bio_en'))) {
            $request->merge(['bio' => trim((string) ($request->input('bio_fa') ?: $request->input('bio_en'))) ?: null]);
        }

        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:150'],
            'specialty' => ['required', Rule::in(MobileStylist::SPECIALTIES)],
            'city' => ['required', 'string', 'max:100'],
            'coverage_areas' => ['required', 'string', 'max:500'],
            'max_radius_km' => ['required', 'integer', 'min:1', 'max:200'],
            'travel_fee' => ['required', 'numeric', 'min:0'],
            'phone' => ['required', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'deposit_card_info' => ['nullable', 'string', 'max:500'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'display_name_en' => $request->input('display_name_en') ?: $validated['display_name'],
            'display_name_fa' => $request->input('display_name_fa') ?: $validated['display_name'],
            'specialty' => $validated['specialty'],
            'city_en' => $request->input('city_en') ?: $validated['city'],
            'city_fa' => $request->input('city_fa') ?: $validated['city'],
            'coverage_areas_en' => $request->input('coverage_areas_en') ?: $validated['coverage_areas'],
            'coverage_areas_fa' => $request->input('coverage_areas_fa') ?: $validated['coverage_areas'],
            'max_radius_km' => $validated['max_radius_km'],
            'travel_fee' => $validated['travel_fee'],
            'phone' => $validated['phone'],
            'bio_en' => $request->has('bio_en') ? $request->input('bio_en') : ($validated['bio'] ?? null),
            'bio_fa' => $request->has('bio_fa') ? $request->input('bio_fa') : ($validated['bio'] ?? null),
            'deposit_card_info' => $validated['deposit_card_info'] ?? null,
            'is_available' => $request->boolean('is_available'),
        ];

        if (! $request->has('display_name_en')) {
            $payload['display_name_en'] = $validated['display_name'];
            $payload['display_name_fa'] = $validated['display_name'];
            $payload['city_en'] = $validated['city'];
            $payload['city_fa'] = $validated['city'];
            $payload['coverage_areas_en'] = $validated['coverage_areas'];
            $payload['coverage_areas_fa'] = $validated['coverage_areas'];
            $payload['bio_en'] = $validated['bio'] ?? null;
            $payload['bio_fa'] = $validated['bio'] ?? null;
        }

        $stylist = $request->user()->mobileStylist;
        if ($stylist) {
            $stylist->update($payload);
        } else {
            $payload['user_id'] = $request->user()->id;
            $payload['slug'] = (Str::slug($payload['display_name_en']) ?: 'stylist') . '-' . Str::lower(Str::random(4));
            $payload['status'] = 'pending';
            MobileStylist::create($payload);
        }

        return redirect()->route('stylist.dashboard')->with('success', __('app.stylist_saved_success'));
    }
}
