<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KinerjaController;

// Authentication Gateway Simulation
Route::get('/login', [KinerjaController::class, 'loginView'])->name('login.view');
Route::post('/login', [KinerjaController::class, 'login'])->name('login');
Route::post('/logout', [KinerjaController::class, 'logout'])->name('logout');

// Global Session Filters
Route::post('/filters', [KinerjaController::class, 'updateFilters'])->name('filters.update');

// Add new year
Route::post('/add-year', [KinerjaController::class, 'addYear'])->name('year.add');

// Main Pages
Route::get('/', [KinerjaController::class, 'beranda'])->name('beranda');
Route::get('/dashboard', [KinerjaController::class, 'dashboard'])->name('dashboard');

// Detail Pages
Route::get('/kinerja/{metric}', [KinerjaController::class, 'detail'])->name('detail');
Route::post('/kinerja/{metric}', [KinerjaController::class, 'updateKinerja'])->name('detail.update');
