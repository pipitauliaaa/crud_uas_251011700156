<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Depan Publik (Tanpa Login)
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/koleksi', [PublicController::class, 'koleksi'])->name('public.koleksi');
Route::get('/koleksi/{id}', [PublicController::class, 'detail'])->name('public.detail');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');
Route::post('/kontak', [PublicController::class, 'sendKontak'])->name('public.kontak.send');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Backend Pengelolaan Data (Wajib Login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/koleksi/export-pdf', [KoleksiController::class, 'exportPdf'])->name('koleksi.exportPdf');
    Route::resource('koleksi', KoleksiController::class)->except(['show']);
});