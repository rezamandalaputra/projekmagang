<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Atasan\DashboardController;
use App\Http\Controllers\Atasan\VerifikasiController;
use App\Http\Controllers\DetailController;

Route::middleware(['auth:web', 'role:atasan'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('atasan.dashboard');

    // Pengajuan cuti
    Route::get('/cuti/ajukan', [DashboardController::class, 'createCuti'])->name('atasan.cuti.create');
    Route::post('/cuti/ajukan', [DashboardController::class, 'storeCuti'])->name('atasan.cuti.store');
        
    // Verifikasi cuti
    Route::get('/verifikasi', [VerifikasiController::class, 'showVerifikasiPage'])->name('atasan.verifikasi'); 
    Route::get('/verifikasi/detail/{id}', [VerifikasiController::class, 'showVerifikasiDetail'])->name('atasan.verifikasi.detail');
    Route::get('/tinjau/{cuti:uuid}', [VerifikasiController::class, 'showTinjauCuti'])->name('atasan.tinjau.cuti');
    Route::patch('/verifikasi/approve/{cuti:uuid}', [VerifikasiController::class, 'approveCuti'])->name('atasan.verifikasi.approve');
    Route::patch('/verifikasi/reject/{cuti:uuid}', [VerifikasiController::class, 'rejectCuti'])->name('atasan.verifikasi.reject');
    Route::patch('/verifikasi/suspend/{cuti:uuid}', [VerifikasiController::class, 'suspendCuti'])->name('atasan.verifikasi.suspend');
     Route::delete('/cuti/batal/{cuti:uuid}', [DashboardController::class, 'batalkanAtauSesuaikanCuti'])->name('atasan.cuti.batal');
    

    // Profil atasan
    Route::get('/profil', [DashboardController::class, 'editProfil'])->name('atasan.profil.edit');
    Route::patch('/profil', [DashboardController::class, 'updateProfil'])->name('atasan.profil.update');
     // Upload TTD
    Route::get('/upload-ttd', [DashboardController::class, 'showUploadTtdForm'])->name('atasan.ttd.show');
    Route::post('/upload-ttd', [DashboardController::class, 'storeTtd'])->name('atasan.ttd.store');
});