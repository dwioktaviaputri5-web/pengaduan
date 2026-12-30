<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke form lapor
Route::get('/', function () {
    return redirect('/lapor');
});

// Autentikasi Warga (Login, Register, Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Pengaduan Warga (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/lapor', [PengaduanController::class, 'create'])->name('lapor.create');
    Route::post('/lapor', [PengaduanController::class, 'store'])->name('lapor.store');
    Route::get('/pengaduan/{pengaduan}/foto', [PengaduanController::class, 'foto'])->name('pengaduan.foto');
});

// Dashboard Admin & Manajemen Status (Hanya bisa diakses oleh akun Administrator)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/pengaduan', [PengaduanController::class, 'index'])->name('admin.pengaduan');
    Route::patch('/admin/pengaduan/{id}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');
    Route::delete('/admin/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
});
