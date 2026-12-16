<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PlatformNotifier;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => __('app.account_suspended')]);
        }

        session(['locale' => $user->preferred_locale ?: session('locale', 'en')]);

        return redirect()->intended(route($user->dashboardRouteName()));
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in([
                User::ROLE_CUSTOMER,
                User::ROLE_SALON_OWNER,
                User::ROLE_MOBILE_STYLIST,
            ])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'role' => $validated['role'],
            'preferred_locale' => app()->getLocale(),
            'is_active' => true,
            'password' => $validated['password'],
        ]);

        $mailSent = PlatformNotifier::sendWelcomeAndVerification($user);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRouteName())
            ->with('success', __($mailSent ? 'app.registration_email_sent' : 'app.registration_smtp_missing'));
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
            $user->markEmailAsVerified();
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
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('login')->with('success', __('app.password_reset_success'));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __('app.password_reset_failed')]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('app.logged_out'));
    }
}
