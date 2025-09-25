<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use App\Models\User;
use App\Models\ApprovalCuti;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\JatahCuti;

class DownloadPdfController extends Controller
{
public function download(Cuti $cuti)
{
    // Eager load relasi yang dibutuhkan, termasuk atasan dari user yang mengajukan
    $cuti->load('user.atasan', 'approvals.approver');

    // Data Pegawai (tidak diubah)
    $user = $cuti->user;
    $pegawai = [
        'nama' => $user->nama ?? '-',
        'nip' => $user->nip ?? '-',
        'jabatan' => $user->jabatan ?? '-',
        'gol_ruang' => $user->gol_ruang ?? '-',
        'unit_kerja'=> $user->unit_kerja ?? 'Pengadilan Negeri Sidoarjo Kelas 1A Khusus',
        'masa_kerja' => $user->masa_kerja ?? '-',
    ];

    // Data Cuti (tidak diubah)
    $jenis_cuti = $cuti->jenis_cuti;
    $alasan_cuti = $cuti->alasan;
    $lama_cuti = $cuti->lama_cuti;
    $tanggal_mulai = \Carbon\Carbon::parse($cuti->tanggal_mulai)->isoFormat('D MMMM YYYY');
    $tanggal_selesai = \Carbon\Carbon::parse($cuti->tanggal_selesai)->isoFormat('D MMMM YYYY');
    $alamat_cuti = $cuti->alamat;
    $telepon = $user->no_telp ?? '-';
    $nomor_surat = $cuti->nomor_surat;

    // Data Jatah Cuti (tidak diubah)
    $jatahCuti = \App\Models\JatahCuti::where('nip', $pegawai['nip'])->where('tahun', date('Y'))->first();
    $sisa_cuti = $jatahCuti->sisa_cuti ?? 0;
    $sisa_cuti_N1 = $jatahCuti->sisa_cuti_N1 ?? 0;
    $sisa_cuti_N2 = $jatahCuti->sisa_cuti_N2 ?? 0;

    // ==========================================================
    // LOGIKA OTOMATIS UNTUK KETERANGAN CUTI
    // ==========================================================
    $keterangan_N = 'Belum Diambil';
    $keterangan_N1 = '';
    $keterangan_N2 = '';

    // Cek apakah cuti tahunan ini sudah mengurangi jatah
    if ($cuti->jenis_cuti === 'tahunan' && $cuti->jatah_dikurangi) {
        $penguranganDetail = json_decode($cuti->pengurangan_detail, true);

        if (isset($penguranganDetail['current']) && $penguranganDetail['current'] > 0) {
            $keterangan_N = "Diambil " . $penguranganDetail['current'] . " Hari";
        }
        if (isset($penguranganDetail['N1']) && $penguranganDetail['N1'] > 0) {
            $keterangan_N1 = "Diambil " . $penguranganDetail['N1'] . " Hari";
        }
        if (isset($penguranganDetail['N2']) && $penguranganDetail['N2'] > 0) {
            $keterangan_N2 = "Diambil " . $penguranganDetail['N2'] . " Hari";
        }
    }

    // ==========================================================
    // Logika baru untuk mencari Atasan dan Ketua
    // ==========================================================
    $approvalAtasanRecord = $cuti->approvals->where('level', 'atasan')->first();
    $approvalKetuaRecord = $cuti->approvals->where('level', 'ketua')->first();

    // --- Mencari data ATASAN ---
    $atasanUser = null;
    // Prioritas 1: Ambil dari data approval jika sudah ada yang verifikasi.
    if ($approvalAtasanRecord && $approvalAtasanRecord->approver) {
        $atasanUser = $approvalAtasanRecord->approver;
    } 
    // Prioritas 2: Jika belum, cari atasan langsung dari data hirarki pegawai.
    else if ($cuti->user && $cuti->user->atasan) {
        $atasanUser = $cuti->user->atasan;
    }
    // Prioritas 3: Jika tidak ada, cari user general dengan role 'atasan'.
    else {
        $atasanUser = \App\Models\User::where('role', 'atasan')->first();
    }
    
    // --- Mencari data KETUA ---
    $ketuaUser = null;
    // Prioritas 1: Ambil dari data approval jika sudah ada yang verifikasi.
    if ($approvalKetuaRecord && $approvalKetuaRecord->approver) {
        $ketuaUser = $approvalKetuaRecord->approver;
    }
    // Prioritas 2: Jika belum, cari user dengan role 'ketua'.
    else {
        $ketuaUser = \App\Models\User::where('role', 'ketua')->first();
    }

    // Siapkan data Atasan untuk PDF
    $atasan = [
        'nama' => $atasanUser->nama ?? 'Atasan Belum Ditetapkan',
        'nip' => $atasanUser->nip ?? '-',
    ];
    $status_atasan = $approvalAtasanRecord->status ?? null;
    $alasan_atasan = $approvalAtasanRecord->catatan ?? null;

    // Siapkan data Ketua untuk PDF
    $ketua = [
        'nama' => $ketuaUser->nama ?? 'Ketua Belum Ditetapkan',
        'nip' => $ketuaUser->nip ?? '-',
    ];
    $status_pejabat = $approvalKetuaRecord->status ?? null;
    $alasan_pejabat = $approvalKetuaRecord->catatan ?? null;
    // ==========================================================
    // AKHIR BAGIAN PERBAIKAN
    // ==========================================================
 $filename = 'cuti_' . preg_replace('/\s+/', '', $pegawai['nama']) . '_' . date('Ymd') . '.pdf';

    // [UBAH] Tambahkan variabel keterangan ke dalam compact()
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf', compact(
        'cuti', 'pegawai', 'jenis_cuti', 'alasan_cuti', 'lama_cuti',
        'tanggal_mulai', 'tanggal_selesai', 'alamat_cuti', 'telepon',
        'atasan', 'ketua', 'nomor_surat', 'sisa_cuti', 'sisa_cuti_N1', 'sisa_cuti_N2',
        'status_atasan', 'status_pejabat', 'alasan_atasan', 'alasan_pejabat',
        'keterangan_N', 'keterangan_N1', 'keterangan_N2' 
    ));

    return $pdf->download($filename);
}
}