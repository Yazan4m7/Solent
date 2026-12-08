<?php

use App\Http\Middleware\AuthenticateClient;
use App\Http\Middleware\RedirectIfPartnerClientAuthenticated;
use App\Http\Middleware\SetPartnersPortalLocale;
use App\Modules\Portal\Http\Controllers\AuthenticatedSessionController;
use App\Modules\Portal\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware(SetPartnersPortalLocale::class)->name('portal.')->group(function (): void {
    Route::get('/', function () {
        return redirect()->route(Auth::guard('clients')->check() ? 'portal.dashboard' : 'portal.login');
    })->name('home');

    Route::middleware(RedirectIfPartnerClientAuthenticated::class)->group(function (): void {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:10,1')->name('login.store');
    });

    Route::middleware(AuthenticateClient::class)->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
