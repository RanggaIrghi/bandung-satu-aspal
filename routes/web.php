<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransportasiController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/api/routes', [PublicController::class, 'getAllRoutes']);

Route::get('/api/route-detail/{id}', [PublicController::class, 'getRouteDetail']);

Route::get('/route-view/{id}', [PublicController::class, 'showRoute'])->name('route.view');

Route::get('/api/search', [PublicController::class, 'search'])->name('public.search');

Route::get('/transportasion', [HomeController::class, 'transportasion']);

Route::get('/tutorial', [HomeController::class, 'tutorial']);

Route::get('/recommend', [HomeController::class, 'recommend']);

Route::get('/regional', [HomeController::class, 'regional']);

// Admin Routes

Route::get('/login-admin', [AdminController::class, 'login_admin'])->name('login');

Route::post('/login-admin', [AdminController::class, 'authenticate'])->name('login.authenticate');

Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/route', [RouteController::class, 'index'])->name('admin.route');

    Route::post('/route', [RouteController::class, 'store'])->name('route.store');

    Route::put('/route/{id}', [RouteController::class, 'update'])->name('route.update');

    Route::delete('/route/{id}', [RouteController::class, 'destroy'])->name('route.destroy');
    
    Route::get('/transport', [TransportasiController::class, 'index']);
    
    Route::post('/transport', [TransportasiController::class, 'store'])->name('transportasi.store');

    Route::put('/transport/{id}', [TransportasiController::class, 'update'])->name('transportasi.update');

    Route::delete('/transport/{id}', [TransportasiController::class, 'destroy'])->name('transportasi.destroy');
});


