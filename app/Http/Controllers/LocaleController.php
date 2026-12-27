<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        if (! in_array($locale, ['en', 'fa'], true)) {
            $locale = 'en';
        }

        session(['locale' => $locale]);

        if (auth()->check()) {
            auth()->user()->update(['preferred_locale' => $locale]);
        }

        return back()->withCookie(cookie('nobatino_locale', $locale, 60 * 24 * 365));
    }
}
