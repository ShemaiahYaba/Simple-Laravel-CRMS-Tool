<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('customers', CustomerController::class);

    Route::post('customers/{customer}/addresses', [CustomerController::class, 'storeAddress'])
        ->name('customers.addresses.store');
    Route::put('customers/{customer}/addresses/{address}', [CustomerController::class, 'updateAddress'])
        ->name('customers.addresses.update');
    Route::delete('customers/{customer}/addresses/{address}', [CustomerController::class, 'deleteAddress'])
        ->name('customers.addresses.destroy');

    Route::post('customers/{customer}/pain-points', [CustomerController::class, 'storePainPoint'])
        ->name('customers.pain-points.store');
    Route::delete('customers/{customer}/pain-points/{painPoint}', [CustomerController::class, 'deletePainPoint'])
        ->name('customers.pain-points.destroy');

    Route::get('export/customers', [ExportController::class, 'exportCustomers'])
        ->name('export.customers');
    Route::get('export/pain-points', [ExportController::class, 'exportPainPoints'])
        ->name('export.pain-points');
    Route::get('export/addresses', [ExportController::class, 'exportAddresses'])
        ->name('export.addresses');
});
