<?php

namespace App\Modules\Portal\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Portal\Services\PartnersPortalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly PartnersPortalService $partnersPortalService)
    {
    }

    public function show(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'required_with:to', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
            'allTime' => ['nullable', 'boolean'],
            'cases_from' => ['nullable', 'date_format:Y-m-d'],
            'cases_to' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $client = Auth::guard('clients')->user();
        $dashboardData = $this->partnersPortalService->buildDashboardData(
            $client,
            $request->only(['from', 'to', 'allTime'])
        );

        return view('portal.dashboard', array_merge(
            ['client' => $client],
            $dashboardData
        ));
    }
}
