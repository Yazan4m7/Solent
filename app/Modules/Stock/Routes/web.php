<?php

use App\Modules\Stock\Http\Controllers\StockController;
use App\Modules\Stock\Http\Middleware\AuthorizeStock;
use Illuminate\Support\Facades\Route;

Route::prefix('stock')->name('stock.')->middleware(['auth', AuthorizeStock::class])->group(function (): void {
    Route::get('/', [StockController::class, 'index'])->name('materials.index');
    Route::get('/materials/new', [StockController::class, 'create'])->name('materials.create');
    Route::post('/materials', [StockController::class, 'store'])->name('materials.store');
    Route::get('/materials/{material}', [StockController::class, 'show'])->whereNumber('material')->name('materials.show');
    Route::post('/materials/{material}/movements', [StockController::class, 'recordMovement'])
        ->whereNumber('material')->name('movements.store');
    Route::get('/movements', [StockController::class, 'movements'])->name('movements.index');
    Route::get('/suppliers', [StockController::class, 'suppliers'])->name('suppliers.index');
    Route::post('/suppliers', [StockController::class, 'storeSupplier'])->name('suppliers.store');
});
