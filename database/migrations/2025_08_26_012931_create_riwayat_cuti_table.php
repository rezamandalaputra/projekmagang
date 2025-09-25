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
        Schema::create('riwayat_cuti', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cuti_id');
            $table->string('nip_approver');
            $table->enum('level', ['petugas_cuti', 'atasan', 'ketua']);
            $table->enum('status', ['pending', 'disetujui', 'ditolak']);
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_aksi')->useCurrent();
            $table->timestamps();

            $table->foreign('cuti_id')->references('id')->on('cuti')->onDelete('cascade');
            $table->foreign('nip_approver')->references('nip')->on('user')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_cuti');
    }
};
