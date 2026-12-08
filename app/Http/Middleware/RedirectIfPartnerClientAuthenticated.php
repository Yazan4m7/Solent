<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfPartnerClientAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        $client = Auth::guard('clients')->user();
        $masterExpired = $request->session()->has('partners_master_until')
            && $request->session()->get('partners_master_until') <= now()->timestamp;
        if ($client && (!$client->active || $masterExpired)) {
            Auth::guard('clients')->logoutCurrentDevice();
            $request->session()->forget('partners_master_until');
            $request->session()->regenerate(true);
        } elseif ($client) {
            $dashboardRoute = 'portal.dashboard';

            return redirect()->route($dashboardRoute);
        }

        return $next($request);
    }
}
