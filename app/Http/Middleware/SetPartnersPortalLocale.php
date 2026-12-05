<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetPartnersPortalLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->query('lang') ?? $request->input('lang');

        if (!in_array($locale, ['ar', 'en'], true)) {
            $locale = $request->session()->get('partners_portal.locale', 'ar');
        }

        if (!in_array($locale, ['ar', 'en'], true)) {
            $locale = 'ar';
        }
        $request->session()->put('partners_portal.locale', $locale);
        app()->setLocale($locale);

        return $next($request);
    }
}
