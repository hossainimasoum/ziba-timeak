<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRouteName())
            ->with('success', __('app.registration_success'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('app.logged_out'));
    }
}
