<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\KeretaController as AdminKeretaController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenumpangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{jadwal}', [JadwalController::class, 'show'])->name('jadwal.show');

// Area Pengguna (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Penumpang Tersimpan
    Route::get('/penumpang', [PenumpangController::class, 'index'])->name('penumpang.index');
    Route::post('/penumpang', [PenumpangController::class, 'store'])->name('penumpang.store');
    Route::put('/penumpang/{penumpang}', [PenumpangController::class, 'update'])->name('penumpang.update');
    Route::delete('/penumpang/{penumpang}', [PenumpangController::class, 'destroy'])->name('penumpang.destroy');

    // Pemesanan Tiket
    Route::get('/pesan/{jadwal}', [PemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/pesan/{jadwal}', [PemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/tiket-saya', [PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
    Route::post('/pemesanan/{pemesanan}/batal', [PemesananController::class, 'cancel'])->name('pemesanan.cancel');

    // Pembayaran
    Route::get('/pembayaran/{pemesanan}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pemesanan}', [PembayaranController::class, 'store'])->name('pembayaran.store');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Area Admin (Wajib Login + Role Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('kereta', AdminKeretaController::class)->except(['show'])->parameters([
        'kereta' => 'kereta',
    ]);
    Route::resource('jadwal', AdminJadwalController::class)->except(['show']);

    Route::get('/pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [AdminPemesananController::class, 'show'])->name('pemesanan.show');
    Route::post('/pemesanan/{pemesanan}/konfirmasi', [AdminPemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
    Route::post('/pemesanan/{pemesanan}/batalkan', [AdminPemesananController::class, 'batalkan'])->name('pemesanan.batalkan');
});

require __DIR__.'/auth.php';
