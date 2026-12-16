<?php

namespace App\Http\Controllers;

use App\Services\PlatformNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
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

        if (filled($validated['password'] ?? null)) {
            $updates['password'] = $validated['password'];
        }

        $user->update($updates);
        session(['locale' => $validated['preferred_locale']]);

        return back()->with('success', __('app.profile_updated_success'));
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
