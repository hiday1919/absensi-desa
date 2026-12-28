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
// Simpan gambar QR sementara di database cache TiDB Cloud (aman untuk filesystem read-only Wasmer)
Route::post('/admin/pegawai/{id}/download-qr', function (\Illuminate\Http\Request $request, $id) {
    $request->validate([
        'image_data' => 'required|string',
        'filename' => 'nullable|string|max:120',
        'mode' => 'nullable|in:download,cetak',
    ]);

    $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $request->image_data);
    $token = \Illuminate\Support\Str::random(40);

    \Illuminate\Support\Facades\Cache::store('database')->put("qr_temp_{$token}", [
        'image' => $base64,
        'filename' => $request->input('filename', 'Kartu-QR.png'),
        'mode' => $request->input('mode', 'download'),
    ], now()->addMinutes(5));

    return response()->json([
        'url' => url("/unduh-kartu-qr/{$token}"),
    ]);
})->middleware('auth')->name('admin.pegawai.download-qr');

// Tautan publik sementara (5 menit) agar Chrome HP bisa mengunduh tanpa cookie login APK
Route::get('/unduh-kartu-qr/{token}', function ($token) {
    $data = \Illuminate\Support\Facades\Cache::store('database')->get("qr_temp_{$token}");
    abort_if(!$data, 404, 'Tautan kartu QR sudah kedaluwarsa. Silakan tekan ulang tombol di aplikasi.');

    $binary = base64_decode($data['image']);
    $disposition = ($data['mode'] ?? 'download') === 'cetak' ? 'inline' : 'attachment';
    $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $data['filename'] ?? 'Kartu-QR.png');

    return response($binary, 200)
        ->header('Content-Type', 'image/png')
        ->header('Content-Disposition', "{$disposition}; filename=\"{$filename}\"");
})->name('qr.unduh-publik');
    Route::delete('/admin/pegawai/{user}', [AdminController::class, 'destroyPegawai'])->name('admin.pegawai.destroy');
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/profil', [ProfilAdminController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');
});

    // Halaman Scan Pegawai
    Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
    Route::post('/absen/scan', [AbsensiController::class, 'store'])->name('absen.store');
});