<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\AdminLoginController;

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');

Route::get('/', [PortofolioController::class, 'beranda'])->name('beranda');

Route::get('/data-diri', [PortofolioController::class, 'dataDiri'])->name('data.diri');

Route::get('/kontak', [PortofolioController::class, 'kontak'])->name('kontak');

Route::resource('aktivitas', AktivitasController::class)
     ->parameters(['aktivitas' => 'aktivitas']) 
     ->names('aktivitas.crud');

Route::middleware(['auth', 'admin'])->group(function () {
    
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('admin.dashboard');

    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

});