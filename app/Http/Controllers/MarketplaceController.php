<?php

namespace App\Http\Controllers;

use App\Models\MobileStylist;
use App\Models\Salon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $city = trim((string) $request->query('city', ''));
        $category = trim((string) $request->query('category', ''));
        $type = trim((string) $request->query('type', 'all'));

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
                ->withCount(['activeServices', 'visibleReviews'])
                ->latest()
                ->get();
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
                ->withCount(['activeServices', 'visibleReviews'])
                ->latest()
                ->get();
        }

        $cityColumn = app()->getLocale() === 'fa' ? 'city_fa' : 'city_en';
        $cities = Salon::where('status', 'approved')->pluck($cityColumn)
            ->merge(MobileStylist::where('status', 'approved')->pluck($cityColumn))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('marketplace.index', compact('salons', 'stylists', 'cities', 'q', 'city', 'category', 'type'));
    }

    public function showSalon(string $slug): View
    {
        $provider = Salon::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['activeServices', 'visibleReviews.customer'])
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
            ->with(['activeServices', 'visibleReviews.customer'])
            ->firstOrFail();

        return view('marketplace.show', [
            'provider' => $provider,
            'providerType' => 'mobile_stylist',
        ]);
    }
}
