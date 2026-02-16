<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/public/katalog', [LandingController::class, 'katalog'])->name('public.katalog');
Route::get('/public/buku/{id}', [LandingController::class, 'showBuku'])->name('public.buku.show');

// AUTHENTICATED ROUTES
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ADMIN ONLY
    Route::middleware(['role:admin'])->group(function () {
        // CRUD Buku
        Route::resource('buku', BukuController::class);

        // CRUD Anggota
        Route::resource('anggota', AnggotaController::class);

        // ⭐ CRUD TRANSAKSI LENGKAP
        Route::resource('transaksi', TransaksiController::class);

        // ⭐ ROUTE TAMBAHAN UNTUK TRANSAKSI
        Route::post('/transaksi/{id}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');
        Route::post('/transaksi/{id}/update-denda', [TransaksiController::class, 'updateDenda'])->name('transaksi.updateDenda');
        Route::post('/transaksi/{id}/bayar-denda', [TransaksiController::class, 'bayarDenda'])->name('transaksi.bayarDenda');
        Route::post('/transaksi/{id}/simulasi-terlambat', [TransaksiController::class, 'simulasiTerlambat'])
            ->name('transaksi.simulasiTerlambat');
        Route::post('/transaksi/{id}/reset-simulasi', [TransaksiController::class, 'resetSimulasi'])
            ->name('transaksi.resetSimulasi');
    });
    // USER/SISWA ONLY
    Route::middleware(['role:user'])->group(function () {
        Route::get('/katalog-buku', [BukuController::class, 'katalogIndex'])->name('katalog.index');
        Route::get('/katalog-buku/{buku}', [BukuController::class, 'katalogShow'])->name('katalog.show');

        Route::get('/my-peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/my-peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/my-peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/my-peminjaman/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::post('/my-peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    });
});

require __DIR__ . '/auth.php';