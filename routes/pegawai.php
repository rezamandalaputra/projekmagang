<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pegawai\DashboardController;
use App\Http\Controllers\DetailController; // Tambahkan ini

// Rute untuk pegawai (harus login dan role = pegawai)
Route::middleware(['auth:web', 'role:pegawai'])->group(function () {
    // Dashboard pegawai
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('pegawai.dashboard');

    // Halaman pengajuan cuti baru
    Route::get('/ajukan-cuti', [DashboardController::class, 'createCuti'])->name('pegawai.cuti.create');

    // Route untuk submit pengajuan cuti
    Route::post('/ajukan-cuti', [DashboardController::class, 'storeCuti'])->name('pegawai.cuti.store');

    // --- RUTE PEMBATALAN & PENYESUAIAN CUTI (BARU) ---
    // Route untuk membatalkan cuti yang SUDAH DISETUJUI tapi BELUM DIMULAI
    // Route::post('/cuti/{id}/batal', [DashboardController::class, 'batalkanAtauSesuaikanCuti'])->name('pegawai.cuti.batal');
    // Route untuk mengajukan penyesuaian/pembatalan cuti yang SEDANG BERJALAN
    Route::delete('/cuti/{cuti:uuid}/batal', [DashboardController::class, 'batalkanAtauSesuaikanCuti'])->name('pegawai.cuti.batal');
   

    // --- RUTE UNTUK EDIT PROFIL ---
    Route::get('/profil/edit', [DashboardController::class, 'editProfil'])->name('pegawai.profil.edit');
    Route::patch('/profil/update', [DashboardController::class, 'updateProfil'])->name('pegawai.profil.update');
});