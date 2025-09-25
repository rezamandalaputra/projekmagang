<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Illuminate\Support\Facades\Auth;

class VerifikasiAtasanController extends Controller
{
    public function showVerifikasiPage()
    {
        $user = Auth::user();

        // Pengajuan menunggu persetujuan Atasan
        $pengajuanMenunggu = Cuti::with('user')
           ->whereHas('user', function ($q) use ($user) {
                $q->whereIn('jabatan', ['HAKIM', 'SEKRETARIS', 'PANITERA' ]);
            })
            ->whereHas('approvals', function ($q) {
            // Approval untuk atasan ini yang masih pending
                $q->where('level', 'atasan')
                    ->where('status', 'pending');
            })
            ->whereHas('approvals', function ($q) {
            // Hanya cuti yang sudah disetujui petugas
                $q->where('status', 'disetujui')
                    ->where('level', 'petugas_cuti');
            })
            ->get();

        // Riwayat verifikasi Atasan
        $riwayatVerifikasi = Cuti::with('user')
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'atasan')
                  ->whereIn('status', ['disetujui', 'ditolak', 'ditangguhkan']);
            })
            ->get();

        return view('ketua.atasan', compact('pengajuanMenunggu', 'riwayatVerifikasi'));
    }

    public function showTinjauCuti(cuti $cuti)
    {
        $cuti = Cuti::with('user')->findOrFail($cuti->id);
        return view('ketua.tinjau_atasan', compact('cuti'));
    }

    public function showDetailVerifikasi(cuti $cuti)
    {
        $cuti = Cuti::with('user')->findOrFail($cuti->id);
        return view('ketua.detailatasan', compact('cuti'));
    }

   public function approveCuti(Cuti $cuti)
{
    $user = Auth::user();

    // Approve untuk level atasan (bisa atasan biasa atau ketua yang merangkap)
    $approvalAtasan = ApprovalCuti::where('cuti_id', $cuti->id)
        ->where('level', 'atasan')
        ->firstOrFail();

    $approvalAtasan->update([
        'status' => 'disetujui',
        'approved_at' => now(),
        'nip_approver' => $user->nip,
    ]);

    // Setelah atasan setuju, aktifkan approval level ketua (jika ada)
    ApprovalCuti::where('cuti_id', $cuti->id)
        ->where('level', 'ketua')
        ->update([
            'status' => 'pending',
        ]);
    
    // Update status cuti menjadi pending (menunggu ketua)
    $cuti->update([
        'status' => 'pending'
    ]);

    return redirect()->route('atasan')
        ->with('success', 'Pengajuan cuti berhasil disetujui oleh Atasan.');
}

    public function rejectCuti(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);

        $approvalAtasan = ApprovalCuti::where('cuti_id', $id)
            ->where('level', 'atasan')
            ->firstOrFail();

        $approvalAtasan->update([
            'status' => 'ditolak',
            'approved_at' => now(),
            'nip_approver' => $user->nip,
            'catatan' => $request->alasan_penolakan,
        ]);

        return redirect()->route('atasan')
            ->with('success', 'Pengajuan cuti telah ditolak oleh Atasan.');
    }

    public function suspendCuti(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'alasan_penangguhan' => 'required|string|max:500'
        ]);

        $approvalAtasan = ApprovalCuti::where('cuti_id', $id)
            ->where('level', 'atasan')
            ->firstOrFail();

        $approvalAtasan->update([
            'status' => 'ditangguhkan',
            'approved_at' => now(),
            'nip_approver' => $user->nip,
            'catatan' => $request->alasan_penangguhan,
        ]);

        return redirect()->route('atasan')
            ->with('success', 'Pengajuan cuti berhasil ditangguhkan oleh Atasan.');
    }
}