<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\HomestayUnitController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\DamageMissingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::middleware('check.login')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index']);
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/profile', [ProfileController::class,'index'])->name('profile');
    Route::put('/profile', [ProfileController::class,'update'])->name('profile.update');
});

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login',[AuthController::class,'showLogin'])->name('login');

Route::post('/login',[AuthController::class,'login'])->name('login.submit');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware(['check.login','admin.only'])->group(function () {

    Route::resource('inventory', InventoryController::class);
    Route::resource('purchase', PurchaseController::class);
    Route::resource('stockin', StockInController::class);
    Route::resource('stockout', StockOutController::class);
    Route::resource('damage', DamageMissingController::class);
    Route::resource('homestay', HomestayUnitController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('staffs', StaffController::class);

    Route::get('/reports/export',[ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['check.login','staff.only'])->prefix('staff')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'staffDashboard'])->name('staff.dashboard');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('staff.inventory');
    Route::get('/reports', [ReportController::class, 'staffIndex'])->name('staff.reports');
    
    Route::resource('purchase', PurchaseController::class)->only(['index']);
    Route::resource('homestay', HomestayUnitController::class)->only(['index']);
    Route::resource('suppliers', SupplierController::class)->only(['index']);

    Route::get('/damage', [DamageMissingController::class, 'staffIndex'])->name('staff.damage');
    Route::get('/damage/create', [DamageMissingController::class, 'staffCreate'])->name('staff.damage.create');
    Route::post('/damage', [DamageMissingController::class, 'store'])->name('staff.damage.store');

    Route::get('/stockin', [StockInController::class, 'staffIndex'])->name('staff.stockin');
    Route::get('/stockin/create', [StockInController::class, 'staffCreate'])->name('staff.stockin.create');
    Route::post('/stockin', [StockInController::class, 'store'])->name('staff.stockin.store');

    Route::get('/stockout', [StockOutController::class, 'staffIndex'])->name('staff.stockout');
    Route::get('/stockout/create', [StockOutController::class, 'staffCreate'])->name('staff.stockout.create');
    Route::post('/stockout', [StockOutController::class, 'store'])->name('staff.stockout.store');
});