<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Supported locales.
     */
    private const SUPPORTED_LOCALES = ['en', 'hi'];

    /**
     * Switch the application locale and persist in session.
     */
    public function switch(Request $request, string $locale)
    {
        if (! in_array($locale, self::SUPPORTED_LOCALES)) {
            abort(404);
        }

        // Persist in session
        session(['locale' => $locale]);

        // Redirect back or to home
        return redirect()->back()->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
