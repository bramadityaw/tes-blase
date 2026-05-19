<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
Route::get('/approvals/search', [ApprovalController::class, 'search'])->name('approvals.search');
Route::get('/approval/show/{approval}', [ApprovalController::class, 'show'])->name('approval.show');
Route::put('/approval/{approval}/act', [ApprovalController::class, 'act'])->name('approval.act');

Route::get('/asset/{asset}', [AssetController::class, 'show'])
    ->name('asset.show');

Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
Route::get('/request/edit/{request}', [RequestController::class, 'edit'])->name('request.edit');
Route::put('/request/{request}', [RequestController::class, 'update'])->name('request.update');
Route::get('/request/show/{request}', [RequestController::class, 'show'])->name('request.show');
Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
Route::delete('/request/{request}', [RequestController::class, 'destroy'])->name('request.destroy');
Route::post('/request/send/{request}', [RequestController::class, 'send'])->name('request.send');
