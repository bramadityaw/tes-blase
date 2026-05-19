<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin')->group(function () {
    Route::get('/units', [UnitController::class, 'index'])
        ->name('units.index');
    Route::get('/units/search', [UnitController::class, 'search'])
        ->name('units.search');
    Route::get('/units/create', [UnitController::class, 'create'])
        ->name('units.create');
    Route::post('/units', [UnitController::class, 'store'])
        ->name('units.store');
    Route::get('/unit/{unit}', [UnitController::class, 'edit'])
        ->name('unit.edit');
    Route::put('/unit/{unit}', [UnitController::class, 'update'])
        ->name('unit.update');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::get('/categories/search', [CategoryController::class, 'search'])
        ->name('categories.search');
    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::get('/categories/{cat}', [CategoryController::class, 'edit'])
        ->name('category.edit');
    Route::put('/categories/{cat}', [CategoryController::class, 'update'])
        ->name('category.update');

    Route::get('/assets/search', [AssetController::class, 'search'])
        ->name('assets.search');
    Route::get('/assets', [AssetController::class, 'index'])
        ->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])
        ->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])
        ->name('assets.store');
    Route::get('/asset/{asset}/edit', [AssetController::class, 'edit'])
        ->name('asset.edit');
    Route::put('/asset/{asset}', [AssetController::class, 'update'])
        ->name('asset.update');
    Route::post('/asset/{asset}/convert-unit', [AssetController::class, 'convertUnit'])
        ->name('asset.convert-unit');

    Route::get('/brands/search', [BrandController::class, 'search'])
        ->name('brands.search');
    Route::get('/brands', [BrandController::class, 'index'])
        ->name('brands.index');
    Route::get('/brands/create', [BrandController::class, 'create'])
        ->name('brands.create');
    Route::post('/brands', [BrandController::class, 'store'])
        ->name('brands.store');
    Route::get('/brand/{brand}', [BrandController::class, 'edit'])
        ->name('brand.edit');
    Route::put('/brand/{brand}', [BrandController::class, 'update'])
        ->name('brand.update');

    Route::get('/purchases/search', [PurchaseController::class, 'search'])
        ->name('purchases.search');
    Route::resource('purchases', PurchaseController::class)->only([
        'index',
        'create',
        'show',
        'store',
    ]);
});
