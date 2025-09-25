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
        Schema::create('jatah_cuti', function (Blueprint $table) {
            $table->id();
            $table->string('nip');
            $table->year('tahun');
            $table->integer('jatah_cuti_tahunan')->default(12);
            $table->integer('sisa_cuti')->default(12);
            $table->integer('sisa_cuti_N1')->default(0);
            $table->integer('sisa_cuti_N2')->default(0);
            $table->timestamps();

            $table->foreign('nip')->references('nip')->on('user')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jatah_cuti');
    }
};
