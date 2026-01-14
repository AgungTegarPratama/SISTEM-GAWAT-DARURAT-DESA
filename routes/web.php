<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengaduanController;

// =======================
// 🏠 HALAMAN LANDING PAGE
// =======================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/daftar-pengaduan', [LandingController::class, 'daftar'])->name('daftar.pengaduan');
Route::get('/buat-pengaduan', [LandingController::class, 'buat'])->name('buat.pengaduan');
Route::get('/pengaduan/{id}', [UserController::class, 'show'])->name('user.pengaduan.detail');


// =======================
// 👤 ROUTE UNTUK USER
// =======================
Route::prefix('user')->name('user.')->group(function () {
    // Gantikan dashboard dengan tampilan buat pengaduan
    Route::get('/buat-pengaduan', [UserController::class, 'index'])->name('buat_pengaduan');
    Route::post('/pengaduan', [UserController::class, 'store'])->name('pengaduan.store');
    Route::get('/success', function () {
        return view('user.success');
    })->name('success');
});

// =======================
// 🛠️ ROUTE UNTUK ADMIN
// =======================
Route::prefix('admin')->name('admin.')->group(function () {
    // Login & Logout
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.process');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Hanya untuk admin yang sudah login
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // CRUD Pengaduan
        Route::patch('/pengaduan/{id}/status', [AdminController::class, 'updateStatus'])->name('pengaduan.updateStatus');
        Route::get('/pengaduan', [AdminController::class, 'pengaduanIndex'])->name('pengaduan.index');
        Route::get('/pengaduan/{id}', [AdminController::class, 'show'])->name('pengaduan.show');
        Route::get('/pengaduan/{id}/edit', [AdminController::class, 'edit'])->name('pengaduan.edit');
        Route::put('/pengaduan/{id}', [AdminController::class, 'update'])->name('pengaduan.update');
        Route::delete('/pengaduan/{id}', [AdminController::class, 'destroy'])->name('pengaduan.destroy');
    });
});
