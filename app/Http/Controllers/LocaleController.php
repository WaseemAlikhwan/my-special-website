<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $supported = config('portfolio.supported_locales', ['ar', 'en']);

        abort_unless(in_array($locale, $supported, true), 404);

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
