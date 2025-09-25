<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Tambahkan 'disesuaikan' ke dalam daftar ENUM
    DB::statement("ALTER TABLE cuti CHANGE COLUMN status status ENUM('pending', 'disetujui', 'ditolak', 'dibatalkan', 'menunggu_pembatalan', 'disesuaikan') NOT NULL DEFAULT 'pending'");
}

public function down(): void
{
    // Hapus 'disesuaikan' jika di-rollback
    DB::statement("ALTER TABLE cuti CHANGE COLUMN status status ENUM('pending', 'disetujui', 'ditolak', 'dibatalkan', 'menunggu_pembatalan') NOT NULL DEFAULT 'pending'");
}
};