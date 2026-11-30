<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('welcome');
Route::view('/laravel', 'laravel-welcome')->name('laravel.welcome');
Route::get('/about', fn () => 'Barokah Mart — toko kebutuhan harian.')->name('about');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware('role:admin')->group(function () {
        Route::resources([
            'products' => ProductController::class,
            'categories' => CategoryController::class,
        ]);
        Route::resource('users', AccountController::class)->except('show');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('purchase-orders', PurchaseOrderController::class)
            ->parameters(['purchase-orders' => 'purchaseOrder']);
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('report.sales');
        Route::get('/reports/sales/export', [ReportController::class, 'export'])->name('report.export');
    });
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/{transaction}/struk', [PosController::class, 'receipt'])->name('pos.struk');
    });
    Route::get('/pos/history', [PosController::class, 'history'])->middleware('role:kasir')->name('pos.history');
});
