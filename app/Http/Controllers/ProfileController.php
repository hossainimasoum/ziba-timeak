<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Services\PlatformNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $refundedCredit = 0;

        if ($user->role === User::ROLE_CUSTOMER) {
            $refundedCredit = (float) Booking::query()
                ->where('customer_id', $user->id)
                ->where('status', Booking::STATUS_CANCELLED)
                ->whereNotNull('deposit_submitted_at')
                ->sum('deposit_amount');
        }

        $recentNotifications = $user->appNotifications()->latest()->take(12)->get();

        return view('profile.edit', [
            'user' => $user,
            'refundedCredit' => $refundedCredit,
            'recentNotifications' => $recentNotifications,
        ]);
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
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $updates = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'preferred_locale' => $validated['preferred_locale'],
        ];

        if (filled($validated['email'] ?? null) && strtolower(trim($validated['email'])) !== strtolower($user->email)) {
            $updates['email'] = trim($validated['email']);
            $updates['email_verified_at'] = null;
        }

        if (filled($validated['password'] ?? null)) {
            $updates['password'] = $validated['password'];
        }

        $user->update($updates);
        session(['locale' => $validated['preferred_locale']]);

        return back()->with('success', __('app.profile_updated_success'));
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
