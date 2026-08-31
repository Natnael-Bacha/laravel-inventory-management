<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemStockController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\StockCheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'create')->name('login');
    Route::post('/login', 'store');
    Route::post('/logout', 'destroy')->name('logout');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/users/create', 'create')->name('users.create');
        Route::post('/users', 'store')->name('users.store');
    });

Route::prefix('items')
    ->name('items.')
    ->middleware(['auth', 'admin'])
    ->controller(ItemController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/register', 'register')->name('register');
        Route::post('/', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'destroy')->name('destroy');
    });

Route::prefix('item-stock')
    ->name('itemstock.')
    ->middleware(['auth', 'admin'])
    ->controller(ItemStockController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/register', 'register')->name('register');
        Route::post('/', 'store')->name('store');
        Route::put('/{itemStock}', 'update')->name('update');
        Route::delete('/{itemStock}', 'destroy')->name('destroy');
    });

Route::prefix('checkout')
    ->name('checkout.')
    ->middleware(['auth', 'admin'])
    ->controller(StockCheckoutController::class)
    ->group(function () {
        Route::get('/', 'create')->name('create');
        Route::get('/lookup', 'lookup')->name('lookup');
        Route::get('/reports', 'index')->name('reports');
        Route::post('/approve', 'store')->name('approve');
    });

Route::prefix('qr-codes')
    ->name('qrcode.')
    ->middleware(['auth', 'admin'])
    ->controller(QrCodeController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::match(['get', 'post'], '/generate', 'generate')->name('generate');
        Route::get('/print', 'print')->name('print');
        Route::get('/{token}/image', 'image')->name('image');
        Route::get('/{token}', 'show')->name('show');
    });

Route::prefix('finances')
    ->name('finance.')
    ->middleware(['auth', 'finance'])
    ->controller(FinanceController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/register', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/report', 'report')->name('report');
        Route::get('/analytics', 'analytics')->name('analytics');
        Route::get('/{transaction}/attachment', 'download')->name('attachment');
        Route::get('/{transaction}/edit', 'edit')->name('edit');
        Route::put('/{transaction}', 'update')->name('update');
        Route::delete('/{transaction}', 'destroy')->name('destroy');
    });
