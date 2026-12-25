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
        $validated = $request->validate([
            'display_name_en' => ['required', 'string', 'max:150'],
            'display_name_fa' => ['required', 'string', 'max:150'],
            'specialty' => ['required', Rule::in(MobileStylist::SPECIALTIES)],
            'city_en' => ['required', 'string', 'max:100'],
            'city_fa' => ['required', 'string', 'max:100'],
            'coverage_areas_en' => ['required', 'string', 'max:500'],
            'coverage_areas_fa' => ['required', 'string', 'max:500'],
            'max_radius_km' => ['required', 'integer', 'min:1', 'max:200'],
            'travel_fee' => ['required', 'numeric', 'min:0'],
            'phone' => ['required', 'string', 'max:30'],
            'bio_en' => ['nullable', 'string', 'max:1000'],
            'bio_fa' => ['nullable', 'string', 'max:1000'],
            'deposit_card_info' => ['nullable', 'string', 'max:500'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        $stylist = $request->user()->mobileStylist;
        if ($stylist) {
            $stylist->update($validated);
        } else {
            $validated['user_id'] = $request->user()->id;
            $validated['slug'] = Str::slug($validated['display_name_en']) . '-' . Str::lower(Str::random(4));
            $validated['status'] = 'pending';
            MobileStylist::create($validated);
        }

        return redirect()->route('stylist.dashboard')->with('success', __('app.stylist_saved_success'));
    }
}
