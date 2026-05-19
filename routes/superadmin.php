<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('superadmin')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');
    Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

    Route::post('/user/activate/{user}', [UserController::class, 'activate'])->name('user.activate');

    Route::get('/department/{dep}/supervisors', [DepartmentController::class, 'supervisors'])->name('department.supervisors');
    Route::post('/department/{dep}/register-user', [DepartmentController::class, 'registerUser'])->name('department.register');
    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name('departments.index');
    Route::get('/departments/search', [DepartmentController::class, 'search'])
        ->name('departments.search');
    Route::get('/department/{dep}', [DepartmentController::class, 'show'])
        ->name('department.show');

    Route::get('/suppliers/search', [SupplierController::class, 'search'])
        ->name('suppliers.search');

    Route::resource('suppliers', SupplierController::class)->only([
        'index',
        'create',
        'show',
        'store',
        'edit',
    ]);
});
