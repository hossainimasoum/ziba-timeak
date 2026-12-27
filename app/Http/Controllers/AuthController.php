<?php

namespace App\Http\Controllers;

use App\Models\MobileStylist;
use App\Models\Salon;
use App\Models\User;
use App\Services\PlatformNotifier;
use App\Support\RegistrationRules;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $existingUser = User::where('email', $credentials['email'])->first();
            if ($existingUser) {
                PlatformNotifier::sendFailedLoginAlert(
                    $existingUser,
                    (string) $request->ip(),
                    Str::limit((string) $request->userAgent(), 140)
                );
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('app.invalid_credentials')]);
        }

        $request->session()->regenerate();

        $user = $request->user();
        if (! $user->is_active) {
            $preservedLocale = session('locale') ?: $request->cookie('nobatino_locale', 'en');
            if (! in_array($preservedLocale, ['en', 'fa'], true)) {
                $preservedLocale = 'en';
            }
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->put('locale', $preservedLocale);

            return back()
                ->withErrors(['email' => __('app.account_suspended', [], $preservedLocale)])
                ->withCookie(cookie('nobatino_locale', $preservedLocale, 60 * 24 * 365));
        }

        // Preserve user's active language choice so logging in never snaps back to English
        $chosenLocale = session('locale') ?: $request->cookie('nobatino_locale');
        if (in_array($chosenLocale, ['en', 'fa'], true)) {
            session(['locale' => $chosenLocale]);
            if ($user->preferred_locale !== $chosenLocale) {
                $user->update(['preferred_locale' => $chosenLocale]);
            }
        } else {
            $fallbackLocale = in_array($user->preferred_locale, ['en', 'fa'], true) ? $user->preferred_locale : 'en';
            session(['locale' => $fallbackLocale]);
            $chosenLocale = $fallbackLocale;
        }

        if (! $user->hasVerifiedEmail()) {
            $cooldownPassed = ! $user->otp_sent_at || $user->otp_sent_at->diffInSeconds(now()) >= 120;
            $notLocked = ! ($user->otp_locked_until && $user->otp_locked_until->isFuture());
            if ($notLocked && (blank($user->otp_code) || $cooldownPassed)) {
                $user->forceFill([
                    'otp_code' => (string) random_int(100000, 999999),
                    'otp_sent_at' => now(),
                ])->save();
                try {
                    PlatformNotifier::sendWelcomeAndVerification($user);
                } catch (\Throwable $e) {
                    Log::warning('Login OTP email failed.', ['error' => $e->getMessage()]);
                }
            }

            return redirect()->route('verification.notice')
                ->withCookie(cookie('nobatino_locale', $chosenLocale, 60 * 24 * 365));
        }

        $intended = (string) $request->session()->get('url.intended', '');
        if ($intended !== '' && (str_contains($intended, '/notifications/poll') || str_contains($intended, '/call/signals'))) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route($user->dashboardRouteName()))
            ->withCookie(cookie('nobatino_locale', $chosenLocale, 60 * 24 * 365));
    }

    public function demoLogin(Request $request, string $role): RedirectResponse
    {
        abort_unless((bool) config('app.demo_login_enabled', false), 403);

        if (! in_array($role, User::ROLES, true)) {
            abort(404);
        }

        $user = User::where('role', $role)->where('is_active', true)->first();
        if (! $user) {
            return back()->withErrors(['email' => __('app.demo_user_missing')]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRouteName())
            ->with('success', __('app.welcome_back', ['name' => $user->name]));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }
        if ($request->filled('phone')) {
            $request->merge(['phone' => RegistrationRules::normalizePhone((string) $request->input('phone'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:150',
                'unique:users,email',
                RegistrationRules::emailValidationClosure(),
            ],
            'phone' => [
                'required',
                'string',
                'max:30',
                RegistrationRules::phoneValidationClosure(),
            ],
            'city' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in([
                User::ROLE_CUSTOMER,
                User::ROLE_SALON_OWNER,
                User::ROLE_MOBILE_STYLIST,
            ])],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                RegistrationRules::strongPasswordClosure(),
            ],
        ]);

        $configuredOwnerEmail = strtolower(trim((string) config('app.platform_owner_email')));
        $assignedRole = ($configuredOwnerEmail !== '' && strtolower(trim($validated['email'])) === $configuredOwnerEmail)
            ? User::ROLE_PLATFORM_OWNER
            : $validated['role'];

        $user = DB::transaction(function () use ($validated, $assignedRole) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'city' => $validated['city'],
                'role' => $assignedRole,
                'preferred_locale' => app()->getLocale(),
                'is_active' => true,
                'password' => $validated['password'],
                'otp_code' => (string) random_int(100000, 999999),
                'otp_sent_at' => now(),
                'otp_attempts' => 0,
            ]);

            if ($user->role === User::ROLE_SALON_OWNER) {
                Salon::create([
                    'owner_id' => $user->id,
                    'slug' => (Str::slug($user->name) ?: 'salon') . '-' . Str::lower(Str::random(4)),
                    'name_en' => $user->name,
                    'name_fa' => $user->name,
                    'category' => 'unisex',
                    'city_en' => $user->city,
                    'city_fa' => $user->city,
                    'address_en' => $user->city,
                    'address_fa' => $user->city,
                    'phone' => $user->phone,
                    'opening_hours' => '09:00 - 21:00',
                    'status' => 'pending',
                    'trial_ends_at' => now()->addDays((int) config('subscriptions.trial_days', 30)),
                ]);
            } elseif ($user->role === User::ROLE_MOBILE_STYLIST) {
                MobileStylist::create([
                    'user_id' => $user->id,
                    'slug' => (Str::slug($user->name) ?: 'stylist') . '-' . Str::lower(Str::random(4)),
                    'display_name_en' => $user->name,
                    'display_name_fa' => $user->name,
                    'specialty' => 'unisex',
                    'city_en' => $user->city,
                    'city_fa' => $user->city,
                    'coverage_areas_en' => $user->city,
                    'coverage_areas_fa' => $user->city,
                    'max_radius_km' => 15,
                    'travel_fee' => 0,
                    'phone' => $user->phone,
                    'is_available' => true,
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        if (in_array($user->role, [User::ROLE_SALON_OWNER, User::ROLE_MOBILE_STYLIST], true)) {
            try {
                $this->notifyAdminsOfPendingProvider($user->name);
            } catch (\Throwable $e) {
                Log::warning('Admin pending-provider notification failed after registration.', ['error' => $e->getMessage()]);
            }
        }

        $mailSent = false;
        try {
            $mailSent = PlatformNotifier::sendWelcomeAndVerification($user);
        } catch (\Throwable $e) {
            Log::warning('Welcome verification dispatch failed after registration.', ['error' => $e->getMessage()]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')
            ->with('success', __($mailSent ? 'app.registration_email_sent' : 'app.registration_smtp_missing'));
    }

    public function showVerifyOtp(Request $request): View|RedirectResponse
    {
        $user = $request->user()->fresh();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName())
                ->with('success', __('app.otp_verified_popup'));
        }

        $isLocked = $user->otp_locked_until !== null && $user->otp_locked_until->isFuture();
        $cooldownSeconds = 0;
        if ($user->otp_sent_at) {
            $cooldownSeconds = max(0, 120 - (int) $user->otp_sent_at->diffInSeconds(now()));
        }

        return view('auth.verify-otp', [
            'user' => $user,
            'isLocked' => $isLocked,
            'cooldownSeconds' => $cooldownSeconds,
            'attemptsUsed' => (int) $user->otp_attempts,
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $user = $request->user()->fresh();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName())
                ->with('success', __('app.otp_verified_popup'));
        }

        if ($user->otp_locked_until !== null && $user->otp_locked_until->isFuture()) {
            return back()
                ->with('error', __('app.otp_try_later_popup'))
                ->withErrors(['otp' => __('app.otp_try_later_popup')]);
        }

        $rawOtp = RegistrationRules::convertDigitsToAscii(trim((string) $request->input('otp', '')));
        $request->merge(['otp' => $rawOtp]);

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        if ($user->otp_code && hash_equals((string) $user->otp_code, $validated['otp'])) {
            $user->forceFill([
                'email_verified_at' => now(),
                'otp_code' => null,
                'otp_attempts' => 0,
                'otp_locked_until' => null,
            ])->save();

            return redirect()->route($user->dashboardRouteName())
                ->with('success', __('app.otp_verified_popup'));
        }

        $attempts = (int) $user->otp_attempts + 1;
        if ($attempts >= 5) {
            $user->forceFill([
                'otp_attempts' => $attempts,
                'otp_locked_until' => now()->addMinutes(15),
            ])->save();

            return back()
                ->with('error', __('app.otp_try_later_popup'))
                ->withErrors(['otp' => __('app.otp_try_later_popup')]);
        }

        // Reset the 2-minute resend cooldown after every wrong OTP attempt
        $user->forceFill([
            'otp_attempts' => $attempts,
            'otp_sent_at' => now(),
        ])->save();

        return back()->withErrors([
            'otp' => __('app.otp_wrong_attempt', ['attempt' => $attempts]),
        ]);
    }

    public function checkEmailVerified(Request $request): RedirectResponse
    {
        $user = $request->user()->fresh();

        if ($user->hasVerifiedEmail()) {
            $user->forceFill([
                'otp_code' => null,
                'otp_attempts' => 0,
                'otp_locked_until' => null,
            ])->save();

            return redirect()->route($user->dashboardRouteName())
                ->with('success', __('app.otp_verified_popup'));
        }

        return back()->withErrors([
            'email_check' => __('app.otp_not_verified_yet'),
        ]);
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $user = $request->user()->fresh();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName())
                ->with('success', __('app.otp_verified_popup'));
        }

        if ($user->otp_locked_until !== null && $user->otp_locked_until->isFuture()) {
            return back()
                ->with('error', __('app.otp_try_later_popup'))
                ->withErrors(['otp' => __('app.otp_try_later_popup')]);
        }

        if ($user->otp_sent_at) {
            $elapsed = (int) $user->otp_sent_at->diffInSeconds(now());
            if ($elapsed < 120) {
                return back()->withErrors([
                    'otp' => __('app.otp_cooldown_error', ['seconds' => 120 - $elapsed]),
                ]);
            }
        }

        $user->forceFill([
            'otp_code' => (string) random_int(100000, 999999),
            'otp_sent_at' => now(),
            'otp_attempts' => 0,
        ])->save();

        $sent = false;
        try {
            $sent = PlatformNotifier::sendWelcomeAndVerification($user);
        } catch (\Throwable $e) {
            Log::warning('Resend OTP email failed.', ['error' => $e->getMessage()]);
        }

        if (! $sent) {
            return back()
                ->with('error', __('app.otp_send_failed'))
                ->withErrors(['otp' => __('app.otp_send_failed')]);
        }

        return back()->with('success', __('app.otp_resent_success'));
    }

    public function verifyEmail(Request $request, int $id, string $hash): View
    {
        $user = User::find($id);
        if (! $user || ! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return view('auth.email-verified', [
                'approved' => false,
                'email' => null,
                'dashboardUrl' => route('home'),
            ]);
        }

        $expires = (int) $request->query('expires', 0);
        $token = (string) $request->query('token', '');

        $validHostIndependentToken = $expires >= now()->getTimestamp()
            && $token !== ''
            && hash_equals(PlatformNotifier::generateVerificationToken($user, $expires), $token);

        $validLaravelSignature = $request->hasValidSignature();

        if (! $validHostIndependentToken && ! $validLaravelSignature) {
            return view('auth.email-verified', [
                'approved' => false,
                'email' => $user->email,
                'dashboardUrl' => route('home'),
            ]);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->forceFill([
                'email_verified_at' => now(),
                'otp_code' => null,
                'otp_attempts' => 0,
                'otp_locked_until' => null,
            ])->save();
        }

        if (! Auth::check()) {
            Auth::login($user);
        }

        return view('auth.email-verified', [
            'approved' => true,
            'email' => $user->email,
            'dashboardUrl' => route($user->dashboardRouteName()),
        ]);
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __('app.password_reset_link_sent'))
            : back()->withInput($request->only('email'))->withErrors(['email' => __('app.password_reset_link_failed')]);
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));

                PlatformNotifier::notifyUser(
                    $user,
                    'password_changed',
                    'Your password was changed',
                    'رمز عبور حساب شما تغییر کرد',
                    null,
                    null,
                    route('profile.edit')
                );
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $preservedLocale = session('locale') ?: $request->cookie('nobatino_locale', app()->getLocale());
            if (! in_array($preservedLocale, ['en', 'fa'], true)) {
                $preservedLocale = 'en';
            }
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            $request->session()->put('locale', $preservedLocale);

            return redirect()->route('login')
                ->with('success', __('app.password_reset_success', [], $preservedLocale))
                ->withCookie(cookie('nobatino_locale', $preservedLocale, 60 * 24 * 365));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __('app.password_reset_failed')]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $preservedLocale = session('locale') ?: $request->cookie('nobatino_locale') ?: Auth::user()?->preferred_locale ?: app()->getLocale();
        if (! in_array($preservedLocale, ['en', 'fa'], true)) {
            $preservedLocale = 'en';
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $preservedLocale);

        return redirect()->route('home')
            ->with('success', __('app.logged_out', [], $preservedLocale))
            ->withCookie(cookie('nobatino_locale', $preservedLocale, 60 * 24 * 365));
    }

    private function notifyAdminsOfPendingProvider(string $providerName): void
    {
        foreach (User::whereIn('role', [User::ROLE_PLATFORM_OWNER, User::ROLE_ADMIN])->get() as $admin) {
            PlatformNotifier::notifyUser(
                $admin,
                'provider_pending',
                'New listing awaiting approval: ' . $providerName,
                'مجموعه/آرایشگر جدید در انتظار تأیید: ' . $providerName,
                null,
                null,
                route('admin.dashboard')
            );
        }
    }
}
