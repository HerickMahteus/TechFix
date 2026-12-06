<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ServiceOrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware(['auth', 'role:admin,technician'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::middleware('role:admin')
        ->get('/service-orders/create', [ServiceOrderController::class, 'create'])
        ->name('service-orders.create');
    Route::get('/service-orders', [ServiceOrderController::class, 'index'])->name('service-orders.index');
    Route::get('/service-orders/{serviceOrder}', [ServiceOrderController::class, 'show'])->name('service-orders.show');
    Route::patch('/service-orders/{serviceOrder}', [ServiceOrderController::class, 'update'])->name('service-orders.update');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::resource('clients', ClientController::class)->except('show');
        Route::resource('equipments', EquipmentController::class)->except('show');

        Route::post('/service-orders', [ServiceOrderController::class, 'store'])->name('service-orders.store');
        Route::patch('/service-orders/{serviceOrder}/assignment', [ServiceOrderController::class, 'assign'])
            ->name('service-orders.assign');
    });
});
