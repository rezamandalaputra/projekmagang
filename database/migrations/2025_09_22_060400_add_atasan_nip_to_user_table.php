<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAtasanNipToUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user', function (Blueprint $table) {
            // Kolom untuk menyimpan NIP atasan dari setiap pegawai.
            // Bisa NULL karena atasan tertinggi (Ketua) tidak memiliki atasan.
            $table->string('atasan_nip')->nullable()->after('role');

            // Membuat relasi (foreign key) ke tabel user itu sendiri.
            // Ini memastikan data hirarki tetap konsisten.
            $table->foreign('atasan_nip')
                  ->references('nip')
                  ->on('user')
                  ->onDelete('set null'); // Jika atasan dihapus, kolom atasan_nip di bawahan akan menjadi NULL.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropForeign(['atasan_nip']);
            $table->dropColumn('atasan_nip');
        });
    }
}