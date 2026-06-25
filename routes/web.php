<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InacbgController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/api/data', [DashboardController::class, 'jsonData'])->name('dashboard.json');

Route::get('/inacbg', [InacbgController::class, 'index'])->name('inacbg.index');
Route::post('/inacbg', [InacbgController::class, 'store'])->name('inacbg.store');
Route::put('/inacbg/{kdPenyakit}', [InacbgController::class, 'update'])->name('inacbg.update');
Route::delete('/inacbg/{kdPenyakit}', [InacbgController::class, 'destroy'])->name('inacbg.destroy');
