<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->string('nip')->primary();
            $table->string('nama');
            $table->string('password');
            $table->enum('role', ['pegawai', 'petugas_cuti', 'atasan', 'ketua']); 
            $table->string('jabatan')->nullable(); 
            $table->string('unit_kerja')->default('Pengadilan Negeri Sidoarjo Kelas 1A Khusus');
            $table->string('gol_ruang')->nullable();
            $table->integer('masa_kerja')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_telp')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};