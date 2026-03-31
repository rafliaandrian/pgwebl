<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PointsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PolylinesController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/map', [PageController::class, 'peta'])->name('map');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/table', [PageController::class, 'table'])->name('tabel');

Route::post('/points', [PointsController::class, 'store'])->name('points.store');

Route::post('/store-polylines', [PolylinesController::class, 'store'])->name('polylines.store');

require __DIR__.'/settings.php';
