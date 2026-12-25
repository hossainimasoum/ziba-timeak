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

        // Support clean single-field form (any language) AND legacy _en/_fa payloads seamlessly
        if (! $request->filled('name') && ($request->filled('name_fa') || $request->filled('name_en'))) {
            $request->merge(['name' => trim((string) ($request->input('name_fa') ?: $request->input('name_en')))]);
        }
        if (! $request->filled('city') && ($request->filled('city_fa') || $request->filled('city_en'))) {
            $request->merge(['city' => trim((string) ($request->input('city_fa') ?: $request->input('city_en')))]);
        }
        if (! $request->filled('address') && ($request->filled('address_fa') || $request->filled('address_en'))) {
            $request->merge(['address' => trim((string) ($request->input('address_fa') ?: $request->input('address_en')))]);
        }
        if (! $request->has('description') && ($request->has('description_fa') || $request->has('description_en'))) {
            $request->merge(['description' => trim((string) ($request->input('description_fa') ?: $request->input('description_en'))) ?: null]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(Salon::CATEGORIES)],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'opening_hours' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'deposit_card_info' => ['nullable', 'string', 'max:500'],
        ]);

        $payload = [
            'name_en' => $request->input('name_en') ?: $validated['name'],
            'name_fa' => $request->input('name_fa') ?: $validated['name'],
            'category' => $validated['category'],
            'city_en' => $request->input('city_en') ?: $validated['city'],
            'city_fa' => $request->input('city_fa') ?: $validated['city'],
            'address_en' => $request->input('address_en') ?: $validated['address'],
            'address_fa' => $request->input('address_fa') ?: $validated['address'],
            'phone' => $validated['phone'],
            'opening_hours' => $validated['opening_hours'],
            'description_en' => $request->has('description_en') ? $request->input('description_en') : ($validated['description'] ?? null),
            'description_fa' => $request->has('description_fa') ? $request->input('description_fa') : ($validated['description'] ?? null),
            'deposit_card_info' => $validated['deposit_card_info'] ?? null,
        ];

        // If user edited via single-field form, sync both columns identically
        if (! $request->has('name_en')) {
            $payload['name_en'] = $validated['name'];
            $payload['name_fa'] = $validated['name'];
            $payload['city_en'] = $validated['city'];
            $payload['city_fa'] = $validated['city'];
            $payload['address_en'] = $validated['address'];
            $payload['address_fa'] = $validated['address'];
            $payload['description_en'] = $validated['description'] ?? null;
            $payload['description_fa'] = $validated['description'] ?? null;
        }

        $salon = $request->user()->salon;
        if ($salon) {
            $salon->update($payload);
        } else {
            $payload['owner_id'] = $request->user()->id;
            $payload['slug'] = (Str::slug($payload['name_en']) ?: 'salon') . '-' . Str::lower(Str::random(4));
            $payload['status'] = 'pending';
            $payload['trial_ends_at'] = now()->addDays((int) config('subscriptions.trial_days', 30));
            Salon::create($payload);
        }

        return redirect()->route('salon.dashboard')->with('success', __('app.salon_saved_success'));
    }
}
