<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Models\User;
use App\Services\PlatformNotifier;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $refundedCredit = 0;
        $offeredWaitlist = collect();

        if ($user->role === User::ROLE_CUSTOMER) {
            WaitlistService::expireOffersIfAny();

            $refundedCredit = (float) Booking::query()
                ->where('customer_id', $user->id)
                ->where('status', Booking::STATUS_CANCELLED)
                ->whereNotNull('deposit_submitted_at')
                ->sum('deposit_amount');

            $offeredWaitlist = $user->waitlistEntries()
                ->where('status', BookingWaitlist::STATUS_OFFERED)
                ->where('offer_expires_at', '>', now())
                ->with(['bookable', 'service'])
                ->get();
        }

        $recentNotifications = $user->appNotifications()->latest()->take(12)->get();
        $inAppVerificationCode = $user->hasVerifiedEmail() ? null : PlatformNotifier::generateVerificationCode($user);

        return view('profile.edit', [
            'user' => $user,
            'refundedCredit' => $refundedCredit,
            'recentNotifications' => $recentNotifications,
            'offeredWaitlist' => $offeredWaitlist,
            'inAppVerificationCode' => $inAppVerificationCode,
        ]);
    }

    public function editForm(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit-form', [
            'user' => $user,
            'inAppVerificationCode' => $user->hasVerifiedEmail() ? null : PlatformNotifier::generateVerificationCode($user),
        ]);
    }

    public function destroyAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isPlatformOwner()) {
            return back()->with('error', app()->getLocale() === 'fa'
                ? 'حساب مالک اصلی پلتفرم قابل حذف نیست.'
                : 'The main Platform Owner account cannot be deleted.');
        }

        $preservedLocale = session('locale') ?: $request->cookie('nobatino_locale') ?: $user->preferred_locale ?: app()->getLocale();
        if (! in_array($preservedLocale, ['en', 'fa'], true)) {
            $preservedLocale = 'en';
        }

        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $preservedLocale);

        return redirect()->route('home')->with('success', $preservedLocale === 'fa'
            ? 'حساب کاربری شما با موفقیت حذف شد.'
            : 'Your account has been permanently deleted.')
            ->withCookie(cookie('nobatino_locale', $preservedLocale, 60 * 24 * 365));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'preferred_locale' => ['required', Rule::in(['en', 'fa'])],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:15360'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $updates = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'preferred_locale' => $validated['preferred_locale'],
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('local')->delete($user->avatar_path);
            }
            $updates['avatar_path'] = $request->file('avatar')->store('avatars', 'local');
        }

        if (filled($validated['email'] ?? null) && strtolower(trim($validated['email'])) !== strtolower($user->email)) {
            $updates['email'] = trim($validated['email']);
            $updates['email_verified_at'] = null;
        }

        if (filled($validated['password'] ?? null)) {
            $updates['password'] = $validated['password'];
        }

        $user->update($updates);
        session(['locale' => $validated['preferred_locale']]);

        return redirect()->route('profile.edit')
            ->with('success', __('app.profile_updated_success', [], $validated['preferred_locale']))
            ->withCookie(cookie('nobatino_locale', $validated['preferred_locale'], 60 * 24 * 365));
    }

    public function deleteAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('success', app()->getLocale() === 'fa' ? 'تصویر پروفایل حذف شد.' : 'Profile photo removed.');
    }

    public function serveAvatar(User $user): StreamedResponse
    {
        abort_unless($user->avatar_path && Storage::disk('local')->exists($user->avatar_path), 404);

        return Storage::disk('local')->response($user->avatar_path);
    }

    public function switchDemoRole(Request $request, string $role): RedirectResponse
    {
        abort_unless((bool) config('app.demo_login_enabled', false), 403);

        if (! in_array($role, User::ROLES, true)) {
            abort(404);
        }

        $targetUser = User::where('role', $role)->where('is_active', true)->first();
        if (! $targetUser) {
            return back()->with('error', __('app.demo_user_missing'));
        }

        Auth::login($targetUser);
        $request->session()->regenerate();

        return redirect()->route($targetUser->dashboardRouteName())
            ->with('success', __('app.welcome_back', ['name' => $targetUser->name]));
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $sent = PlatformNotifier::sendWelcomeAndVerification($user);
            if (! $sent) {
                return back()->with('error', __('app.registration_smtp_missing'));
            }
        }

        return back()->with('success', __('app.verification_sent'));
    }

    public function verifyCode(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $expected = PlatformNotifier::generateVerificationCode($user);

        if (! hash_equals($expected, $validated['code'])) {
            return back()->withErrors(['code' => __('app.invalid_verification_code')]);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return view('auth.email-verified', [
            'approved' => true,
            'email' => $user->email,
            'dashboardUrl' => route($user->dashboardRouteName()),
        ]);
    }
}
