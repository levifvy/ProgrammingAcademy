<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys(config('app.available_locales', ['es' => []]));

        if (! in_array($locale, $supported, true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        $redirect = url()->previous()
            ? redirect()->back()
            : redirect()->route('home');

        return $redirect->withCookie(
            cookie('tensor_locale', $locale, 60 * 24 * 365)
        );
    }
}
