<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            $preservedLocale = session('locale') ?: $request->cookie('nobatino_locale', 'en');
            if (! in_array($preservedLocale, ['en', 'fa'], true)) {
                $preservedLocale = 'en';
            }
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->put('locale', $preservedLocale);

            return redirect()->route('login')->withErrors([
                'email' => __('app.account_suspended', [], $preservedLocale),
            ])->withCookie(cookie('nobatino_locale', $preservedLocale, 60 * 24 * 365));
        }

        if ($roles !== [] && ! $user->hasRole(...$roles)) {
            abort(403, __('app.unauthorized_action'));
        }

        return $next($request);
    }
}
