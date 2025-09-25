<?php

// [PERUBAHAN] Namespace diubah, tidak lagi di dalam folder Atasan
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Menampilkan halaman verifikasi (daftar cuti yang perlu ditinjau).
     */
    public function showVerifikasiPage()
    {
        // Data Contoh: Logika untuk mengambil data dari database akan ditempatkan di sini.
        $pengajuanMenunggu = collect([
            (object)['id' => 101, 'user' => (object)['nama' => 'Budi Santoso', 'nip' => '199001012020121001'], 'jenis_cuti' => 'Cuti Tahunan', 'tanggal_pengajuan' => '2025-08-27', 'tanggal_mulai' => '2025-09-01', 'tanggal_selesai' => '2025-09-03'],
            (object)['id' => 102, 'user' => (object)['nama' => 'Citra Lestari', 'nip' => '199205102021102005'], 'jenis_cuti' => 'Cuti Sakit', 'tanggal_pengajuan' => '2025-08-28', 'tanggal_mulai' => '2025-08-29', 'tanggal_selesai' => '2025-08-29'],
        ]);
        $riwayatVerifikasi = collect([
            (object)['id' => 98, 'user' => (object)['nama' => 'Agus Wijaya'], 'status_atasan' => 'Disetujui', 'tanggal_persetujuan_atasan' => '2025-08-25'],
            (object)['id' => 95, 'user' => (object)['nama' => 'Dewi Anggraini'], 'status_atasan' => 'Ditolak', 'tanggal_persetujuan_atasan' => '2025-08-22'],
        ]);

        return view('atasan.verifikasi', compact('pengajuanMenunggu', 'riwayatVerifikasi'));
    }

    /**
     * Menampilkan halaman TINJAU Cuti (dengan tombol aksi).
     */
    public function showTinjauCuti($id)
    {
        // Data Contoh: Logika untuk mengambil data cuti berdasarkan $id.
        $cuti = (object)[
            'id' => $id,
            'user' => (object)[
                'nama' => 'Budi Santoso',
                'nip' => '199001012020121001',
                'jabatan' => 'Staf Pelaksana',
                'gol_ruang' => 'Penata Muda / III a',
                'masa_kerja' => 5,
                'no_telp' => '081234567890',
                'alamat' => 'Jl. Pahlawan No. 123, Sidoarjo'
            ],
            'jenis_cuti' => 'Cuti Tahunan',
            'alasan' => 'Keperluan keluarga mendesak di luar kota yang tidak dapat ditunda lagi.',
            'status' => 'Menunggu',
            'tanggal_mulai' => '2025-09-01',
            'tanggal_selesai' => '2025-09-03',
            'tanggal_pengajuan' => '2025-08-27',
            'alamat_selama_cuti' => 'Jl. Merdeka No. 10, Bandung'
        ];
        
        return view('atasan.tinjau_cuti', compact('cuti'));
    }

    /**
     * Menampilkan halaman detail riwayat verifikasi.
     */
    public function showDetailVerifikasi($id)
    {
        // Data Contoh: Logika untuk mengambil data riwayat cuti berdasarkan $id.
        $cuti = (object)[
            'id' => $id,
            'user' => (object)[
                'nama' => 'Agus Wijaya',
                'nip' => '198803152019031002',
                'jabatan' => 'Analis Kepegawaian',
                'gol_ruang' => 'Penata / III c',
                'masa_kerja' => 6,
                'no_telp' => '089876543210',
                'alamat' => 'Perumahan Griya Asri Blok C4, Sidoarjo'
            ],
            'jenis_cuti' => 'Cuti Tahunan',
            'alasan' => 'Mengikuti acara pernikahan adik kandung di Yogyakarta.',
            'status' => 'Disetujui',
            'tanggal_mulai' => '2025-08-20',
            'tanggal_selesai' => '2025-08-23',
            'tanggal_pengajuan' => '2025-08-15'
        ];
        
        // Menggunakan view yang sama dengan detail pengajuan
        return view('atasan.detail_verifikasi', compact('cuti'));
    }

    /**
     * Proses MENYETUJUI pengajuan cuti.
     */
    public function approveCuti($id)
    {
        // TODO: Tambahkan logika untuk update status cuti menjadi 'Disetujui' di database.
        
        return redirect()->route('atasan.verifikasi')->with('success', 'Pengajuan cuti berhasil disetujui.');
    }

    /**
     * Proses MENOLAK pengajuan cuti.
     */
    public function rejectCuti(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);
        
        // TODO: Tambahkan logika untuk update status cuti menjadi 'Ditolak' di database.
        
        return redirect()->route('atasan.verifikasi')->with('success', 'Pengajuan cuti telah ditolak.');
    }
}