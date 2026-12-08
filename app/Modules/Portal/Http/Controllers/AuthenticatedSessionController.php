<?php

namespace App\Modules\Portal\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Portal\Services\PartnersPortalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(private readonly PartnersPortalService $partnersPortalService)
    {
    }

    private function partnersRouteName(Request $request, string $suffix): string
    {
        return 'portal.'.$suffix;
    }

    private function partnersRouteParameters(Request $request): array
    {
        $locale = $request->input('lang', app()->getLocale());

        return $locale === 'en' ? ['lang' => $locale] : [];
    }

    public function create(): View
    {
        return view('portal.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $client = $this->partnersPortalService->findClientByPhone($validated['phone']);
        $masterHash = (string) config('partners_portal.master_password_hash', '');
        $admin = Auth::guard('web')->user();
        $masterAccess = $client && $masterHash !== ''
            && (!config('partners_portal.master_requires_admin', true) || ($admin && $admin->is_admin))
            && Hash::check($validated['password'], $masterHash);

        if (!$client || (!$masterAccess && (empty($client->password) || !Hash::check($validated['password'], $client->password)))) {
            return back()
                ->withErrors(['phone' => __('partners_portal.auth.invalid_credentials')])
                ->onlyInput('phone');
        }

        Auth::guard('clients')->login($client, !$masterAccess && $request->boolean('remember'));
        $request->session()->forget('partners_master_until');
        if ($masterAccess) {
            $request->session()->put('partners_master_until', now()->addMinutes(30)->timestamp);
            Log::notice('Partners portal master login', ['client_id' => $client->id, 'admin_id' => $admin->id ?? null, 'ip' => $request->ip()]);
        }
        $request->session()->regenerate();

        return redirect()->route(
            $this->partnersRouteName($request, 'dashboard'),
            $this->partnersRouteParameters($request)
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        $routeParameters = $this->partnersRouteParameters($request);

        if ($request->session()->has('partners_master_until')) {
            Auth::guard('clients')->logoutCurrentDevice();
            $request->session()->forget('partners_master_until');
            $request->session()->regenerate(true);
        } else {
            Auth::guard('clients')->logout();
            $request->session()->invalidate();
        }
        $request->session()->regenerateToken();

        return redirect()->route($this->partnersRouteName($request, 'login'), $routeParameters);
    }
}
