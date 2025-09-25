<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    // Menampilkan halaman verifikasi (daftar cuti yang perlu ditinjau).
  /**
     * [REVISI GABUNGAN] Menggabungkan logika hirarki baru dan aturan jabatan lama.
     */
    public function showVerifikasiPage()
    {
        $atasan = Auth::user();

        // --- Query untuk Pengajuan Menunggu ---
        $pengajuanMenunggu = Cuti::with('user')
            ->where(function ($mainQuery) use ($atasan) {

                // KONDISI 1: Logika Baru (Hirarki Utama dari "Kelola Hirarki")
                // Mengambil cuti dari bawahan langsung yang sudah diatur.
                $mainQuery->whereHas('user', function ($q) use ($atasan) {
                    $q->where('atasan_nip', $atasan->nip);
                });

                // KONDISI 2: Logika Lama (Aturan Tambahan yang Anda minta)
                // Ditambahkan menggunakan orWhereHas agar menjadi kondisi "ATAU JIKA".
                $mainQuery->orWhereHas('user', function ($q) use ($atasan) {
                    if (strtolower($atasan->jabatan) === 'sekretaris') {
                        $q->whereIn('jabatan', ['BAG PTIP', 'KASUBAG KEPEGAWAIAN', 'KABAG UMUM'])
                          ->whereIn('role', ['atasan', 'petugas_cuti']);
                    } else if (strtolower($atasan->jabatan) === 'panitera') {
                        $q->whereIn('jabatan', ['PANITERA PENGGANTI', 'JURU SITA', 'PANITERA PENGGANTU', 'PANMUD PIDANA', 'PANMUD PERDATA', 'PANMUD HUKUM'])
                          ->where('role', 'pegawai');
                    } else {
                        // Jika bukan jabatan khusus, kondisi tambahan ini tidak akan mengambil data apa pun.
                        $q->whereRaw('1 = 0'); 
                    }
                });
            })
            // Filter selanjutnya tetap sama (status approval harus 'pending' & sudah disetujui petugas)
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'atasan')->where('status', 'pending');
            })
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'petugas_cuti')->where('status', 'disetujui');
            })
            ->latest()
            ->get();

        // --- Query untuk Riwayat Verifikasi ---
        $riwayatVerifikasi = Cuti::with('user')
            // Cukup filter berdasarkan siapa yang melakukan approval, karena datanya sudah pasti bawahan atasan tsb.
            ->whereHas('approvals', function ($q) use ($atasan) {
                $q->where('level', 'atasan')
                  ->where('nip_approver', $atasan->nip)
                  ->whereIn('status', ['disetujui', 'ditolak', 'ditangguhkan']);
            })
            ->latest()
            ->get();

        return view('atasan.verifikasi', compact('pengajuanMenunggu', 'riwayatVerifikasi'));
    }

    /**
     * Menampilkan halaman TINJAU Cuti (dengan tombol aksi).
     */
    public function showTinjauCuti($uuid)
    {
        $cuti = Cuti::where('uuid', $uuid)->with('user')->firstOrFail();
        return view('atasan.tinjau_cuti', compact('cuti'));
    }

    /**
     * Menampilkan halaman detail riwayat verifikasi.
     */
    public function showVerifikasiDetail($id)
    {
        $cuti = Cuti::with(['user', 'approvals.approver'])->findOrFail($id);
        // Menggunakan view atasan, bukan petugas
        return view('atasan.verifikasi_detail', compact('cuti'));
    }

    /**
     * Proses MENYETUJUI pengajuan cuti.
     */
    public function approveCuti(Cuti $cuti)
    {
        $user = Auth::user();

        // Ambil record approval level atasan
        $approvalAtasan = ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'atasan')
            ->firstOrFail();

        // Update approval level atasan
        $approvalAtasan->update([
            'status' => 'disetujui',
            'approved_at' => now(),
            'nip_approver' => $user->nip,
        ]);

        // Update record approval level ketua menjadi pending (jika ada)
        ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'ketua')
            ->update([
                'status' => 'pending',
        ]);
        
        $cuti->update([
        'status' => 'pending'
    ]);

        return redirect()->route('atasan.verifikasi')
            ->with('success', 'Pengajuan cuti berhasil disetujui oleh Atasan dan diteruskan ke Ketua.');
    }

    /**
     * Proses MENOLAK pengajuan cuti oleh ATASAN.
     */
    public function rejectCuti(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);

        $approval = ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'atasan')
            ->firstOrFail();

        $approval->update([
            'status' => 'ditolak',
            'approved_at' => now(),
            'nip_approver' => $user->nip,
            'catatan' => $request->alasan_penolakan
        ]);
        ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'ketua')
            ->update([
                'status' => 'ditolak',
        ]);
        
        $cuti->update([
        'status' => 'ditolak'
    ]);

        return redirect()->route('atasan.verifikasi')
            ->with('success', 'Pengajuan cuti telah ditolak oleh Atasan.');
    }

    /**
     * Proses MENANGGUHKAN pengajuan cuti oleh ATASAN.
     */
    public function suspendCuti(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        
        $request->validate([
            'alasan_penangguhan' => 'required|string|max:500'
        ]);

        $approval = ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'atasan')
            ->firstOrFail();

        $approval->update([
            'status' => 'ditangguhkan',
            'approved_at' => now(),
            'nip_approver' => $user->nip,
            'catatan' => $request->alasan_penangguhan
        ]);

        return redirect()->route('atasan.verifikasi')
            ->with('success', 'Pengajuan cuti berhasil ditangguhkan oleh Atasan.');
    }
}