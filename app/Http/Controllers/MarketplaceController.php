<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\ProviderPhoto;
use App\Models\Salon;
use App\Models\Service;
use App\Services\SlotAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $city = trim((string) $request->query('city', ''));
        $category = trim((string) $request->query('category', ''));
        $type = trim((string) $request->query('type', 'all'));
        $minRating = (float) $request->query('min_rating', 0);
        $maxPrice = $request->filled('max_price') ? (float) $request->query('max_price') : null;
        $sort = trim((string) $request->query('sort', 'latest'));

        $salons = collect();
        $stylists = collect();

        if ($type === 'all' || $type === 'salon') {
            $salons = Salon::query()
                ->where('status', 'approved')
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name_en', 'like', "%{$q}%")
                            ->orWhere('name_fa', 'like', "%{$q}%")
                            ->orWhere('city_en', 'like', "%{$q}%")
                            ->orWhere('city_fa', 'like', "%{$q}%")
                            ->orWhere('address_en', 'like', "%{$q}%")
                            ->orWhere('address_fa', 'like', "%{$q}%");
                    });
                })
                ->when($city !== '', function ($query) use ($city) {
                    $query->where(function ($sub) use ($city) {
                        $sub->where('city_en', $city)->orWhere('city_fa', $city);
                    });
                })
                ->when($category !== '', fn ($query) => $query->where('category', $category))
                ->with(['activeServices', 'visibleReviews'])
                ->withCount(['activeServices', 'visibleReviews'])
                ->latest()
                ->get();

            $salons = $this->applyRatingPriceAndSort($salons, $minRating, $maxPrice, $sort);
        }

        if ($type === 'all' || $type === 'mobile_stylist') {
            $stylists = MobileStylist::query()
                ->where('status', 'approved')
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('display_name_en', 'like', "%{$q}%")
                            ->orWhere('display_name_fa', 'like', "%{$q}%")
                            ->orWhere('city_en', 'like', "%{$q}%")
                            ->orWhere('city_fa', 'like', "%{$q}%")
                            ->orWhere('coverage_areas_en', 'like', "%{$q}%")
                            ->orWhere('coverage_areas_fa', 'like', "%{$q}%");
                    });
                })
                ->when($city !== '', function ($query) use ($city) {
                    $query->where(function ($sub) use ($city) {
                        $sub->where('city_en', $city)->orWhere('city_fa', $city);
                    });
                })
                ->when($category !== '', fn ($query) => $query->where('specialty', $category))
                ->with(['activeServices', 'visibleReviews'])
                ->withCount(['activeServices', 'visibleReviews'])
                ->latest()
                ->get();

            $stylists = $this->applyRatingPriceAndSort($stylists, $minRating, $maxPrice, $sort);
        }

        $cityColumn = app()->getLocale() === 'fa' ? 'city_fa' : 'city_en';
        $cities = Salon::where('status', 'approved')->pluck($cityColumn)
            ->merge(MobileStylist::where('status', 'approved')->pluck($cityColumn))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $featuredServices = Service::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereHasMorph('serviceable', [Salon::class, MobileStylist::class], function ($q) {
                    $q->where('status', 'approved');
                });
            })
            ->with('serviceable')
            ->orderBy('price')
            ->take(8)
            ->get();

        return view('marketplace.index', compact(
            'salons',
            'stylists',
            'cities',
            'featuredServices',
            'q',
            'city',
            'category',
            'type',
            'minRating',
            'maxPrice',
            'sort',
        ));
    }

    public function mobileHub(Request $request): View
    {
        $stylists = MobileStylist::query()
            ->where('status', 'approved')
            ->with(['activeServices', 'visibleReviews'])
            ->withCount(['activeServices', 'visibleReviews'])
            ->latest()
            ->get();

        $myMobileRequests = collect();
        if ($request->user() && $request->user()->role === 'customer') {
            $myMobileRequests = Booking::query()
                ->where('customer_id', $request->user()->id)
                ->where('bookable_type', MobileStylist::class)
                ->with(['bookable', 'service'])
                ->latest()
                ->get();
        }

        return view('marketplace.mobile-hub', compact('stylists', 'myMobileRequests'));
    }

    public function showSalon(string $slug): View
    {
        $provider = Salon::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['activeServices', 'visibleReviews.customer', 'photos'])
            ->firstOrFail();

        return view('marketplace.show', [
            'provider' => $provider,
            'providerType' => 'salon',
        ]);
    }

    public function showStylist(string $slug): View
    {
        $provider = MobileStylist::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['activeServices', 'visibleReviews.customer', 'photos'])
            ->firstOrFail();

        return view('marketplace.show', [
            'provider' => $provider,
            'providerType' => 'mobile_stylist',
        ]);
    }

    public function availableSlots(Request $request, string $type, int $id): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'service_id' => ['nullable', 'integer'],
        ]);

        $providerClass = $type === 'salon' ? Salon::class : MobileStylist::class;
        $provider = $providerClass::where('id', $id)->where('status', 'approved')->firstOrFail();

        $duration = 45;
        if (! empty($validated['service_id'])) {
            $service = Service::where('id', $validated['service_id'])
                ->where('serviceable_type', $providerClass)
                ->where('serviceable_id', $provider->id)
                ->first();
            if ($service) {
                $duration = (int) $service->duration_minutes;
            }
        }

        return response()->json([
            'slots' => SlotAvailabilityService::getSlotsForDate($provider, $validated['date'], $duration),
        ]);
    }

    public function servePhoto(ProviderPhoto $photo): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($photo->path), 404);

        return Storage::disk('local')->response($photo->path);
    }

    private function applyRatingPriceAndSort($providers, float $minRating, ?float $maxPrice, string $sort)
    {
        $filtered = $providers->filter(function ($p) use ($minRating, $maxPrice) {
            if ($minRating > 0 && $p->averageRating() < $minRating) {
                return false;
            }
            if ($maxPrice !== null) {
                $minServicePrice = $p->activeServices->min('price');
                if ($minServicePrice === null || (float) $minServicePrice > $maxPrice) {
                    return false;
                }
            }

            return true;
        });

        return match ($sort) {
            'rating_desc' => $filtered->sortByDesc(fn ($p) => $p->averageRating())->values(),
            'price_asc' => $filtered->sortBy(fn ($p) => $p->activeServices->min('price') ?? PHP_FLOAT_MAX)->values(),
            default => $filtered->values(),
        };
    }
}
