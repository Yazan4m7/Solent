<?php

use App\Http\Controllers\SolentHelpController;
use Illuminate\Support\Facades\Route;

// Loaded inside the regular tenant application's authenticated web routes.
Route::get('/help', [SolentHelpController::class, 'index'])->name('solent-help.index');
Route::get('/help/videos/{id}', [SolentHelpController::class, 'video'])
    ->where('id', '0[1-9]')->name('solent-help.video');
