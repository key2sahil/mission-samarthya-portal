<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class SetLocale
{
    /**
     * Supported locales for this application.
     */
    private const SUPPORTED_LOCALES = ['en', 'hi'];

    public function handle(Request $request, Closure $next): mixed
    {
        // Determine locale from session, fallback to app default
        $locale = session('locale', config('app.locale'));

        // Validate it's a supported locale
        if (! in_array($locale, self::SUPPORTED_LOCALES)) {
            $locale = config('app.locale');
        }

        // Apply to Laravel app
        App::setLocale($locale);

        // Apply to Carbon for date formatting
        Carbon::setLocale($locale);

        return $next($request);
    }
}
