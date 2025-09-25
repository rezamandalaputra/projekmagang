<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Kelola User
    Route::get('/kelola-user', [DashboardController::class, 'kelolaUser'])->name('admin.kelola.user');
    Route::get('/user/create', [DashboardController::class, 'showTambahUserForm'])->name('admin.user.create');
    Route::post('/user/store', [DashboardController::class, 'store'])->name('admin.user.store');
    Route::post('/user/import', [DashboardController::class, 'importUsers'])->name('admin.user.import');
    Route::delete('user/{nip}', [DashboardController::class, 'destroy'])->name('admin.user.destroy');
    Route::get('/users/search-suggestions', [DashboardController::class, 'searchSuggestions'])->name('admin.users.search_suggestions');

    // Laporan 
    Route::get('/laporan-cuti', [DashboardController::class, 'laporanCuti'])->name('admin.laporan.cuti');
    Route::delete('/laporan-cuti/{cuti}', [DashboardController::class, 'hapusCuti'])->name('admin.laporan.cuti.hapus');
    Route::get('/laporan-cuti/{cuti}', [DashboardController::class, 'showRiwayatDetail'])->name('admin.laporan.cuti.detail');
    
    // Riwayat Cuti
    Route::get('/riwayat-cuti', [DashboardController::class, 'riwayatCuti'])->name('admin.riwayat.cuti');
    Route::get('/riwayat-cuti/{cuti}', [DashboardController::class, 'showRiwayatDetail'])->name('admin.riwayat.cuti.detail');

    // Detail & Aksi Cuti
    Route::get('/dashboard/cuti/{cuti}', [DashboardController::class, 'showDetailCuti'])->name('admin.dashboard.detail');
    Route::patch('/cuti/{cuti}/approve', [DashboardController::class, 'approveCuti'])->name('admin.cuti.approve');
    Route::patch('/cuti/{cuti}/reject', [DashboardController::class, 'rejectCuti'])->name('admin.cuti.reject');
    Route::get('/user/{user}/edit', [DashboardController::class, 'editUser'])->name('admin.user.edit');
    Route::patch('/user/{user}', [DashboardController::class, 'updateUser'])->name('admin.user.update');
    Route::get('/profil', [DashboardController::class, 'showProfil'])->name('admin.profil.show');
    Route::get('/profil/edit', [DashboardController::class, 'editProfil'])->name('admin.profil.edit');
    Route::patch('/profil', [DashboardController::class, 'updateProfil'])->name('admin.profil.update');

     Route::get('/upload-ttd', [DashboardController::class, 'showUploadTtdForm'])->name('admin.ttd.show');
    Route::post('/upload-ttd', [DashboardController::class, 'storeTtd'])->name('admin.ttd.store');

        // Route untuk MENGELOLA hirarki (sudah ada)
    Route::get('/hirarki', [DashboardController::class, 'showHirarkiPage'])->name('admin.hirarki.show');
    Route::post('/hirarki/update', [DashboardController::class, 'updateHirarki'])->name('admin.hirarki.update');
    
    // [BARU] Route untuk MELIHAT daftar hirarki
   Route::get('/hirarki/lihat', [App\Http\Controllers\Admin\DashboardController::class, 'showHirarkiList'])->name('admin.hirarki.list');

});