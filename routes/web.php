<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    require __DIR__ . '/employee.php';
    require __DIR__ . '/admin.php';
    require __DIR__ . '/superadmin.php';
});

require __DIR__.'/auth.php';
