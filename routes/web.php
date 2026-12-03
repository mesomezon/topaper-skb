<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepotController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\UserController;
use App\Models\Customer;
use App\Models\Depot;
use App\Models\Direction;
use App\Models\Report;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::delete('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('can:viewAny,'.User::class)->group(function () {
        Route::get('/users', function () {
            return view('users.index');
        })->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    });

    Route::middleware('can:viewAny,'.Customer::class)->group(function () {
        Route::get('/customers', function () {
            return view('customers.index');
        })->name('customers.index');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    });

    Route::middleware('can:viewAny,'.Shipping::class)->group(function () {
        Route::get('/shippings', function () {
            return view('shippings.index');
        })->name('shippings.index');
        Route::get('/shippings/{shipping}', [ShippingController::class, 'show'])->name('shippings.show');
    });

    Route::middleware('can:viewAny,'.Depot::class)->group(function () {
        Route::get('/depots', function () {
            return view('depots.index');
        })->name('depots.index');
        Route::get('/depots/{depot}', [DepotController::class, 'show'])->name('depots.show');
    });

    Route::middleware('can:viewAny,'.Report::class)->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
        Route::get('/reports/{report}/items/create', [ReportController::class, 'createItem'])->name('reports.items.create');
        Route::post('/reports/{report}/items', [ReportController::class, 'storeItem'])->name('reports.items.store');
        Route::get('/reports/{report}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::post('/reports/{report}/approval', [ReportController::class, 'approval'])->name('reports.approval');
        Route::get('/report-items/{reportItem}/edit', [ReportController::class, 'editItem'])->name('reports.items.edit');
        Route::put('/report-items/{reportItem}', [ReportController::class, 'updateItem'])->name('reports.items.update');
        Route::delete('/report-items/{reportItem}', [ReportController::class, 'destroyItem'])->name('reports.items.destroy');
        Route::post('/report-items/{reportItem}/piece', [ReportController::class, 'piece'])->name('reports.items.piece');
        Route::post('/report-items/{reportItem}/inspection', [ReportController::class, 'inspection'])->name('reports.items.inspection');
        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    });

    Route::middleware('can:viewAny,'.Direction::class)->group(function () {
        Route::get('/directions', [DirectionController::class, 'index'])->name('directions.index');
        Route::get('/directions/create', [DirectionController::class, 'create'])->name('directions.create');
        Route::post('/directions', [DirectionController::class, 'store'])->name('directions.store');
        Route::get('/directions/{direction}/edit', [DirectionController::class, 'edit'])->name('directions.edit');
        Route::put('/directions/{direction}', [DirectionController::class, 'update'])->name('directions.update');
        Route::delete('/directions/{direction}', [DirectionController::class, 'destroy'])->name('directions.destroy');
        Route::get('/directions/{direction}/items/create', [DirectionController::class, 'createItem'])->name('directions.items.create');
        Route::post('/directions/{direction}/items', [DirectionController::class, 'storeItem'])->name('directions.items.store');
        Route::get('/directions/{direction}/pdf', [DirectionController::class, 'pdf'])->name('directions.pdf');
        Route::post('/directions/{direction}/approval', [DirectionController::class, 'approval'])->name('directions.approval');
        Route::get('/direction-items/{directionItem}/edit', [DirectionController::class, 'editItem'])->name('directions.items.edit');
        Route::put('/direction-items/{directionItem}', [DirectionController::class, 'updateItem'])->name('directions.items.update');
        Route::delete('/direction-items/{directionItem}', [DirectionController::class, 'destroyItem'])->name('directions.items.destroy');
        Route::post('/direction-items/{directionItem}/piece', [DirectionController::class, 'piece'])->name('directions.items.piece');
        Route::post('/direction-items/{directionItem}/inspection', [DirectionController::class, 'inspection'])->name('directions.items.inspection');
        Route::get('/directions/{direction}', [DirectionController::class, 'show'])->name('directions.show');
    });
});
