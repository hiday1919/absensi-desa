<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilAdminController;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Letakkan di luar middleware('auth') agar Chrome HP bisa mengunduh tanpa login ulang
Route::get('/unduh-qr/{token}', [AdminController::class, 'ambilFileQr'])->name('qr.ambil');

Route::middleware('auth')->group(function () {
    // Halaman Admin
    Route::get('/admin/rekap/export', [AdminController::class, 'exportRekap'])->name('admin.rekap.export');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/pengaturan', [AdminController::class, 'updatePengaturan'])->name('admin.pengaturan');
    Route::post('/admin/pegawai', [AdminController::class, 'storePegawai'])->name('admin.pegawai.store');
    Route::put('/admin/pegawai/{user}', [AdminController::class, 'updatePegawai'])->name('admin.pegawai.update');
    Route::post('/admin/pegawai/{user}/reset-hp', [AdminController::class, 'resetHp'])->name('admin.pegawai.reset');
    Route::get('/admin/pegawai/{user}/cetak-qr', [AdminController::class, 'cetakQr'])->name('admin.pegawai.qr');
    Route::post('/admin/pegawai/{user}/download-qr', [AdminController::class, 'downloadQr'])->name('admin.pegawai.download-qr');
    Route::delete('/admin/pegawai/{user}', [AdminController::class, 'destroyPegawai'])->name('admin.pegawai.destroy');
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/profil', [ProfilAdminController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');
});

    // Halaman Scan Pegawai
    Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
    Route::post('/absen/scan', [AbsensiController::class, 'store'])->name('absen.store');
});