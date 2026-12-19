<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MobileStylist;
use App\Models\Report;
use App\Models\Review;
use App\Models\Salon;
use App\Models\User;
use App\Services\PlatformNotifier;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

        $users = User::orderByRaw("CASE role WHEN 'platform_owner' THEN 0 WHEN 'admin' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $reports = Report::with(['reporter', 'reportable', 'resolver'])
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'investigating' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $reviews = Review::with(['customer', 'reviewable'])->latest()->get();

        $allBookings = Booking::with(['customer', 'bookable', 'service'])
            ->latest('id')
            ->take(25)
            ->get();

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

        return view('admin.dashboard', compact('salons', 'stylists', 'users', 'reports', 'reviews', 'allBookings', 'stats'));
    }

    public function createStaffAdmin(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isPlatformOwner(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $staffAdmin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'role' => User::ROLE_ADMIN,
            'preferred_locale' => app()->getLocale(),
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => $validated['password'],
        ]);

        PlatformNotifier::sendStaffAdminInvite($staffAdmin, $validated['password']);

        return back()->with('success', __('app.staff_admin_created_success', ['email' => $staffAdmin->email]));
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
        $actor = $request->user();

        // Platform Owner accounts are immutable and protected from everyone
        if ($user->isPlatformOwner()) {
            abort(403, __('app.owner_account_protected'));
        }

        // Regular Staff Admins cannot modify other Admins or promote anyone to Admin
        if (! $actor->isPlatformOwner() && $user->isAdminOrOwner()) {
            abort(403, __('app.unauthorized_action'));
        }

        $assignableRoles = $actor->isPlatformOwner()
            ? [User::ROLE_CUSTOMER, User::ROLE_SALON_OWNER, User::ROLE_MOBILE_STYLIST, User::ROLE_ADMIN]
            : [User::ROLE_CUSTOMER, User::ROLE_SALON_OWNER, User::ROLE_MOBILE_STYLIST];

        $validated = $request->validate([
            'role' => ['required', Rule::in($assignableRoles)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ((int) $user->id === (int) $actor->id) {
            $validated['role'] = $actor->role;
            $validated['is_active'] = true;
        } else {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $user->update($validated);

        return back()->with('success', __('app.user_updated_success'));
    }

    public function deleteUser(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        if ($user->isPlatformOwner() || (int) $user->id === (int) $actor->id) {
            abort(403, __('app.owner_account_protected'));
        }

        if (! $actor->isPlatformOwner() && $user->isAdminOrOwner()) {
            abort(403, __('app.unauthorized_action'));
        }

        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
        }

        $user->delete();

        return back()->with('success', app()->getLocale() === 'fa' ? 'کاربر با موفقیت حذف شد.' : 'User permanently removed.');
    }

    public function deleteSalon(Salon $salon): RedirectResponse
    {
        $salon->delete();

        return back()->with('success', app()->getLocale() === 'fa' ? 'سالن با موفقیت حذف شد.' : 'Salon permanently removed.');
    }

    public function deleteStylist(MobileStylist $stylist): RedirectResponse
    {
        $stylist->delete();

        return back()->with('success', app()->getLocale() === 'fa' ? 'آرایشگر سیار با موفقیت حذف شد.' : 'Mobile stylist permanently removed.');
    }

    public function updateBookingStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['confirm', 'complete', 'cancel', 'reject_deposit'])],
            'provider_note' => ['nullable', 'string', 'max:500'],
        ]);

        $updates = ['provider_note' => $validated['provider_note'] ?? $booking->provider_note];
        $flashKey = 'app.booking_updated_success';

        if ($validated['action'] === 'confirm') {
            $updates['status'] = Booking::STATUS_CONFIRMED;
            $eventKey = 'confirmed';
        } elseif ($validated['action'] === 'complete') {
            $updates['status'] = Booking::STATUS_COMPLETED;
            $eventKey = 'completed';
        } elseif ($validated['action'] === 'reject_deposit') {
            $updates['status'] = Booking::STATUS_DEPOSIT_REJECTED;
            $updates['deposit_submitted_at'] = null;
            $eventKey = 'deposit_rejected';
            $flashKey = 'app.deposit_rejected_success';
        } else {
            $updates['status'] = Booking::STATUS_CANCELLED;
            $updates['cancelled_by'] = 'admin';
            $updates['cancelled_at'] = now();
            $eventKey = 'cancelled';
        }

        $booking->update($updates);

        if ($booking->customer) {
            try {
                PlatformNotifier::sendBookingUpdate($booking->fresh(), $booking->customer, $eventKey);
            } catch (\Throwable $e) {
                Log::warning('Admin booking status email failed.', ['error' => $e->getMessage()]);
            }
        }

        if ($validated['action'] === 'cancel' && $booking->bookable) {
            WaitlistService::handleCancellationAndShift($booking->bookable, $booking->appointment_at);
        }

        return back()->with('success', __($flashKey));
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
