<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboard;
use App\Http\Controllers\Perawat\DashboardController as PerawatDashboard;
use App\Http\Controllers\Apoteker\DashboardController as ApotekerDashboard;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Pasien\DashboardController as PasienDashboard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Autentikasi (Tamu)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    
    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    // Password Reset
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Rute Logout (Semua pengguna terautentikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Rute Administrator
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:Administrator'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        // Module routes will be added in subsequent modules
    });

/*
|--------------------------------------------------------------------------
| Rute Dokter
|--------------------------------------------------------------------------
*/
Route::prefix('dokter')
    ->name('dokter.')
    ->middleware(['auth', 'active', 'role:Dokter'])
    ->group(function () {
        Route::get('/dashboard', [DokterDashboard::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Rute Perawat
|--------------------------------------------------------------------------
*/
Route::prefix('perawat')
    ->name('perawat.')
    ->middleware(['auth', 'active', 'role:Perawat'])
    ->group(function () {
        Route::get('/dashboard', [PerawatDashboard::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Rute Apoteker
|--------------------------------------------------------------------------
*/
Route::prefix('apoteker')
    ->name('apoteker.')
    ->middleware(['auth', 'active', 'role:Apoteker'])
    ->group(function () {
        Route::get('/dashboard', [ApotekerDashboard::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Rute Petugas Pelayanan
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'active', 'role:Petugas Pelayanan'])
    ->group(function () {
        Route::get('/dashboard', [PetugasDashboard::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Rute Pasien
|--------------------------------------------------------------------------
*/
Route::prefix('pasien-portal')
    ->name('pasien.')
    ->middleware(['auth', 'active', 'role:Pasien'])
    ->group(function () {
        Route::get('/dashboard', [PasienDashboard::class, 'index'])->name('dashboard');
    });
