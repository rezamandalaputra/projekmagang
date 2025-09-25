<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\DownloadPdfController;

// Halaman login
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/', [LoginController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');Route::get('/cuti/{cuti:uuid}/detail', [DetailController::class, 'showDetailCuti'])
    ->name('cuti.detail')
    ->middleware('signed');

    Route::delete('/cuti/{uuid}/batalkan', [DetailController::class, 'batalkanCuti'])
        ->name('cuti.batalkan');

Route::get('/cuti/{cuti:uuid}/download', [DownloadPdfController::class, 'download'])
    ->name('pdf');

    // Cari yang mirip seperti ini di routes/web.php
Route::post('/approval/proses/{id}', [NamaControllerAnda::class, 'namaFunctionAnda']);
// ATAU
Route::put('/cuti/update-status/{cuti}', [CutiController::class, 'updateStatus']);
    