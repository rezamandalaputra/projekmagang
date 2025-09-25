<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ketua\DashboardController;
use App\Http\Controllers\Ketua\VerifikasiKetuaController;
use App\Http\Controllers\Ketua\VerifikasiAtasanController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Routes untuk Ketua
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'role:ketua'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('ketua.dashboard');
    Route::get('/dashboard/detailindex/{cuti}', [DashboardController::class, 'showDetailCuti'])
    ->name('dashboard.detailindex');
    
    Route::post('/detailcuti/{cuti}/approve', [DashboardController::class, 'approveCuti'])->name('detailcuti.detail.approve');
    Route::post('/detailcuti/{cuti}/reject', [DashboardController::class, 'rejectCuti'])->name('detailcuti.detail.reject');
    Route::post('/detailcuti/{cuti}/suspend', [DashboardController::class, 'suspend'])->name('detailcuti.detail.suspend');


    // Profil
    Route::get('/profil', [DashboardController::class, 'profil'])->name('profil');

    Route::patch('/profil/update', [DashboardController::class, 'update'])->name('profil.update');  
    // Upload ttd
    Route::get('/upload-ttd', [DashboardController::class, 'showUploadTtdForm'])->name('ketua.ttd.show');
    Route::post('/upload-ttd', [DashboardController::class, 'storeTtd'])->name('ketua.ttd.store');
    // Cuti (Approval oleh Ketua)
    Route::get('/verifikasiketua', [VerifikasiKetuaController::class, 'showVerifikasiPage'])->name('ketua');
    Route::get('/detailcuti/ketua/{cuti}', [VerifikasiKetuaController::class, 'showDetailVerifikasi'])->name('detailketua');
    Route::patch('/detailcuti/ketua/{cuti}/approve', [VerifikasiKetuaController::class, 'approveCuti'])->name('detailcuti.ketua.approve');
    Route::patch('/detailcuti/ketua/{cuti}/reject', [VerifikasiKetuaController::class, 'rejectCuti'])->name('detailcuti.ketua.reject');
     Route::patch('/detailcuti/ketua/{cuti}/suspend', [VerifikasiKetuaController::class, 'suspendCuti'])->name('detailcuti.ketua.suspend');

    // Atasan
    Route::get('/atasan', [VerifikasiAtasanController::class, 'showVerifikasiPage'])->name('atasan');
Route::get('/detailcuti/atasan/{cuti}', [VerifikasiAtasanController::class, 'showDetailVerifikasi'])->name('detailatasan');
Route::patch('/detailcuti/atasan/{cuti}/approve', [VerifikasiAtasanController::class, 'approveCuti'])->name('detailcuti.atasan.approve');
Route::patch('/detailcuti/atasan/{cuti}/reject', [VerifikasiAtasanController::class, 'rejectCuti'])->name('detailcuti.atasan.reject');
// [PERBAIKAN] Rute suspend khusus untuk atasan
Route::patch('/detailcuti/atasan/{cuti}/suspend', [VerifikasiAtasanController::class, 'suspendCuti'])->name('detailcuti.atasan.suspend');

    // Riwayat cuti (rekap)
     Route::get('/riwayat', [DashboardController::class, 'riwayatcuti'])->name('riwayat');
    Route::get('/riwayat/{cuti}', [DashboardController::class, 'showRiwayatDetail'])->name('detailriwayat');
    
    // Laporan cuti
    Route::get('/laporan', [DashboardController::class, 'laporanCuti'])->name('laporan');
    Route::get('/laporan/{cuti}', [DashboardController::class, 'showLaporanDetail'])->name('detaillaporan');
    Route::delete('/laporan/{cuti}', [DashboardController::class, 'hapusCuti'])->name('laporanhapus');
});