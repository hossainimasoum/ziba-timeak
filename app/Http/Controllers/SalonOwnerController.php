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

class SalonOwnerController extends Controller
{
    use ManagesProviderBookings, ManagesProviderPhotos, ManagesProviderServices, ManagesProviderTimeBlocks;

    protected function ownedProvider(Request $request): Salon|MobileStylist|null
    {
        return $request->user()->salon;
    }

    public function dashboard(Request $request): View
    {
        $salon = $request->user()->salon;
        $services = $salon ? $salon->services()->latest()->get() : collect();
        $photos = $salon ? $salon->photos()->get() : collect();
        $timeBlocks = $salon ? $salon->timeBlocks()->get() : collect();
        $bookings = $salon ? $salon->bookings()->with(['customer', 'service', 'messages'])->latest()->get() : collect();

        $customers = $bookings->groupBy('customer_id')->map(function ($group) {
            $first = $group->first();

            return [
                'customer' => $first->customer,
                'count' => $group->count(),
                'latest_at' => $group->max('appointment_at'),
            ];
        })->values();

        $stats = [
            'total' => $bookings->count(),
            'awaiting' => $bookings->where('status', Booking::STATUS_AWAITING_CONFIRMATION)->count(),
            'confirmed' => $bookings->where('status', Booking::STATUS_CONFIRMED)->count(),
            'completed' => $bookings->where('status', Booking::STATUS_COMPLETED)->count(),
            'today_count' => $salon ? $salon->bookingsCountOnDate(now()) : 0,
            'remaining_today' => $salon ? $salon->remainingBookingsOn(now()) : (int) config('subscriptions.daily_free_limit', 20),
        ];

        $subscriptionPlans = config('subscriptions.plans', []);

        return view('salon.dashboard', compact('salon', 'services', 'photos', 'timeBlocks', 'bookings', 'customers', 'stats', 'subscriptionPlans'));
    }

    public function editProfile(Request $request): View
    {
        $salon = $request->user()->salon;

        return view('salon.edit-profile', compact('salon'));
    }

    public function saveProfile(Request $request): RedirectResponse
    {
        if ($request->filled('category')) {
            $request->merge(['category' => Salon::normalizeCategory($request->input('category'))]);
        }

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:150'],
            'name_fa' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(Salon::CATEGORIES)],
            'city_en' => ['required', 'string', 'max:100'],
            'city_fa' => ['required', 'string', 'max:100'],
            'address_en' => ['required', 'string', 'max:255'],
            'address_fa' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'opening_hours' => ['required', 'string', 'max:100'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'description_fa' => ['nullable', 'string', 'max:1000'],
            'deposit_card_info' => ['nullable', 'string', 'max:500'],
        ]);

        $salon = $request->user()->salon;
        if ($salon) {
            $salon->update($validated);
        } else {
            $validated['owner_id'] = $request->user()->id;
            $validated['slug'] = Str::slug($validated['name_en']) . '-' . Str::lower(Str::random(4));
            $validated['status'] = 'pending';
            $validated['trial_ends_at'] = now()->addDays((int) config('subscriptions.trial_days', 30));
            Salon::create($validated);
        }

        return redirect()->route('salon.dashboard')->with('success', __('app.salon_saved_success'));
    }
}
