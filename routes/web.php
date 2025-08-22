<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CompanyInfoController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');


Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    });
});

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/slider', [SliderController::class, 'index'])->name('admin.slider.index');
    Route::get('/slider/create', [SliderController::class, 'create'])->name('admin.slider.create');
    Route::post('/slider', [SliderController::class, 'store'])->name('admin.slider.store');
    Route::get('/slider/{slider}/edit', [SliderController::class, 'edit'])->name('admin.slider.edit');
    Route::put('/slider/{slider}', [SliderController::class, 'update'])->name('admin.slider.update');
    Route::delete('/slider/{slider}', [SliderController::class, 'destroy'])->name('admin.slider.destroy');
});

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/company', [CompanyInfoController::class, 'index'])->name('admin.company.index');
    Route::post('/company', [CompanyInfoController::class, 'store'])->name('admin.company.store');
});

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::resource('product', ProductController::class)->names('admin.product');
});