<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetStorefrontLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('storefront.supported_locales', ['ru', 'kk']);
        $default = config('storefront.default_locale', 'ru');
        $locale = (string) session('locale', $default);

        if (! in_array($locale, $supported, true)) {
            $locale = $default;
        }

        app()->setLocale($locale);
        app()->setFallbackLocale(config('storefront.fallback_locale', 'ru'));

        return $next($request);
    }
}
