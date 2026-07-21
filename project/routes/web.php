<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // ── Inventory page + JSON API ──────────────────────────────────
    Route::get('/inventory',      [ProductController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/add',  [ProductController::class, 'create'])->name('inventory.create');
    Route::get('/inventory/list', [ProductController::class, 'list'])->name('inventory.list');   // JSON
    Route::post('/inventory',          [ProductController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{product}', [ProductController::class, 'destroy'])->name('inventory.destroy');

    // ── Companies page + JSON API ──────────────────────────────────
    Route::get('/companies',       [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/list',  [CompanyController::class, 'list'])->name('companies.list');  // JSON
    Route::post('/companies',          [CompanyController::class, 'store'])->name('companies.store');
    Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');
});
