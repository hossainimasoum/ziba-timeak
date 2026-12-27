<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale');

        if (! in_array($locale, ['en', 'fa'], true)) {
            $cookieLocale = $request->cookie('nobatino_locale');
            if (in_array($cookieLocale, ['en', 'fa'], true)) {
                $locale = $cookieLocale;
                session(['locale' => $locale]);
            }
        }

        if (! in_array($locale, ['en', 'fa'], true) && auth()->check()) {
            $locale = auth()->user()->preferred_locale;
            if (in_array($locale, ['en', 'fa'], true)) {
                session(['locale' => $locale]);
            }
        }

        if (! in_array($locale, ['en', 'fa'], true)) {
            $locale = config('app.locale', 'en');
        }

        if (! in_array($locale, ['en', 'fa'], true)) {
            $locale = 'en';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
