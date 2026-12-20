<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = ['id', 'en', 'es', 'pt', 'fr', 'de'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && !empty($user->locale) && in_array($user->locale, self::SUPPORTED_LOCALES, true)) {
            $locale = $user->locale;
            $request->session()->put('drivercash_locale', $locale);
        } else {
            $locale = $request->session()->get('drivercash_locale')
                ?? $request->cookie('drivercash_locale')
                ?? 'id';
        }

        if (!in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
