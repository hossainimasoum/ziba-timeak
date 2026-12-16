<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Report;
use App\Models\Review;
use App\Models\Salon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $salons = Salon::with('owner')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $stylists = MobileStylist::with('user')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $users = User::latest()->get();

        $reports = Report::with(['reporter', 'reportable', 'resolver'])
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'investigating' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $reviews = Review::with(['customer', 'reviewable'])->latest()->get();

        $verifiedBookingsQuery = Booking::whereIn('status', [
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_COMPLETED,
        ]);

        $stats = [
            'users' => $users->count(),
            'pending_salons' => $salons->where('status', 'pending')->count(),
            'pending_stylists' => $stylists->where('status', 'pending')->count(),
            'open_reports' => $reports->whereIn('status', [Report::STATUS_OPEN, Report::STATUS_INVESTIGATING])->count(),
            'total_bookings' => Booking::count(),
            'verified_deposits' => (float) (clone $verifiedBookingsQuery)->sum('deposit_amount'),
            'gross_revenue' => (float) (clone $verifiedBookingsQuery)->sum('total_price'),
        ];

        return view('admin.dashboard', compact('salons', 'stylists', 'users', 'reports', 'reviews', 'stats'));
    }

    public function updateSalonStatus(Request $request, Salon $salon): RedirectResponse
    {
        return $this->updateProviderApproval($salon, $request);
    }

    public function updateStylistStatus(Request $request, MobileStylist $stylist): RedirectResponse
    {
        return $this->updateProviderApproval($stylist, $request);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ((int) $user->id === (int) $request->user()->id) {
            $validated['role'] = User::ROLE_ADMIN;
            $validated['is_active'] = true;
        } else {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $user->update($validated);

        return back()->with('success', __('app.user_updated_success'));
    }

    public function updateReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Report::STATUSES)],
            'admin_resolution_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $isTerminal = in_array($validated['status'], [Report::STATUS_RESOLVED, Report::STATUS_DISMISSED], true);

        $report->update([
            'status' => $validated['status'],
            'admin_resolution_note' => $validated['admin_resolution_note'] ?? $report->admin_resolution_note,
            'resolved_by' => $isTerminal ? $request->user()->id : null,
            'resolved_at' => $isTerminal ? now() : null,
        ]);

        return back()->with('success', __('app.report_updated_success'));
    }

    public function toggleReviewVisibility(Review $review): RedirectResponse
    {
        $review->update(['is_visible' => ! $review->is_visible]);

        return back()->with('success', __('app.review_visibility_updated'));
    }

    private function updateProviderApproval(Salon|MobileStylist $provider, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $provider->update($validated);

        return back()->with('success', __('app.provider_status_updated'));
    }
}
