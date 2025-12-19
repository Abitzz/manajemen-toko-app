<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| AUTH (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /*
    |------------------------------------------------------------------
    | User Management (admin & owner)
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,owner'])->group(function () {
        Route::resource('users', UserController::class);
    });

    /*
    |------------------------------------------------------------------
    | Supplier Management
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,staff,owner'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });
    

    /*
    |------------------------------------------------------------------
    | Product Management
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,staff,owner'])->group(function () {
        Route::resource('products', ProductController::class);
    });

    /*
    |------------------------------------------------------------------
    | Purchase Management
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,staff,owner'])->group(function () {
        Route::resource('purchases', PurchaseController::class);
    });

    /*
    |------------------------------------------------------------------
    | Order Management
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,staff,owner'])->group(function () {
        Route::resource('orders', OrderController::class);
    });
});
