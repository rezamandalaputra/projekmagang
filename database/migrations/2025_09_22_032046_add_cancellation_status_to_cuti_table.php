<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            // Daftar ENUM yang baru sudah benar
            DB::statement("ALTER TABLE cuti CHANGE COLUMN status status ENUM('pending','disetujui','ditolak','tangguhkan','waiting', 'dibatalkan', 'menunggu_pembatalan') NOT NULL DEFAULT 'pending'");
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            // [PERBAIKAN] Kembalikan ke daftar ENUM asli dari migrasi create_cuti_table
            DB::statement("ALTER TABLE cuti CHANGE COLUMN status status ENUM('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending'");
        });
    }
};