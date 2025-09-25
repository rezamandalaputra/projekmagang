<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Http\Controllers\JatahCutiController; // [PENTING] Tambahkan ini
use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VerifikasiKetuaController extends Controller
{
    protected $jatahCutiController;

    // [PENTING] Tambahkan constructor untuk inject JatahCutiController
    public function __construct()
    {
        $this->jatahCutiController = new JatahCutiController();
    }

    /**
     * Menampilkan halaman verifikasi untuk KETUA.
     */
    public function showVerifikasiPage()
    {
        $user = Auth::user();

        // Pengajuan menunggu persetujuan ketua
        $pengajuanMenunggu = Cuti::with('user')
            ->whereHas('approvals', function ($q) {
                $q->where('level', 'ketua')
                  ->where('status', 'pending');
            })
            ->get();

        // Riwayat verifikasi ketua
        $riwayatVerifikasi = Cuti::with('user')
            ->whereHas('approvals', function ($q) use ($user) { // Tambahkan 'use ($user)'
                $q->where('level', 'ketua')
                  ->where('nip_approver', $user->nip) // Filter hanya yang di-approve oleh ketua ini
                  ->whereIn('status', ['disetujui', 'ditolak', 'ditangguhkan']);
            })
            ->get();

        return view('ketua.ketua', compact('pengajuanMenunggu', 'riwayatVerifikasi'));
    }

    /**
     * Menampilkan halaman TINJAU cuti untuk KETUA.
     */
    public function showTinjauCuti($id)
    {
        $cuti = Cuti::with('user')->findOrFail($id);
        return view('ketua.tinjau_cuti', compact('cuti'));
    }

    /**
     * Menampilkan halaman detail riwayat verifikasi KETUA.
     */
    public function showDetailVerifikasi($id)
    {
        $cuti = Cuti::with(['user', 'approvals.approver'])->findOrFail($id);
        return view('ketua.detailketua', compact('cuti'));
    }

    /**
     * [REVISI TOTAL] Proses MENYETUJUI pengajuan cuti oleh KETUA.
     */
    public function approveCuti(Cuti $cuti)
    {
        $user = Auth::user();

        // 1. Update status approval di level Ketua
        ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'ketua')
            ->update([
                'status' => 'disetujui',
                'approved_at' => now(),
                'nip_approver' => $user->nip,
            ]);

        // 2. Panggil JatahCutiController untuk mengurangi jatah cuti
        $result = $this->jatahCutiController->kurangiJatahCuti($cuti->id);

        // 3. Cek hasil dari pengurangan jatah
        if ($result['success']) {
            // Jika berhasil, status cuti utama sudah diubah menjadi 'disetujui' di dalam fungsi kurangiJatahCuti
            Log::info("Persetujuan oleh Ketua berhasil untuk cuti ID: {$cuti->id}. Pesan: {$result['message']}");
            return redirect()->route('ketua.dashboard') // Arahkan ke route yang benar
                ->with('success', 'Pengajuan cuti berhasil disetujui. ' . $result['message']);
        } else {
            // Jika gagal (misal: jatah cuti tidak cukup), batalkan persetujuan dan beri pesan error
            ApprovalCuti::where('cuti_id', $cuti->id)
                ->where('level', 'ketua')
                ->update(['status' => 'pending', 'approved_at' => null, 'nip_approver' => null]); // Rollback approval
            
            Log::error("Gagal menyetujui cuti ID: {$cuti->id} oleh Ketua. Alasan: {$result['message']}");
            return redirect()->route('ketua.dashboard') // Arahkan ke route yang benar
                ->with('error', 'Gagal menyetujui: ' . $result['message']);
        }
    }

    /**
     * Proses MENOLAK pengajuan cuti oleh KETUA.
     */
    public function rejectCuti(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);

        ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'ketua')
            ->update([
                'status' => 'ditolak',
                'approved_at' => now(),
                'nip_approver' => $user->nip,
                'catatan' => $request->alasan_penolakan,
            ]);

        $cuti->update(['status' => 'ditolak']);

        // [PENTING] Jika ditolak setelah disetujui, seharusnya jatah dikembalikan,
        // namun pada alur ini penolakan terjadi sebelum pengurangan, jadi tidak perlu.

        return redirect()->route('ketua.dashboard')
            ->with('success', 'Pengajuan cuti telah ditolak.');
    }

    /**
     * Proses MENANGGUHKAN pengajuan cuti oleh KETUA.
     */
    public function suspendCuti(Request $request, Cuti $cuti)
    {
        $user = Auth::user();
        $request->validate([
            'alasan_penangguhan' => 'required|string|max:500'
        ]);

        ApprovalCuti::where('cuti_id', $cuti->id)
            ->where('level', 'ketua')
            ->update([
                'status' => 'ditangguhkan',
                'approved_at' => now(),
                'nip_approver' => $user->nip,
                'catatan' => $request->alasan_penangguhan,
            ]);

        $cuti->update(['status' => 'ditangguhkan']);

        return redirect()->route('ketua.dashboard')
            ->with('success', 'Pengajuan cuti berhasil ditangguhkan.');
    }
}