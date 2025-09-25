<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    /**
     * Menampilkan halaman verifikasi untuk PETUGAS.
     * Petugas hanya melihat pengajuan cuti yang status awalnya masih pending.
     */
    public function showVerifikasiPage()
    {
        $user = Auth::user();

        // Ambil pengajuan cuti yang masih PENDING (belum diverifikasi petugas)
        $pengajuanMenunggu = Cuti::with('user')
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'petugas_cuti')
                  ->where('status', 'pending');
            })
            ->get();

        // Ambil riwayat verifikasi yang sudah pernah diproses oleh PETUGAS
        $riwayatVerifikasi = Cuti::with('user')
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'petugas_cuti')
                  ->whereIn('status', ['disetujui', 'ditolak', 'ditangguhkan']);
            })
            ->get();

        return view('petugas.verifikasi_index', compact('pengajuanMenunggu', 'riwayatVerifikasi'));
    }

    /**
     * Menampilkan halaman TINJAU cuti untuk PETUGAS.
     */
    public function showTinjauCuti($id)
    {
        $cuti = Cuti::with('user')->findOrFail($id);
        return view('petugas.tinjau_cuti', compact('cuti'));
    }

    /**
     * Menampilkan halaman detail riwayat verifikasi.
     */
  public function showVerifikasiDetail($id)
{
    $cuti = Cuti::with(['user', 'approvals.approver'])->findOrFail($id);
    // Diubah agar Laravel mencari file 'verifikasi_detail.blade.php'
    return view('petugas.verifikasi_detail', compact('cuti'));
}
    /**
     * Proses MENYETUJUI pengajuan cuti oleh PETUGAS.
     */
  

public function approveCuti(Request $request, $id)
{
    $cuti = Cuti::findOrFail($id);
    $user = Auth::user();

    // Validasi input nomor surat
    $request->validate([
        'nomor_surat' => 'required|string|max:255',
    ]);

    // Ambil record approval level petugas
    $approvalPetugas = ApprovalCuti::where('cuti_id', $id)
        ->where('level', 'petugas_cuti')
        ->firstOrFail();

    // Update approval level petugas
    $approvalPetugas->update([
        'status' => 'disetujui',
        'approved_at' => now(),
        'nip_approver' => $user->nip,
    ]);

    // Update record approval level atasan menjadi pending
    ApprovalCuti::where('cuti_id', $id)
        ->where('level', 'atasan')
        ->update([
            'status' => 'pending',
    ]);

    // 🔹 Simpan nomor surat dari input user
    $cuti->update([
        'status' => 'pending',
        'nomor_surat' => $request->nomor_surat,
    ]);

    return redirect()->route('petugas.verifikasi_index')
        ->with('success', 'Pengajuan cuti berhasil disetujui oleh Petugas dengan nomor surat: ' . $request->nomor_surat);
}


    /**
     * Proses MENOLAK pengajuan cuti oleh PETUGAS.
     */
    public function rejectCuti(Request $request, $id)
{
    $cuti = Cuti::findOrFail($id);
    $user = Auth::user();

    $request->validate([
        'alasan_penolakan' => 'required|string|max:500'
    ]);

    $approval = ApprovalCuti::where('cuti_id', $cuti->id)
        ->where('level', 'petugas_cuti')
        ->firstOrFail();

    $approval->update([
        'status' => 'ditolak',
        'approved_at' => now(),
        'nip_approver' => $user->nip,
        'catatan' => $request->alasan_penolakan
    ]);

    ApprovalCuti::where('cuti_id', $id)
        ->whereIn('level', ['atasan', 'ketua'])
        ->update([
            'status' => 'ditolak',
    ]);

    $cuti->update(['status' => 'ditolak']);

    return redirect()->route('petugas.verifikasi_index')
        ->with('success', 'Pengajuan cuti telah ditolak oleh Petugas Cuti.');
}

}