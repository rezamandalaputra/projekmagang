<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\Petugas\VerifikasiController;
use App\Http\Controllers\DetailController;

Route::middleware(['auth:web', 'role:petugas_cuti'])->group(function () {
    
    // Halaman Dashboard Utama Petugas
    Route::get('/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');

    // Halaman Verifikasi (Menampilkan daftar cuti)
    Route::get('/verifikasi', [VerifikasiController::class, 'showVerifikasiPage'])->name('petugas.verifikasi_index');

    // [BARU] Halaman untuk meninjau cuti sebelum verifikasi
    Route::get('/verifikasi/tinjau/{id}', [VerifikasiController::class, 'showTinjauCuti'])->name('petugas.verifikasi.tinjau');
    // Halaman Detail Verifikasi (Untuk melihat riwayat verifikasi)
    Route::get('/verifikasi/detail/{id}', [VerifikasiController::class, 'showVerifikasiDetail'])->name('petugas.verifikasi.detail');

    // Proses Aksi Verifikasi
    Route::patch('/verifikasi/approve/{id}', [VerifikasiController::class, 'approveCuti'])->name('petugas.verifikasi.approve');
    Route::patch('/verifikasi/reject/{id}', [VerifikasiController::class, 'rejectCuti'])->name('petugas.verifikasi.reject');
     Route::post('/verifikasi/{id}/setujui-penyesuaian', [VerifikasiController::class, 'setujuiPenyesuaianCuti'])->name('petugas.cuti.setujui_penyesuaian');

    Route::delete('/cuti/batal/{cuti:uuid}', [PetugasController::class, 'batalkanAtauSesuaikanCuti'])->name('petugas_cuti.cuti.batal');
    // ...

    // Halaman dan Proses untuk Petugas Mengajukan Cuti Sendiri
    Route::get('/ajukan-cuti', [PetugasController::class, 'createCuti'])->name('petugas.cuti.create');
    Route::post('/ajukan-cuti', [PetugasController::class, 'storeCuti'])->name('petugas.cuti.store');

    // Halaman untuk melihat detail cuti milik Petugas sendiri
    
        
    // Halaman dan Proses Edit Profil Petugas
    Route::get('/profil', [PetugasController::class, 'editProfil'])->name('petugas.profil.edit');
    Route::patch('/profil', [PetugasController::class, 'updateProfil'])->name('petugas.profil.update');

    // Upload TTD
    Route::get('/upload-ttd', [PetugasController::class, 'showUploadTtdForm'])->name('petugas_cuti.ttd.show');
    Route::post('/upload-ttd', [PetugasController::class, 'storeTtd'])->name('petugas_cuti.ttd.store');

});