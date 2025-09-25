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
        Schema::create('cuti', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nip');
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('lama_cuti');
            $table->enum('jenis_cuti', [
                'tahunan',
                'besar',
                'sakit',
                'melahirkan',
                'alasan_penting',
                'diluar_tanggungan_negara'
            ]);
            $table->string('alasan');
            $table->string('alamat');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->string('nomor_surat')->nullable();
            $table->boolean('jatah_dikurangi')->default(false);
            $table->text('pengurangan_detail')->nullable(); // TAMBAH BARIS INI
            $table->timestamps();

            $table->foreign('nip')->references('nip')->on('user')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuti');
    }
};